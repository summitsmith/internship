<?php
/**
 * University Supervisor Session Initializer
 * Include this at the VERY TOP of every university supervisor page (before any HTML).
 * It ensures:
 *  - Session is started
 *  - $id is resolved from GET or SESSION
 *  - $_SESSION['username'] and $_SESSION['designation'] are always populated
 *    (looked up from DB if missing, e.g. after session timeout or direct URL access)
 *  - Redirects to login if no valid supervisor ID can be determined
 */
require_once(__DIR__ . '/session-init.php');
require_once(__DIR__ . '/../dbconfig.php');

// Resolve supervisor ID
$id = '';
if (isset($_GET['id']) && trim((string)$_GET['id']) !== '') {
    $id = trim((string)$_GET['id']);
} elseif (isset($_SESSION['id']) && trim((string)$_SESSION['id']) !== '') {
    $id = trim((string)$_SESSION['id']);
}

if ($id === '') {
    header("Location: ../index.php");
    exit;
}

// Persist ID in session
$_SESSION['id'] = $id;

// Always ensure designation is set for university supervisors
if (!isset($_SESSION['designation']) || trim((string)$_SESSION['designation']) === '') {
    $_SESSION['designation'] = 'universitysupervisor';
}

// If username/email missing from session, look it up from the DB
if (!isset($_SESSION['username']) || trim((string)$_SESSION['username']) === '') {
    $safeId = mysqli_real_escape_string($conn, $id);
    $lookupSql = "SELECT u.username, u.designation
                  FROM user u
                  WHERE u.user_id = '$safeId' AND u.designation = 'universitysupervisor'
                  LIMIT 1";
    $lookupResult = mysqli_query($conn, $lookupSql);
    if ($lookupResult && mysqli_num_rows($lookupResult) > 0) {
        $lookupRow = mysqli_fetch_assoc($lookupResult);
        $_SESSION['username']    = $lookupRow['username'];
        $_SESSION['designation'] = $lookupRow['designation'];
    } else {
        // ID not a valid university supervisor — redirect to login
        session_unset();
        header("Location: ../index.php");
        exit;
    }
}
