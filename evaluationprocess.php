<?php
include "dbconfig.php";
require_once('constants/account-setup-email.php');

header('Content-Type: application/json');

function respond($ok, $message)
{
    echo json_encode(array('ok' => $ok, 'message' => $message));
    exit;
}

function columnExists($conn, $table, $column)
{
    $tableSafe = mysqli_real_escape_string($conn, $table);
    $columnSafe = mysqli_real_escape_string($conn, $column);
    $sql = "SHOW COLUMNS FROM `".$tableSafe."` LIKE '".$columnSafe."'";
    $res = mysqli_query($conn, $sql);
    return ($res && mysqli_num_rows($res) > 0);
}

function pickReferenceColumn($conn)
{
    if (columnExists($conn, 'mark', 'reference')) {
        return 'reference';
    }
    if (columnExists($conn, 'mark', 'references')) {
        return 'references';
    }
    return 'reference';
}

function notifyStudentFieldMarks($conn, $studentId, $fieldSupervisorId, $answers, $fieldComment, &$statusOut)
{
    $statusOut = 'Notification email not sent (student email missing/invalid).';
    $studentSafe = mysqli_real_escape_string($conn, (string)$studentId);
    $supervisorSafe = mysqli_real_escape_string($conn, (string)$fieldSupervisorId);
    $sql = "SELECT s.fname AS student_fname, s.lname AS student_lname, s.email AS student_email, f.fname AS supervisor_fname, f.lname AS supervisor_lname FROM student s LEFT JOIN fieldsupervisor f ON f.f_supervisor_id = '".$supervisorSafe."' WHERE s.student_id = '".$studentSafe."' LIMIT 1";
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

    $total = 0;
    if (is_array($answers)) {
        foreach ($answers as $value) {
            $total += (int)$value;
        }
    }

    $actionUrl = umuAppBaseUrl().'/results.php?id='.urlencode((string)$studentId);
    $intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentName !== '' ? $studentName : 'Student', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
        .'<p style="margin:0;">Your field supervisor has submitted/updated your internship evaluation marks.</p>';
    $mailError = '';
    if (umuSendSystemNotificationEmail(
        $studentEmail,
        $studentName,
        'Field Evaluation Submitted - Internship System',
        'Field Supervisor Evaluation Updated',
        $intro,
        array(
            'Student ID' => (string)$studentId,
            'Supervisor' => ($supervisorName !== '' ? $supervisorName : $fieldSupervisorId),
            'Assessment Score (sum)' => (string)$total,
            'Comment' => (string)$fieldComment
        ),
        'View Marks',
        $actionUrl,
        'Your field supervisor evaluation has been updated. Open your marks page to review.',
        $mailError
    )) {
        $statusOut = 'Notification email sent to student.';
        return true;
    }

    $statusOut = 'Notification email failed to send to student.';
    return false;
}

if (!isset($_GET['contentDataText'])) {
    respond(false, "Missing evaluation payload.");
}

$contentArray = json_decode($_GET['contentDataText'], true);
if (!is_array($contentArray) || count($contentArray) < 21) {
    respond(false, "Invalid evaluation payload.");
}

$fieldSupervisorId = trim((string)$contentArray[19]);
$studentId = trim((string)$contentArray[20]);
$q1 = trim((string)$contentArray[0]);
$q2 = trim((string)$contentArray[1]);
$q3 = trim((string)$contentArray[2]);
$q4 = trim((string)$contentArray[3]);
$fieldComment = trim((string)$contentArray[18]);

if ($fieldSupervisorId === '' || $studentId === '') {
    respond(false, "Missing supervisor or student details.");
}

$answers = array();
for ($i = 1; $i <= 14; $i++) {
    $raw = isset($contentArray[$i + 3]) ? (int)$contentArray[$i + 3] : 0;
    if ($raw < 0) {
        $raw = 0;
    }
    if ($raw > 5) {
        $raw = 5;
    }
    $answers[$i] = (string)$raw;
}

$safeSupervisorId = mysqli_real_escape_string($conn, $fieldSupervisorId);
$safeStudentId = mysqli_real_escape_string($conn, $studentId);
$safeQ1 = mysqli_real_escape_string($conn, $q1);
$safeQ2 = mysqli_real_escape_string($conn, $q2);
$safeQ3 = mysqli_real_escape_string($conn, $q3);
$safeQ4 = mysqli_real_escape_string($conn, $q4);
$safeFieldComment = mysqli_real_escape_string($conn, $fieldComment);

// Confirm student belongs to logged field supervisor before allowing save.
$studentCheckSql = "SELECT `univ_supervisor_id` FROM `student` WHERE `student_id` = '".$safeStudentId."' AND `f_supervisor_id` = '".$safeSupervisorId."' LIMIT 1";
$studentCheckResult = mysqli_query($conn, $studentCheckSql);
if (!$studentCheckResult || mysqli_num_rows($studentCheckResult) < 1) {
    respond(false, "Student is not assigned to this field supervisor.");
}

$studentRow = mysqli_fetch_assoc($studentCheckResult);
$univSupervisorId = isset($studentRow['univ_supervisor_id']) ? trim((string)$studentRow['univ_supervisor_id']) : '';
$safeUnivSupervisorId = mysqli_real_escape_string($conn, $univSupervisorId);

$refColumn = pickReferenceColumn($conn);
$existsSql = "SELECT `student_id`,`univ_supervisor_id`,`chapter1`,`chapter2`,`chapter3`,`chapter4`,`".$refColumn."` AS `report_reference`,`others` FROM `mark` WHERE `student_id` = '".$safeStudentId."' LIMIT 1";
$existsResult = mysqli_query($conn, $existsSql);
if (!$existsResult) {
    respond(false, "Failed to read existing evaluation row.");
}

if (mysqli_num_rows($existsResult) > 0) {
    $existing = mysqli_fetch_assoc($existsResult);
    $savedUnivId = isset($existing['univ_supervisor_id']) ? mysqli_real_escape_string($conn, (string)$existing['univ_supervisor_id']) : '';
    $setParts = array(
        "`answer1`='".$answers[1]."'",
        "`answer2`='".$answers[2]."'",
        "`answer3`='".$answers[3]."'",
        "`answer4`='".$answers[4]."'",
        "`answer5`='".$answers[5]."'",
        "`answer6`='".$answers[6]."'",
        "`answer7`='".$answers[7]."'",
        "`answer8`='".$answers[8]."'",
        "`answer9`='".$answers[9]."'",
        "`answer10`='".$answers[10]."'",
        "`answer11`='".$answers[11]."'",
        "`answer12`='".$answers[12]."'",
        "`answer13`='".$answers[13]."'",
        "`answer14`='".$answers[14]."'",
        "`univ_supervisor_id`='".($savedUnivId !== '' ? $savedUnivId : $safeUnivSupervisorId)."'"
    );

    if (columnExists($conn, 'mark', 'question1')) {
        $setParts[] = "`question1`='".$safeQ1."'";
    }
    if (columnExists($conn, 'mark', 'question2')) {
        $setParts[] = "`question2`='".$safeQ2."'";
    }
    if (columnExists($conn, 'mark', 'question3')) {
        $setParts[] = "`question3`='".$safeQ3."'";
    }
    if (columnExists($conn, 'mark', 'question4')) {
        $setParts[] = "`question4`='".$safeQ4."'";
    }
    if (columnExists($conn, 'mark', 'field_comment')) {
        $setParts[] = "`field_comment`='".$safeFieldComment."'";
    }
    if (columnExists($conn, 'mark', 'f_supervisor_id')) {
        $setParts[] = "`f_supervisor_id`='".$safeSupervisorId."'";
    }

    $updateSql = "UPDATE `mark` SET ".implode(",\n            ", $setParts)." WHERE `student_id`='".$safeStudentId."'";

    if (!mysqli_query($conn, $updateSql)) {
        respond(false, "Failed to update evaluation: ".mysqli_error($conn));
    }

    $notifyStatus = '';
    notifyStudentFieldMarks($conn, $studentId, $fieldSupervisorId, $answers, $fieldComment, $notifyStatus);

    respond(true, "Evaluation updated successfully. ".$notifyStatus);
}

$insertColumns = array(
    "`student_id`",
    "`univ_supervisor_id`",
    "`answer1`","`answer2`","`answer3`","`answer4`","`answer5`","`answer6`","`answer7`",
    "`answer8`","`answer9`","`answer10`","`answer11`","`answer12`","`answer13`","`answer14`",
    "`chapter1`","`chapter2`","`chapter3`","`chapter4`","`".$refColumn."`","`others`"
);

$insertValues = array(
    "'".$safeStudentId."'",
    "'".$safeUnivSupervisorId."'",
    "'".$answers[1]."'","'".$answers[2]."'","'".$answers[3]."'","'".$answers[4]."'","'".$answers[5]."'","'".$answers[6]."'","'".$answers[7]."'",
    "'".$answers[8]."'","'".$answers[9]."'","'".$answers[10]."'","'".$answers[11]."'","'".$answers[12]."'","'".$answers[13]."'","'".$answers[14]."'",
    "'0'","'0'","'0'","'0'","'0'","'0'"
);

if (columnExists($conn, 'mark', 'question1')) {
    $insertColumns[] = "`question1`";
    $insertValues[] = "'".$safeQ1."'";
}
if (columnExists($conn, 'mark', 'question2')) {
    $insertColumns[] = "`question2`";
    $insertValues[] = "'".$safeQ2."'";
}
if (columnExists($conn, 'mark', 'question3')) {
    $insertColumns[] = "`question3`";
    $insertValues[] = "'".$safeQ3."'";
}
if (columnExists($conn, 'mark', 'question4')) {
    $insertColumns[] = "`question4`";
    $insertValues[] = "'".$safeQ4."'";
}
if (columnExists($conn, 'mark', 'field_comment')) {
    $insertColumns[] = "`field_comment`";
    $insertValues[] = "'".$safeFieldComment."'";
}
if (columnExists($conn, 'mark', 'f_supervisor_id')) {
    $insertColumns[] = "`f_supervisor_id`";
    $insertValues[] = "'".$safeSupervisorId."'";
}

$insertSql = "INSERT INTO `mark`(".implode(",", $insertColumns).") VALUES (".implode(",", $insertValues).")";

if (!mysqli_query($conn, $insertSql)) {
    respond(false, "Failed to save evaluation: ".mysqli_error($conn));
}

 $notifyStatus = '';
notifyStudentFieldMarks($conn, $studentId, $fieldSupervisorId, $answers, $fieldComment, $notifyStatus);

respond(true, "Evaluation saved successfully. ".$notifyStatus);
?>
