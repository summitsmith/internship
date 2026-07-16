<?php
include "inactivity.php";
include "dbconfig.php";
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

if (!isset($_SESSION['id'])) {
    header("Location:index.php");
    exit;
}

$adminId = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($adminId === '') {
    header("Location:index.php");
    exit;
}

function backToStudentEditor($adminId, $message) {
    umuRenderSystemPopupResponse($message, 'admin-edit-students.php?id='.rawurlencode((string)$adminId), 'Edit Student Details', 'Back to Students', 'info');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    backToStudentEditor($adminId, 'Invalid request.');
}

$action = isset($_POST['action']) ? trim($_POST['action']) : '';
if ($action !== 'update') {
    backToStudentEditor($adminId, 'Unsupported action.');
}

$studentId = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
$fname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
$lname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
$course = isset($_POST['course']) ? trim($_POST['course']) : '';
$phone = isset($_POST['phonenumber']) ? trim($_POST['phonenumber']) : '';
$email = isset($_POST['emailaddress']) ? trim($_POST['emailaddress']) : '';
$campus = isset($_POST['campus']) ? trim($_POST['campus']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($studentId === '' || $fname === '' || $lname === '' || $course === '' || $phone === '' || $email === '') {
    backToStudentEditor($adminId, 'Please fill all required fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    backToStudentEditor($adminId, 'Please provide a valid email address.');
}

$duplicateError = '';
if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError, $studentId)) {
    backToStudentEditor($adminId, $duplicateError);
}

mysqli_begin_transaction($conn);

try {
    $studentIdSafe = mysqli_real_escape_string($conn, $studentId);

    $checkSql = "SELECT student_id, fname, lname, course, tel, email, campus FROM student WHERE student_id = '$studentIdSafe' LIMIT 1";
    $checkRes = mysqli_query($conn, $checkSql);
    if (!$checkRes || mysqli_num_rows($checkRes) === 0) {
        throw new Exception('Student record was not found.');
    }

    $fnameSafe = mysqli_real_escape_string($conn, $fname);
    $lnameSafe = mysqli_real_escape_string($conn, $lname);
    $courseSafe = mysqli_real_escape_string($conn, $course);
    $phoneSafe = mysqli_real_escape_string($conn, $phone);
    $emailSafe = mysqli_real_escape_string($conn, $email);
    $campusSafe = mysqli_real_escape_string($conn, $campus);

    $sqlStudent = "UPDATE student
                   SET fname = '$fnameSafe',
                       lname = '$lnameSafe',
                       course = '$courseSafe',
                       tel = '$phoneSafe',
                       email = '$emailSafe',
                       campus = '$campusSafe'
                   WHERE student_id = '$studentIdSafe'";
    if (!mysqli_query($conn, $sqlStudent)) {
        throw new Exception(mysqli_error($conn));
    }

    $sqlUser = "UPDATE user SET username = '$emailSafe' WHERE user_id = '$studentIdSafe' AND designation = 'student'";
    if (!mysqli_query($conn, $sqlUser)) {
        throw new Exception(mysqli_error($conn));
    }

    if ($password !== '') {
        $passwordSafe = mysqli_real_escape_string($conn, $password);
        $sqlPassword = "UPDATE user SET password = '$passwordSafe' WHERE user_id = '$studentIdSafe' AND designation = 'student'";
        if (!mysqli_query($conn, $sqlPassword)) {
            throw new Exception(mysqli_error($conn));
        }
    }

    mysqli_commit($conn);

    $studentName = trim($fname.' '.$lname);
    $emailError = '';
    $subject = 'Student Profile Updated';
    $title = 'Your Student Profile Was Updated';
    $intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8').'</strong>,</p>'
        .'<p style="margin:0;">Your details in the UMU Internship System were updated by the administrator. Please review the updated information below.</p>';
    $actionUrl = umuAppBaseUrl().'/viewprofilestd.php?id='.urlencode((string)$studentId);
    $altBody = 'Your student details were updated. Student ID: '.$studentId.', Name: '.$studentName.', Course: '.$course.', Phone: '.$phone.', Email: '.$email.', Campus: '.$campus.'.';

    $emailSent = umuSendSystemNotificationEmail(
        $email,
        $studentName,
        $subject,
        $title,
        $intro,
        array(
            'Student ID' => $studentId,
            'Name' => $studentName,
            'Course' => $course,
            'Phone' => $phone,
            'Email' => $email,
            'Campus' => $campus === '' ? 'N/A' : $campus,
            'Updated By' => 'Admin '.$adminId,
            'Updated On' => date('Y-m-d H:i:s')
        ),
        'View My Profile',
        $actionUrl,
        $altBody,
        $emailError
    );

    if (!$emailSent) {
        backToStudentEditor($adminId, 'Student details updated, but the email notification could not be sent right now.');
    }

    backToStudentEditor($adminId, 'Student details updated and email notification sent successfully.');
} catch (Exception $e) {
    mysqli_rollback($conn);
    backToStudentEditor($adminId, 'Action failed: '.$e->getMessage());
}
?>
