<?php
include "dbconfig.php";
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

$studentregnum = isset($_POST['regnumber']) ? trim($_POST['regnumber']) : '';
$supervisorid = isset($_GET['id']) ? trim($_GET['id']) : '';

$chapter1 = isset($_POST['chapter1']) ? (int)$_POST['chapter1'] : -1;
$chapter2 = isset($_POST['chapter2']) ? (int)$_POST['chapter2'] : -1;
$chapter3 = isset($_POST['chapter3']) ? (int)$_POST['chapter3'] : -1;
$chapter4 = isset($_POST['chapter4']) ? (int)$_POST['chapter4'] : -1;
$references = isset($_POST['references']) ? (int)$_POST['references'] : -1;
$others = isset($_POST['others']) ? (int)$_POST['others'] : -1;

function redirectBack($supervisorid, $message) {
    umuRenderSystemPopupResponse($message, 'enterreportmarks.php?id='.rawurlencode((string)$supervisorid), 'Report Marks', 'Back', 'warning');
}

function findExistingColumn($conn, $table, $candidates) {
    foreach ($candidates as $col) {
        $sql = "SHOW COLUMNS FROM `".$table."` LIKE '".mysqli_real_escape_string($conn, $col)."'";
        $res = mysqli_query($conn, $sql);
        if ($res && mysqli_num_rows($res) > 0) {
            return $col;
        }
    }
    return '';
}

function notifyStudentReportMarks($conn, $studentId, $supervisorId, $chapter1, $chapter2, $chapter3, $chapter4, $references, $others, &$statusOut) {
    $statusOut = 'Notification email not sent (student email missing/invalid).';
    $studentSafe = mysqli_real_escape_string($conn, (string)$studentId);
    $supervisorSafe = mysqli_real_escape_string($conn, (string)$supervisorId);

    $sql = "SELECT s.fname AS student_fname, s.lname AS student_lname, s.email AS student_email, u.fname AS supervisor_fname, u.lname AS supervisor_lname FROM student s LEFT JOIN universitysupervisor u ON u.univ_supervisor_id = '".$supervisorSafe."' WHERE s.student_id = '".$studentSafe."' LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if (!$res || mysqli_num_rows($res) < 1) {
        return false;
    }

    $row = mysqli_fetch_assoc($res);
    $studentEmail = isset($row['student_email']) ? trim((string)$row['student_email']) : '';
    if ($studentEmail === '' || !filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $studentName = trim(((string)(isset($row['student_fname']) ? $row['student_fname'] : '')).' '.((string)(isset($row['student_lname']) ? $row['student_lname'] : '')));
    $supervisorName = trim(((string)(isset($row['supervisor_fname']) ? $row['supervisor_fname'] : '')).' '.((string)(isset($row['supervisor_lname']) ? $row['supervisor_lname'] : '')));

    $actionUrl = umuAppBaseUrl().'/results.php?id='.urlencode((string)$studentId);
    $intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentName !== '' ? $studentName : 'Student', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
        .'<p style="margin:0;">Your university supervisor has submitted report marks for your internship.</p>';
    $mailError = '';
    if (umuSendSystemNotificationEmail(
        $studentEmail,
        $studentName,
        'Report Marks Submitted - Internship System',
        'Report Marks Updated',
        $intro,
        array(
            'Student ID' => (string)$studentId,
            'Supervisor' => ($supervisorName !== '' ? $supervisorName : $supervisorId),
            'Chapter 1' => (string)$chapter1,
            'Chapter 2' => (string)$chapter2,
            'Chapter 3' => (string)$chapter3,
            'Chapter 4' => (string)$chapter4,
            'References' => (string)$references,
            'Others' => (string)$others
        ),
        'View Marks',
        $actionUrl,
        'Your report marks were submitted. Open your marks page to review updates.',
        $mailError
    )) {
        $statusOut = 'Notification email sent to student.';
        return true;
    }

    $statusOut = 'Notification email failed to send to student.';
    return false;
}

if (
    $studentregnum === '' || $supervisorid === '' ||
    $chapter1 < 0 || $chapter2 < 0 || $chapter3 < 0 || $chapter4 < 0 ||
    $references < 0 || $others < 0
) {
    redirectBack($supervisorid, "Sorry, please check your responses and try again.");
}

$refColumn = findExistingColumn($conn, 'mark', array('references', 'reference', 'ref'));
$otherColumn = findExistingColumn($conn, 'mark', array('others', 'other'));

if ($refColumn === '' || $otherColumn === '') {
    redirectBack($supervisorid, "Mark table schema is missing references/others columns. Please contact admin.");
}

$studentSafe = mysqli_real_escape_string($conn, $studentregnum);
$supervisorSafe = mysqli_real_escape_string($conn, $supervisorid);

$studentCheckSql = "SELECT `student_id` FROM `student` WHERE `student_id` = '".$studentSafe."' AND `univ_supervisor_id` = '".$supervisorSafe."' LIMIT 1";
$studentCheck = mysqli_query($conn, $studentCheckSql);
if (!$studentCheck || mysqli_num_rows($studentCheck) < 1) {
    redirectBack($supervisorid, "This student is not assigned to your supervisor account.");
}

$existsSql = "SELECT `student_id` FROM `mark` WHERE `student_id` = '".$studentSafe."' LIMIT 1";
$existsResult = mysqli_query($conn, $existsSql);
if (!$existsResult) {
    redirectBack($supervisorid, "Could not verify existing marks. ".mysqli_error($conn));
}

if (mysqli_num_rows($existsResult) > 0) {
    $sql = "UPDATE `mark` SET
                `univ_supervisor_id` = '".$supervisorSafe."',
                `chapter1` = '".$chapter1."',
                `chapter2` = '".$chapter2."',
                `chapter3` = '".$chapter3."',
                `chapter4` = '".$chapter4."',
                `".$refColumn."` = '".$references."',
                `".$otherColumn."` = '".$others."'
            WHERE `student_id` = '".$studentSafe."'";

    if (!mysqli_query($conn, $sql)) {
        redirectBack($supervisorid, "Failed to update report marks. ".mysqli_error($conn));
    }
    $notifyStatus = '';
    notifyStudentReportMarks($conn, $studentregnum, $supervisorid, $chapter1, $chapter2, $chapter3, $chapter4, $references, $others, $notifyStatus);
    redirectBack($supervisorid, "Report marks updated successfully. ".$notifyStatus);
}

$sqlInsert = "INSERT INTO `mark`
                (`student_id`, `univ_supervisor_id`, `answer1`, `answer2`, `answer3`, `answer4`, `answer5`, `answer6`, `answer7`, `answer8`, `answer9`, `answer10`, `answer11`, `answer12`, `answer13`, `answer14`, `chapter1`, `chapter2`, `chapter3`, `chapter4`, `".$refColumn."`, `".$otherColumn."`)
              VALUES
                ('".$studentSafe."','".$supervisorSafe."','0','0','0','0','0','0','0','0','0','0','0','0','0','0','".$chapter1."','".$chapter2."','".$chapter3."','".$chapter4."','".$references."','".$others."')";

if (!mysqli_query($conn, $sqlInsert)) {
    redirectBack($supervisorid, "Failed to save report marks. ".mysqli_error($conn));
}

 $notifyStatus = '';
notifyStudentReportMarks($conn, $studentregnum, $supervisorid, $chapter1, $chapter2, $chapter3, $chapter4, $references, $others, $notifyStatus);

redirectBack($supervisorid, "Report marks saved successfully. ".$notifyStatus);
?>
