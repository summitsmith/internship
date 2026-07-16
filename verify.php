<?php
// ─── 1. Session must start before any output ─────────────────────────────────
require_once('constants/session-init.php');

// ─── 2. Database connection ───────────────────────────────────────────────────
include('dbconfig.php');

if (!$conn || $conn->connect_errno) {
    die('Database connection failed. Please contact the administrator.');
}

// ─── 3. Read login form values ────────────────────────────────────────────────
$username = trim($_POST['user_username'] ?? '');
$password =      $_POST['user_password'] ?? '';

// ─── 4. Look up the user (prepared statement — no SQL injection) ──────────────
$stmt = $conn->prepare("SELECT user_id, password, designation FROM user WHERE username = ?");

if (!$stmt) {
    die('Query preparation failed: ' . $conn->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($user_id, $db_password, $designation);
$found = $stmt->fetch();
$stmt->close();

// ─── 5. Validate ─────────────────────────────────────────────────────────────
if (!$found || $password !== $db_password) {
    header('Location: index.php?error=1');
    exit;
}

// ─── 6. Save login state in session ──────────────────────────────────────────
$_SESSION['id']          = $user_id;
$_SESSION['username']    = $username;
$_SESSION['designation'] = $designation;

// ─── 7. Send each user type to their own dashboard ───────────────────────────
// To add a new role, copy one of the lines below and change the designation and filename.
$dashboards = [
    'student'               => 'student-modern.php',
    'fieldsupervisor'       => 'fieldsupervisor-modern.php',
    'universitysupervisor'  => 'universitysupervisor-modern.php',
    'admin'                 => 'adminhome-modern.php',
    'cord'                  => 'adminhome-modern.php',
];

$page = $dashboards[$designation] ?? null;

if ($page) {
    header('Location: ' . $page . '?id=' . urlencode($user_id));
} else {
    // Unknown role — back to login
    header('Location: index.php?error=1');
}
exit;