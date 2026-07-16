<?php
require_once('constants/session-init.php');
include('dbconfig.php');
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$_SESSION['id'] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location:assignsupervisors.php?id='.urlencode($id));
    exit;
}

$regnos = isset($_POST['regs']) && is_array($_POST['regs']) ? $_POST['regs'] : array();
$supervisorid = isset($_POST['supervisor']) ? trim($_POST['supervisor']) : '';

if ($supervisorid === '' || count($regnos) === 0) {
    umuRenderSystemPopupResponse('Please select a supervisor and at least one student.', 'assignsupervisors.php?id='.rawurlencode($id), 'Assign Supervisors', 'Back', 'warning');
}

$supervisoridSafe = mysqli_real_escape_string($conn, $supervisorid);
$supervisorSql = "SELECT `fname`,`lname`,`email`,`tel`,`univ_supervisor_id` FROM `universitysupervisor` WHERE `univ_supervisor_id`='".$supervisoridSafe."' LIMIT 1";
$supervisorRes = mysqli_query($conn, $supervisorSql);
$supervisorRow = ($supervisorRes && mysqli_num_rows($supervisorRes) > 0) ? mysqli_fetch_assoc($supervisorRes) : null;

$supervisorName = '';
$supervisorEmail = '';
$supervisorTel = '';
if (is_array($supervisorRow)) {
    $supervisorName = trim(((string)$supervisorRow['fname']).' '.((string)$supervisorRow['lname']));
    $supervisorEmail = trim((string)$supervisorRow['email']);
    $supervisorTel = trim((string)$supervisorRow['tel']);
}

$assignedCount = 0;
$failedCount = 0;
$supervisorEmailSent = 0;
$supervisorEmailFailed = 0;
$studentEmailSent = 0;
$studentEmailFailed = 0;

foreach ($regnos as $regno) {
    $regno = trim($regno);
    if ($regno === '') {
        continue;
    }
    $regnoSafe = mysqli_real_escape_string($conn, $regno);
    $sql = "UPDATE `student` SET `univ_supervisor_id`='".$supervisoridSafe."' WHERE `student_id`='".$regnoSafe."'";
    if (!mysqli_query($conn, $sql) || mysqli_affected_rows($conn) < 1) {
        $failedCount++;
        continue;
    }

    $assignedCount++;

    $studentSql = "SELECT `fname`,`lname`,`email`,`course` FROM `student` WHERE `student_id`='".$regnoSafe."' LIMIT 1";
    $studentRes = mysqli_query($conn, $studentSql);
    $studentRow = ($studentRes && mysqli_num_rows($studentRes) > 0) ? mysqli_fetch_assoc($studentRes) : null;
    $studentName = '';
    $studentEmail = '';
    $studentCourse = '';
    if (is_array($studentRow)) {
        $studentName = trim(((string)$studentRow['fname']).' '.((string)$studentRow['lname']));
        $studentEmail = trim((string)$studentRow['email']);
        $studentCourse = trim((string)$studentRow['course']);
    }

    if ($supervisorEmail !== '' && filter_var($supervisorEmail, FILTER_VALIDATE_EMAIL)) {
        $supActionUrl = umuAppBaseUrl().'/studentsuniversitysupervisor.php?id='.urlencode($supervisorid);
        $supIntro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($supervisorName !== '' ? $supervisorName : 'Supervisor', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
            .'<p style="margin:0;">A student has been allocated to you for internship supervision.</p>';
        $supMailError = '';
        if (umuSendSystemNotificationEmail(
            $supervisorEmail,
            $supervisorName,
            'New Student Allocation - Internship System',
            'Student Allocated To You',
            $supIntro,
            array(
                'Student' => ($studentName !== '' ? $studentName : $regno),
                'Student ID' => (string)$regno,
                'Program' => (string)$studentCourse
            ),
            'View Assigned Students',
            $supActionUrl,
            'A new student ('.$regno.') was allocated to your supervision list.',
            $supMailError
        )) {
            $supervisorEmailSent++;
        } else {
            $supervisorEmailFailed++;
        }
    } else {
        $supervisorEmailFailed++;
    }

    if ($studentEmail !== '' && filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
        $stdActionUrl = umuAppBaseUrl().'/contact.php?id='.urlencode($regno);
        $stdIntro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentName !== '' ? $studentName : 'Student', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
            .'<p style="margin:0;">You have been assigned a university supervisor.</p>';
        $stdMailError = '';
        if (umuSendSystemNotificationEmail(
            $studentEmail,
            $studentName,
            'University Supervisor Assigned - Internship System',
            'Your University Supervisor Details',
            $stdIntro,
            array(
                'Supervisor Name' => ($supervisorName !== '' ? $supervisorName : $supervisorid),
                'Supervisor Email' => ($supervisorEmail !== '' ? $supervisorEmail : 'Not available'),
                'Supervisor Phone' => ($supervisorTel !== '' ? $supervisorTel : 'Not available'),
                'Student ID' => (string)$regno
            ),
            'View Contacts',
            $stdActionUrl,
            'You have been assigned a university supervisor: '.$supervisorName.' ('.$supervisorEmail.', '.$supervisorTel.').',
            $stdMailError
        )) {
            $studentEmailSent++;
        } else {
            $studentEmailFailed++;
        }
    } else {
        $studentEmailFailed++;
    }
}

$summary = 'Allocation complete. Assigned '.$assignedCount.' student(s)';
if ($failedCount > 0) {
    $summary .= ', failed '.$failedCount;
}
$summary .= '. Supervisor emails: '.$supervisorEmailSent.' sent, '.$supervisorEmailFailed.' failed.';
$summary .= ' Student emails: '.$studentEmailSent.' sent, '.$studentEmailFailed.' failed.';

umuRenderSystemPopupResponse($summary, 'assignsupervisors.php?id='.rawurlencode($id), 'Assign Supervisors', 'Continue', 'info');
?>
