<?php
include "constants/head.php";
include('dbconfig.php');
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
$_SESSION['id'] = $id;

function signupRedirect($id, $message) {
    umuRenderSystemPopupResponse($message, 'students-dashboard.php?id='.rawurlencode((string)$id), 'Student Signup', 'Continue', 'success');
}

$username = isset($_GET['username']) ? trim((string)$_GET['username']) : '';
$password = isset($_GET['password']) ? trim((string)$_GET['password']) : '';
$designation = 'student';

$firstname = isset($_GET['firstname']) ? trim((string)$_GET['firstname']) : '';
$lastname = isset($_GET['lastname']) ? trim((string)$_GET['lastname']) : '';
$registrationnumber = isset($_GET['registrationnumber']) ? trim((string)$_GET['registrationnumber']) : '';

$telnumber = isset($_GET['telnumber']) ? trim((string)$_GET['telnumber']) : '';
$email = isset($_GET['email']) ? trim((string)$_GET['email']) : '';
$course = isset($_GET['course']) ? trim((string)$_GET['course']) : '';

if ($username === '' || $password === '' || $firstname === '' || $lastname === '' || $registrationnumber === '' || $telnumber === '' || $email === '' || $course === '') {
    signupRedirect($id, 'Please provide all required signup details.');
}

$registrationSafe = mysqli_real_escape_string($conn, $registrationnumber);
$usernameSafe = mysqli_real_escape_string($conn, $username);
$passwordSafe = mysqli_real_escape_string($conn, $password);
$designationSafe = mysqli_real_escape_string($conn, $designation);
$firstnameSafe = mysqli_real_escape_string($conn, $firstname);
$lastnameSafe = mysqli_real_escape_string($conn, $lastname);
$courseSafe = mysqli_real_escape_string($conn, $course);
$telSafe = mysqli_real_escape_string($conn, $telnumber);
$emailSafe = mysqli_real_escape_string($conn, $email);

$existsSql = "SELECT 1 FROM user WHERE user_id = '$registrationSafe' OR username = '$usernameSafe' LIMIT 1";
$existsRes = mysqli_query($conn, $existsSql);
if ($existsRes && mysqli_num_rows($existsRes) > 0) {
    signupRedirect($id, 'An account with this registration number or username already exists.');
}

$sql1 = "INSERT INTO `user`(`user_id`, `username`, `password`, `designation`) VALUES ('$registrationSafe','$usernameSafe','$passwordSafe','$designationSafe')";
$sql2 = "INSERT INTO `student`(`student_id`, `fname`, `lname`, `course`, `tel`, `email`) VALUES ('$registrationSafe','$firstnameSafe','$lastnameSafe','$courseSafe','$telSafe','$emailSafe')";

if (!mysqli_query($conn, $sql1) || !mysqli_query($conn, $sql2)) {
    signupRedirect($id, 'Signup failed: '.mysqli_error($conn));
}

$setupError = '';
$setupSent = umuSendAccountSetupEmail($conn, $registrationnumber, $email, $firstname.' '.$lastname, 'Student', $setupError);
if (!$setupSent) {
    signupRedirect($id, 'Signup completed, but password setup email could not be sent right now.');
}

signupRedirect($id, 'Signup completed successfully. A password setup email has been sent.');
