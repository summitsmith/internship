<?php
// Backward-compatible reset entrypoint for links that were generated under /imports.
$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
$target = '../reset.php';
if ($id !== '') {
    $target .= '?id=' . urlencode($id);
}
header('Location: ' . $target);
exit;
