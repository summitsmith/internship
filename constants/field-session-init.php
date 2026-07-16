<?php
/**
 * Field Supervisor Session Initialiser
 *
 * Must be included at the very top of every field-supervisor page.
 * Ensures:
 *   $id                        – current field supervisor user_id
 *   $_SESSION['id']            – same value, persisted in session
 *   $_SESSION['username']      – email/username (DB lookup if missing)
 *   $_SESSION['designation']   – 'fieldsupervisor'
 */

require_once(__DIR__ . '/session-init.php');
require_once(__DIR__ . '/../dbconfig.php');

// Resolve $id: prefer GET param (link from another page), fall back to session
$id = '';
if (isset($_GET['id']) && trim((string)$_GET['id']) !== '') {
    $id = trim((string)$_GET['id']);
} elseif (isset($_SESSION['id']) && trim((string)$_SESSION['id']) !== '') {
    $id = trim((string)$_SESSION['id']);
}

if ($id === '') {
    header('Location: index.php');
    exit;
}

// Persist in session so pages that don't receive ?id= still work
$_SESSION['id'] = $id;

// Ensure designation is set
if (!isset($_SESSION['designation']) || trim((string)$_SESSION['designation']) === '') {
    $_SESSION['designation'] = 'fieldsupervisor';
}

// Hydrate username from DB if the session variable is missing (e.g. direct URL access)
if (!isset($_SESSION['username']) || trim((string)$_SESSION['username']) === '') {
    $safeId = mysqli_real_escape_string($conn, $id);
    $lookupSql = "SELECT u.username, u.designation
                  FROM user u
                  WHERE u.user_id = '$safeId' AND u.designation = 'fieldsupervisor'
                  LIMIT 1";
    $lookupResult = mysqli_query($conn, $lookupSql);
    if ($lookupResult && mysqli_num_rows($lookupResult) > 0) {
        $lookupRow = mysqli_fetch_assoc($lookupResult);
        $_SESSION['username']    = $lookupRow['username'];
        $_SESSION['designation'] = $lookupRow['designation'];
    } else {
        session_unset();
        header('Location: index.php');
        exit;
    }
}
