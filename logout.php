<?php
// remove all session variables
session_unset();
unset($_SESSION['id']);

// destroy the session
session_destroy();

header("location:index.php");
?>