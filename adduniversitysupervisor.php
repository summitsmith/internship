<?php
include('dbconfig.php');
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

function supervisorRedirect($target, $message) {
    umuRenderSystemPopupResponse($message, $target, 'University Supervisor', 'Continue', 'info');
}

$fname = isset($_POST['firstname']) ? trim((string)$_POST['firstname']) : '';
$lname = isset($_POST['lastname']) ? trim((string)$_POST['lastname']) : '';
$tel = isset($_POST['tel']) ? trim((string)$_POST['tel']) : '';
$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$username = $email;
$password = isset($_POST['password']) ? trim((string)$_POST['password']) : '';

if ($fname === '' || $lname === '' || $tel === '' || $email === '' || $username === '' || $password === '') {
    supervisorRedirect('signup_new.php', 'Error! Please fill all fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    supervisorRedirect('signup_new.php', 'Please provide a valid email address.');
}

if (umuIsStudentEmailAddress($email)) {
    supervisorRedirect('signup_new.php', 'Student emails cannot be used for university supervisors.');
}

$duplicateError = '';
if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
    supervisorRedirect('signup_new.php', $duplicateError);
}

$designation = 'universitysupervisor';
$supervisorid = 'UMU0001';
$sqlid = "SELECT `univ_supervisor_id` AS max FROM `universitysupervisor` ORDER BY `univ_supervisor_id` DESC LIMIT 1";
$resultmax = mysqli_query($conn, $sqlid);
if ($resultmax && ($row = mysqli_fetch_assoc($resultmax)) && !empty($row['max'])) {
    $next = (int) preg_replace('/\D/', '', (string)$row['max']) + 1;
    $supervisorid = 'UMU'.str_pad((string)$next, 4, '0', STR_PAD_LEFT);
}

$supervisorSafe = mysqli_real_escape_string($conn, $supervisorid);
$fnameSafe = mysqli_real_escape_string($conn, $fname);
$lnameSafe = mysqli_real_escape_string($conn, $lname);
$telSafe = mysqli_real_escape_string($conn, $tel);
$emailSafe = mysqli_real_escape_string($conn, $email);
$usernameSafe = mysqli_real_escape_string($conn, $username);
$passwordSafe = mysqli_real_escape_string($conn, $password);
$designationSafe = mysqli_real_escape_string($conn, $designation);

$sqlUser = "INSERT INTO user (user_id, username, password, designation) VALUES ('$supervisorSafe', '$usernameSafe', '$passwordSafe', '$designationSafe')";
$sqlSupervisor = "INSERT INTO universitysupervisor(univ_supervisor_id, fname, lname, email, tel) VALUES ('$supervisorSafe', '$fnameSafe', '$lnameSafe', '$emailSafe', '$telSafe')";

if (!mysqli_query($conn, $sqlUser) || !mysqli_query($conn, $sqlSupervisor)) {
    supervisorRedirect('signup_new.php', 'Failed to create university supervisor account. '.mysqli_error($conn));
}

$setupError = '';
$setupSent = umuSendAccountSetupEmail($conn, $supervisorid, $email, $fname.' '.$lname, 'University Supervisor', $setupError);
if (!$setupSent) {
    supervisorRedirect('supervisorhome.php', 'University supervisor account created, but password setup email could not be sent now.');
}

supervisorRedirect('supervisorhome.php', 'University supervisor account created and password setup email sent.');
