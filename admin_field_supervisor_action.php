<?php
include('dbconfig.php');
session_start();
if(!isset($_SESSION['id'])){
   header("Location:index.php");
   exit;
}
$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION['id']);
$redirectUrl = 'adminfieldsupervisors.php?id=' . urlencode($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $f_supervisor_id = mysqli_real_escape_string($conn, $_POST['f_supervisor_id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $tel = mysqli_real_escape_string($conn, $_POST['tel']);
    $organisation = mysqli_real_escape_string($conn, $_POST['organisation']);

    $sql = "UPDATE fieldsupervisor SET fname='$fname', lname='$lname', email='$email', tel='$tel', organisation='$organisation' WHERE f_supervisor_id='$f_supervisor_id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['msg'] = 'Field supervisor updated successfully!';
    } else {
        $_SESSION['msg'] = 'Error updating supervisor: ' . mysqli_error($conn);
    }
    header('Location: ' . $redirectUrl);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $f_supervisor_id = isset($_POST['f_supervisor_id']) ? trim($_POST['f_supervisor_id']) : '';

    if ($f_supervisor_id === '') {
        $_SESSION['msg'] = 'Error deleting supervisor: Missing supervisor ID.';
    } else {
        $f_supervisor_id = mysqli_real_escape_string($conn, $f_supervisor_id);
        $sql = "DELETE FROM fieldsupervisor WHERE f_supervisor_id='$f_supervisor_id'";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['msg'] = 'Field supervisor deleted successfully!';
        } else {
            $_SESSION['msg'] = 'Error deleting supervisor: ' . mysqli_error($conn);
        }
    }

    header('Location: ' . $redirectUrl);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['msg'] = 'Error: Unsupported action.';
}

header('Location: ' . $redirectUrl);
exit;
?>