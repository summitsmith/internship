<?php
include('dbconfig.php');
require_once('constants/email-template.php');
require_once('constants/mail-config.php');
require_once('constants/google-auth.php');
require_once('constants/system-popup-response.php');

function completeResetRedirect($message, $target = 'resetpasswordthankyou.php') {
    umuRenderSystemPopupResponse($message, $target, 'Reset Password', 'Continue', 'info');
}

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
$tempid = isset($_GET['tempid']) ? trim((string)$_GET['tempid']) : '';
$newpass = isset($_GET['newpass']) ? trim((string)$_GET['newpass']) : '';
$username = isset($_GET['username']) ? trim((string)$_GET['username']) : '';
$category = isset($_GET['desg']) ? trim((string)$_GET['desg']) : '';
$enableGoogle = isset($_GET['enable_google']) && trim((string)$_GET['enable_google']) === '1';

if ($id === '' || $tempid === '' || $newpass === '' || $username === '' || $category === '') {
    completeResetRedirect('Invalid reset request. Missing required details.', 'passwordrequest.php');
}

$idSafe = mysqli_real_escape_string($conn, $id);
$tempSafe = mysqli_real_escape_string($conn, $tempid);
$newpassSafe = mysqli_real_escape_string($conn, $newpass);
$usernameSafe = mysqli_real_escape_string($conn, $username);
$categorySafe = mysqli_real_escape_string($conn, $category);

if ($enableGoogle) {
    $schemaError = '';
    if (!umuEnsureGoogleAuthColumns($conn, $schemaError)) {
        completeResetRedirect('Password update cannot continue because Google auth schema is unavailable.', 'passwordrequest.php');
    }
}

$pendingSql = "SELECT 1 FROM `password_recovery` WHERE `user_id`='".$idSafe."' AND `recovery_password`='".$tempSafe."' AND `status`='Pending' LIMIT 1";
$pendingRes = mysqli_query($conn, $pendingSql);
if (!$pendingRes || mysqli_num_rows($pendingRes) === 0) {
    completeResetRedirect('The temporary ID is invalid or already used. Request another reset.', 'passwordrequest.php');
}

$markDoneSql = "UPDATE `password_recovery` SET `status`='Done' WHERE `user_id`='".$idSafe."' AND `recovery_password`='".$tempSafe."'";
mysqli_query($conn, $markDoneSql);

$updateUserSql = "UPDATE `user` SET `password`='".$newpassSafe."' WHERE `user_id`='".$idSafe."' AND `designation`='".$categorySafe."' AND `username`='".$usernameSafe."'";
if (!mysqli_query($conn, $updateUserSql) || mysqli_affected_rows($conn) < 1) {
    completeResetRedirect('Password update failed. Please verify your details and try again.', 'passwordrequest.php');
}

$googlePreferenceNote = '';
if ($enableGoogle) {
    if (umuIsAllowedGoogleEmail($username)) {
        $enableSql = "UPDATE `user`
                      SET `google_enabled` = 1,
                          `auth_email` = CASE
                              WHEN `auth_email` IS NULL OR `auth_email` = '' THEN '".$usernameSafe."'
                              ELSE `auth_email`
                          END
                      WHERE `user_id`='".$idSafe."'";
        if (!mysqli_query($conn, $enableSql)) {
            $googlePreferenceNote = ' Password was updated, but Google login could not be enabled.';
        }
    } else {
        $googlePreferenceNote = ' Password was updated, but Google login requires a @umu.ac.ug or @stud.umu.ac.ug username.';
    }
}

$sendemailto = '';
$name = '';

if ($category === 'student') {
    $q = mysqli_query($conn, "SELECT `fname`,`lname`,`email` FROM `student` WHERE `student_id`='".$idSafe."' LIMIT 1");
    if ($q && ($row = mysqli_fetch_assoc($q))) {
        $name = trim(((string)$row['fname']).' '.((string)$row['lname']));
        $sendemailto = trim((string)$row['email']);
    }
} elseif ($category === 'fieldsupervisor') {
    $q = mysqli_query($conn, "SELECT `fname`,`lname`,`email` FROM `fieldsupervisor` WHERE `f_supervisor_id`='".$idSafe."' LIMIT 1");
    if ($q && ($row = mysqli_fetch_assoc($q))) {
        $name = trim(((string)$row['fname']).' '.((string)$row['lname']));
        $sendemailto = trim((string)$row['email']);
    }
} elseif ($category === 'universitysupervisor') {
    $q = mysqli_query($conn, "SELECT `fname`,`lname`,`email` FROM `universitysupervisor` WHERE `univ_supervisor_id`='".$idSafe."' LIMIT 1");
    if ($q && ($row = mysqli_fetch_assoc($q))) {
        $name = trim(((string)$row['fname']).' '.((string)$row['lname']));
        $sendemailto = trim((string)$row['email']);
    }
}

if ($sendemailto === '' && filter_var($username, FILTER_VALIDATE_EMAIL)) {
    $sendemailto = $username;
}
if ($name === '') {
    $name = $id;
}

if (file_exists(__DIR__.'/vendor/autoload.php')) {
    require_once(__DIR__.'/vendor/autoload.php');
}
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    require_once(__DIR__.'/PHPMailer/src/Exception.php');
    require_once(__DIR__.'/PHPMailer/src/PHPMailer.php');
    require_once(__DIR__.'/PHPMailer/src/SMTP.php');
}

if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer') || $sendemailto === '') {
    completeResetRedirect('Password updated successfully. Confirmation email could not be sent.');
}

$subject = 'Uganda Martyrs University - Online Internship Assessment Tool (Password Reset Successful)';
$loginUrl = umuAppBaseUrl().'/index.php';
$messageIntro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($name, ENT_QUOTES, 'UTF-8').'</strong>,</p>'
    .'<p style="margin:0;">Your password has been reset successfully. Use the updated credentials below to sign in.</p>';
$message = umuBuildEmailTemplate(
    'Password Reset Successful',
    $messageIntro,
    array(
        'Portal' => $loginUrl,
        'Username' => $username,
        'New Password' => $newpass
    ),
    'Sign In Now',
    $loginUrl,
    '<p style="margin:0;">Coordinator<br>Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>'
);

$mail = new \PHPMailer\PHPMailer\PHPMailer();
configureSmtpMailer($mail);
$mail->AddAddress($sendemailto, $name);
$mail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
$mail->IsHTML(true);
$mail->Subject = $subject;
$mail->Body = $message;
$mail->AltBody = 'Password reset successful. Sign in: '.$loginUrl.' Username: '.$username.' Password: '.$newpass;

if (!$mail->Send()) {
    completeResetRedirect('Password updated successfully. Confirmation email could not be sent now.'.$googlePreferenceNote);
}

completeResetRedirect('Password updated successfully and confirmation email sent.'.$googlePreferenceNote);
