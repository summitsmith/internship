<?php
require_once('constants/session-init.php');
include('dbconfig.php');
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

$id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
$_SESSION['id'] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}

$lname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
$fname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
$regno = isset($_POST['regno']) ? trim($_POST['regno']) : '';
$course = isset($_POST['course']) ? trim($_POST['course']) : '';
$phonenumber = isset($_POST['phonenumber']) ? trim($_POST['phonenumber']) : '';
$email = isset($_POST['emailaddress']) ? trim($_POST['emailaddress']) : '';
$campus = isset($_POST['campus']) ? trim($_POST['campus']) : '';

if ($fname === '' || $lname === '' || $regno === '' || $course === '' || $phonenumber === '' || $email === '') {
    umuRenderSystemPopupResponse('Please fill all required student fields.', 'adminregistration.php?id='.rawurlencode($id), 'Add Student', 'Back to Admin', 'warning');
}

$regnoSafe = mysqli_real_escape_string($conn, $regno);
$emailSafe = mysqli_real_escape_string($conn, $email);
$fnameSafe = mysqli_real_escape_string($conn, $fname);
$lnameSafe = mysqli_real_escape_string($conn, $lname);
$courseSafe = mysqli_real_escape_string($conn, $course);
$phoneSafe = mysqli_real_escape_string($conn, $phonenumber);
$campusSafe = mysqli_real_escape_string($conn, $campus);
$password = 'changeme';
$designation = 'student';
$designationSafe = mysqli_real_escape_string($conn, $designation);

$duplicateError = '';
if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
    umuRenderSystemPopupResponse($duplicateError, 'adminregistration.php?id='.rawurlencode($id), 'Add Student', 'Back to Admin', 'danger');
}

$existsSql = "SELECT 1 FROM user WHERE user_id = '$regnoSafe' LIMIT 1";
$existsRes = mysqli_query($conn, $existsSql);
if ($existsRes && mysqli_num_rows($existsRes) > 0) {
    umuRenderSystemPopupResponse('Student ID or email already exists.', 'adminregistration.php?id='.rawurlencode($id), 'Add Student', 'Back to Admin', 'danger');
}

$sqlUser = "INSERT INTO user (user_id, username, password, designation) VALUES ('$regnoSafe', '$emailSafe', '$password', '$designationSafe')";
$sqlStudent = "INSERT INTO student (student_id, fname, lname, course, tel, email, campus) VALUES ('$regnoSafe', '$fnameSafe', '$lnameSafe', '$courseSafe', '$phoneSafe', '$emailSafe', '$campusSafe')";

if (!mysqli_query($conn, $sqlUser) || !mysqli_query($conn, $sqlStudent)) {
    umuRenderSystemPopupResponse('Failed to save student details.', 'adminregistration.php?id='.rawurlencode($id), 'Add Student', 'Back to Admin', 'danger');
}

$studentEmailError = '';
$studentEmailSent = umuSendAccountSetupEmail($conn, $regno, $email, $fname.' '.$lname, 'Student', $studentEmailError);

if (!$studentEmailSent) {
    umuRenderSystemPopupResponse('Student account was created, but the password setup email could not be sent right now.', 'adminregistration.php?id='.rawurlencode($id), 'Add Student', 'Back to Admin', 'warning');
}

umuRenderSystemPopupResponse('Student account has been created and a password setup email has been sent.', 'adminregistration.php?id='.rawurlencode($id), 'Add Student', 'Back to Admin', 'success');
