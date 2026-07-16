<?php
/**
 * Global Session Handler
 * This file should be included at the VERY TOP of every PHP page
 * BEFORE any HTML output or other includes
 */

// Set secure session configuration BEFORE starting session
// These must be set before session_start() is called
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Optional: Set session timeout (disabled by default to prevent unexpected logouts)
// Uncomment the lines below to enable session timeout
/*
if (isset($_SESSION['lastActivity'])) {
    $timeout_duration = 1800; // 30 minutes
    if (time() - $_SESSION['lastActivity'] > $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: index.php?timeout=1");
        exit;
    }
}
$_SESSION['lastActivity'] = time();
*/
