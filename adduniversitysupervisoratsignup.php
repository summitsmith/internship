<?php
require_once('constants/session-init.php');
include('dbconfig.php');
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

$adminId = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
$_SESSION['id'] = $adminId;
if ($adminId === '') {
    header('Location:index.php');
    exit;
}

$lname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
$fname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
$phonenumber = isset($_POST['phonenumber']) ? trim($_POST['phonenumber']) : '';
$email = isset($_POST['emailaddress']) ? trim($_POST['emailaddress']) : '';

if ($fname === '' || $lname === '' || $phonenumber === '' || $email === '') {
    umuRenderSystemPopupResponse('Please fill all required supervisor fields.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'warning');
}

$password = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
$username = $email;
$designation = 'universitysupervisor';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    umuRenderSystemPopupResponse('Please provide a valid email address.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'warning');
}

if (umuIsStudentEmailAddress($email)) {
    umuRenderSystemPopupResponse('Student emails cannot be used for university supervisors.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'danger');
}

$duplicateError = '';
if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
    umuRenderSystemPopupResponse($duplicateError, 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'danger');
}

$sqlid = "SELECT `univ_supervisor_id` AS max FROM `universitysupervisor` ORDER BY `univ_supervisor_id` DESC LIMIT 1";
$resultmax = mysqli_query($conn, $sqlid);
$row = $resultmax ? mysqli_fetch_array($resultmax) : null;
$maxId = $row ? $row['max'] : null;
if ($maxId === null || $maxId === '') {
    $supervisorid = 'UMU0001';
} else {
    $next = (int) preg_replace('/\D/', '', $maxId) + 1;
    $supervisorid = 'UMU'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
}

$supervisoridSafe = mysqli_real_escape_string($conn, $supervisorid);
$fnameSafe = mysqli_real_escape_string($conn, $fname);
$lnameSafe = mysqli_real_escape_string($conn, $lname);
$phoneSafe = mysqli_real_escape_string($conn, $phonenumber);
$emailSafe = mysqli_real_escape_string($conn, $email);
$usernameSafe = mysqli_real_escape_string($conn, $username);
$passwordSafe = mysqli_real_escape_string($conn, $password);
$designationSafe = mysqli_real_escape_string($conn, $designation);

$existsSql = "SELECT 1 FROM user WHERE username = '$usernameSafe' LIMIT 1";
$existsRes = mysqli_query($conn, $existsSql);
if ($existsRes && mysqli_num_rows($existsRes) > 0) {
    umuRenderSystemPopupResponse('A user with this email already exists.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'danger');
}

$sqlUser = "INSERT INTO user (user_id, password, username, designation) VALUES ('$supervisoridSafe', '$passwordSafe', '$usernameSafe', '$designationSafe')";
$sqlSupervisor = "INSERT INTO universitysupervisor (univ_supervisor_id, fname, lname, tel, email) VALUES ('$supervisoridSafe', '$fnameSafe', '$lnameSafe', '$phoneSafe', '$emailSafe')";

if (!mysqli_query($conn, $sqlUser) || !mysqli_query($conn, $sqlSupervisor)) {
    umuRenderSystemPopupResponse('Failed to save university supervisor details.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'danger');
}

$supervisorEmailError = '';
$supervisorEmailSent = umuSendAccountSetupEmail($conn, $supervisorid, $email, $fname.' '.$lname, 'University Supervisor', $supervisorEmailError);

if (!$supervisorEmailSent) {
    umuRenderSystemPopupResponse('Supervisor account was created, but the password setup email could not be sent right now.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'warning');
}

umuRenderSystemPopupResponse('University Supervisor account created and password setup email sent.', 'adminregistration.php?id='.rawurlencode($adminId), 'Add University Supervisor', 'Back to Admin', 'success');
