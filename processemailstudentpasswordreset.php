<?php
include('dbconfig.php');
require_once('constants/email-template.php');
require_once('constants/mail-config.php');
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

function resetRedirect($message, $target = 'passwordrequest.php') {
    umuRenderSystemPopupResponse($message, $target, 'Password Reset Request', 'Continue', 'info');
}

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
if ($id === '') {
    resetRedirect('Invalid request: missing student ID.');
}

$idSafe = mysqli_real_escape_string($conn, $id);
$studentSql = "SELECT `student_id`, `fname`, `lname`, `email` FROM `student` WHERE `student_id` = '".$idSafe."' LIMIT 1";
$studentRes = mysqli_query($conn, $studentSql);
if (!$studentRes || mysqli_num_rows($studentRes) === 0) {
    resetRedirect('Student account was not found.');
}

$student = mysqli_fetch_assoc($studentRes);
$name = trim(((string)$student['fname']).' '.((string)$student['lname']));
$studentmail = trim((string)$student['email']);
if ($studentmail === '') {
    resetRedirect('Password reset could not continue because no student email is registered.');
}

$tempid = '';
$tokenError = '';
if (!umuCreatePasswordSetupToken($conn, $id, $tempid, $tokenError)) {
    resetRedirect($tokenError !== '' ? $tokenError : 'Could not create password reset request. Please try again.');
}

if (file_exists(__DIR__.'/vendor/autoload.php')) {
    require_once(__DIR__.'/vendor/autoload.php');
}
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    require_once(__DIR__.'/PHPMailer/src/Exception.php');
    require_once(__DIR__.'/PHPMailer/src/PHPMailer.php');
    require_once(__DIR__.'/PHPMailer/src/SMTP.php');
}
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    resetRedirect('Reset request was saved, but email library is unavailable right now.');
}

$subject = 'Uganda Martyrs University - Online Internship Assessment Tool (Password Reset)';
$resetUrl = umuAppBaseUrl().'/reset.php?id='.urlencode($id);
$messageIntro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'</strong>,</p>'
    .'<p style="margin:0;">We received your password reset request. Use the temporary ID below, then click the button to set a new password.</p>';
$message = umuBuildEmailTemplate(
    'Password Reset Request',
    $messageIntro,
    array(
        'Temporary ID' => $tempid,
        'Reset Link' => $resetUrl,
        'Note' => 'If you did not request this, please ignore this email.'
    ),
    'Set New Password',
    $resetUrl,
    '<p style="margin:0;">Coordinator<br>Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>'
);

$mail = new \PHPMailer\PHPMailer\PHPMailer();
configureSmtpMailer($mail);
$mail->AddAddress($studentmail, $name !== '' ? $name : 'Student');
$mail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
$mail->WordWrap = 50;
$mail->IsHTML(true);
$mail->Subject = $subject;
$mail->Body = $message;
$mail->AltBody = 'Password reset request. Temporary ID: '.$tempid.'. Open this link to set a new password: '.$resetUrl;

if (!$mail->Send()) {
    resetRedirect('Reset request was saved, but email could not be sent now. Please contact support.');
}

resetRedirect('Password reset instructions were sent to your email address.', 'resetpasswordthankyou.php');
