<?php
// Start session before any output
session_start();

// Database connection
include('dbconfig.php');
require_once(__DIR__ . '/constants/user-management-auth.php');
require_once(__DIR__ . '/constants/google-auth.php');

// Get form values
$username = $_POST['user_username'];
$password = $_POST['user_password'];

// Escape to prevent SQL injection with plain mysqli
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);

$schemaError = '';
umuEnsureUserManagementSchema($conn, $schemaError);

$googleSchemaError = '';
umuEnsureGoogleAuthColumns($conn, $googleSchemaError);

// Query the user table
$sql    = "SELECT user_id, username, password, designation, IFNULL(account_status,'active') AS account_status FROM user WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    // Query failed — likely a DB connection or table issue
    die('Database error: ' . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);
    $accountStatus = isset($row['account_status']) ? trim((string)$row['account_status']) : 'active';

    if ($accountStatus !== 'active') {
        umuWriteLoginAudit($conn, $row['user_id'], $row['username'], $row['designation'], 'password', 'blocked', 'Account status is '.$accountStatus);
        header('Location: index.php?error=1');
        exit;
    }

    // Save user info in session
    $_SESSION['id']          = $row['user_id'];
    $_SESSION['username']    = $row['username'];
    $_SESSION['designation'] = $row['designation'];

    $id          = $row['user_id'];
    $designation = $row['designation'];

    umuWriteLoginAudit($conn, $id, $row['username'], $designation, 'password', 'success', 'Password login successful');

    // Send each role to its own dashboard
    if ($designation == 'student') {
        header('Location: student-modern.php?id=' . $id);

    } else if ($designation == 'fieldsupervisor') {
        header('Location: fieldsupervisor-modern.php?id=' . $id);

    } else if ($designation == 'universitysupervisor') {
        header('Location: universitysupervisor-modern.php?id=' . $id);

    } else if ($designation == 'admin') {
        header('Location: adminhome-modern.php?id=' . $id);

    } else if ($designation == 'cord') {
        header('Location: adminhome-modern.php?id=' . $id);

    } else {
        // Unknown role
        header('Location: index.php?error=1');
    }

} else {
    // No matching user found
    umuWriteLoginAudit($conn, '', $_POST['user_username'], '', 'password', 'failed', 'Invalid username or password');
    header('Location: index.php?error=1');
}

exit;
