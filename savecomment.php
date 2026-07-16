<?php
include('dbconfig.php');
require_once('constants/account-setup-email.php');

$weeknum = isset($_GET['weeknumber']) ? trim($_GET['weeknumber']) : '';
$commenttxt = isset($_GET['comment']) ? trim($_GET['comment']) : '';
$regno = isset($_GET['regnumber']) ? trim($_GET['regnumber']) : '';
$id = isset($_GET['fieldsupervisorid']) ? trim($_GET['fieldsupervisorid']) : '';

if ($weeknum === '' || $commenttxt === '' || $regno === '' || $id === '') {
    echo "Missing required fields.";
    exit;
}

$weeknumSafe = mysqli_real_escape_string($conn, $weeknum);
$commentSafe = mysqli_real_escape_string($conn, $commenttxt);
$regnoSafe = mysqli_real_escape_string($conn, $regno);
$idSafe = mysqli_real_escape_string($conn, $id);

$sql = "INSERT INTO `logbookcoments`(
            `dateofentry`,`weeknumber`,`weekcomment`,`studentid`,`supervisorid`
        ) VALUES (
            CURRENT_DATE,'".$weeknumSafe."','".$commentSafe."','".$regnoSafe."','".$idSafe."'
        )";

if (!mysqli_query($conn, $sql)) {
    echo mysqli_error($conn);
    exit;
}

$emailNotice = 'Comment saved. Notification email not sent (student email missing/invalid).';

$notifySql = "SELECT s.fname AS student_fname, s.lname AS student_lname, s.email AS student_email, f.fname AS supervisor_fname, f.lname AS supervisor_lname FROM student s LEFT JOIN fieldsupervisor f ON f.f_supervisor_id = '".$idSafe."' WHERE s.student_id = '".$regnoSafe."' LIMIT 1";
$notifyRes = mysqli_query($conn, $notifySql);
if ($notifyRes && mysqli_num_rows($notifyRes) > 0) {
    $notifyRow = mysqli_fetch_assoc($notifyRes);
    $studentEmail = isset($notifyRow['student_email']) ? trim((string)$notifyRow['student_email']) : '';
    $studentName = trim(((string)(isset($notifyRow['student_fname']) ? $notifyRow['student_fname'] : '')).' '.((string)(isset($notifyRow['student_lname']) ? $notifyRow['student_lname'] : '')));
    $supervisorName = trim(((string)(isset($notifyRow['supervisor_fname']) ? $notifyRow['supervisor_fname'] : '')).' '.((string)(isset($notifyRow['supervisor_lname']) ? $notifyRow['supervisor_lname'] : '')));

    if ($studentEmail !== '' && filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
        $actionUrl = umuAppBaseUrl().'/viewcomments.php?id='.urlencode($regno);
        $intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentName !== '' ? $studentName : 'Student', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
            .'<p style="margin:0;">Your field supervisor has added a new comment on your logbook.</p>';
        $mailError = '';
        if (umuSendSystemNotificationEmail(
            $studentEmail,
            $studentName,
            'New Supervisor Comment - Internship System',
            'New Field Supervisor Comment',
            $intro,
            array(
                'Week' => (string)$weeknum,
                'Student ID' => (string)$regno,
                'Supervisor' => ($supervisorName !== '' ? $supervisorName : $id),
                'Comment' => (string)$commenttxt
            ),
            'View Comments',
            $actionUrl,
            'A new comment was added to your logbook for '.$weeknum.'.',
            $mailError
        )) {
            $emailNotice = 'Comment saved. Notification email sent to student.';
        } else {
            $emailNotice = 'Comment saved. Notification email failed to send to student.';
        }
    }
}

echo $emailNotice;
?>
