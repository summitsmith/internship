<?php
require_once(__DIR__ . '/constants/session-init.php');
require_once(__DIR__ . '/constants/google-auth.php');
require_once(__DIR__ . '/constants/user-management-auth.php');
include('dbconfig.php');

function loginErrorRedirect($msg) {
    header('Location: index.php?google_error=' . urlencode($msg));
    exit;
}

function redirectByRole($id, $designation) {
    if ($designation === 'student') {
        header('Location: student-modern.php?id=' . urlencode($id));
        exit;
    }
    if ($designation === 'fieldsupervisor') {
        header('Location: fieldsupervisor-modern.php?id=' . urlencode($id));
        exit;
    }
    if ($designation === 'universitysupervisor') {
        header('Location: universitysupervisor-modern.php?id=' . urlencode($id));
        exit;
    }
    if ($designation === 'admin' || $designation === 'cord') {
        header('Location: adminhome-modern.php?id=' . urlencode($id));
        exit;
    }

    loginErrorRedirect('Account role is not supported for Google login.');
}

$credential = isset($_POST['credential']) ? trim((string)$_POST['credential']) : '';
if ($credential === '') {
    loginErrorRedirect('Missing Google credential.');
}

$schemaError = '';
if (!umuEnsureGoogleAuthColumns($conn, $schemaError)) {
    loginErrorRedirect($schemaError !== '' ? $schemaError : 'Could not prepare Google login schema.');
}

$schemaError2 = '';
umuEnsureUserManagementSchema($conn, $schemaError2);

$verifyError = '';
$googleInfo = umuVerifyGoogleIdToken($credential, $verifyError);
if ($googleInfo === false) {
    loginErrorRedirect($verifyError !== '' ? $verifyError : 'Google sign-in failed.');
}

$emailSafe = mysqli_real_escape_string($conn, $googleInfo['email']);
$subSafe = mysqli_real_escape_string($conn, $googleInfo['sub']);

$sql = "SELECT user_id, username, designation, google_enabled, google_sub, auth_email, IFNULL(account_status,'active') AS account_status
        FROM user
        WHERE (LOWER(auth_email) = LOWER('$emailSafe') OR LOWER(username) = LOWER('$emailSafe'))
        LIMIT 1";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) !== 1) {
    umuWriteLoginAudit($conn, '', $googleInfo['email'], '', 'google', 'failed', 'No mapped account for Google email');
    loginErrorRedirect('No account is mapped to this Google email. Use normal login first.');
}

$row = mysqli_fetch_assoc($result);
$googleEnabled = isset($row['google_enabled']) ? (int)$row['google_enabled'] : 0;
if ($googleEnabled !== 1) {
    umuWriteLoginAudit($conn, $row['user_id'], $row['username'], $row['designation'], 'google', 'blocked', 'Google login not enabled');
    loginErrorRedirect('Google login is not enabled on this account. Use normal login or enable it during reset.');
}

$accountStatus = isset($row['account_status']) ? trim((string)$row['account_status']) : 'active';
if ($accountStatus !== 'active') {
    umuWriteLoginAudit($conn, $row['user_id'], $row['username'], $row['designation'], 'google', 'blocked', 'Account status is '.$accountStatus);
    loginErrorRedirect('This account is not active. Contact the administrator.');
}

$storedSub = isset($row['google_sub']) ? trim((string)$row['google_sub']) : '';
if ($storedSub !== '' && $storedSub !== $googleInfo['sub']) {
    umuWriteLoginAudit($conn, $row['user_id'], $row['username'], $row['designation'], 'google', 'failed', 'Google subject mismatch');
    loginErrorRedirect('Google account mismatch. Please use the original linked Google account.');
}

$userId = (string)$row['user_id'];
$designation = (string)$row['designation'];

$bindSql = "UPDATE user
            SET google_sub = CASE WHEN google_sub IS NULL OR google_sub = '' THEN '$subSafe' ELSE google_sub END,
                auth_email = CASE WHEN auth_email IS NULL OR auth_email = '' THEN '$emailSafe' ELSE auth_email END
            WHERE user_id = '" . mysqli_real_escape_string($conn, $userId) . "'";
mysqli_query($conn, $bindSql);

$_SESSION['id'] = $userId;
$_SESSION['username'] = $googleInfo['email'];
$_SESSION['designation'] = $designation;

umuWriteLoginAudit($conn, $userId, (string)$row['username'], $designation, 'google', 'success', 'Google login successful');

redirectByRole($userId, $designation);
