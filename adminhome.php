<?php
require_once('constants/session-init.php');

if (!isset($_SESSION['id'])) {
    header('Location:index.php');
    exit;
}

$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$_SESSION['id'] = $id;

if ($id === '') {
    header('Location:index.php');
    exit;
}

header('Location:adminhome-modern.php?id='.urlencode($id));
exit;
