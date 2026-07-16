<?php
include "inactivity.php";
include "dbconfig.php";
require_once('constants/account-setup-email.php');
require_once('constants/system-popup-response.php');

if (!isset($_SESSION['id'])) {
    header("Location:index.php");
    exit;
}

$adminId = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($adminId === '') {
    header("Location:index.php");
    exit;
}

function backToSupervisors($adminId, $message) {
    umuRenderSystemPopupResponse($message, 'adminsupervisors.php?id='.rawurlencode((string)$adminId), 'University Supervisors', 'Back to Supervisors', 'info');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    backToSupervisors($adminId, "Invalid request.");
}

$action = isset($_POST['action']) ? trim($_POST['action']) : '';

mysqli_begin_transaction($conn);

try {
    if ($action === 'add') {
        $fname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
        $lname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
        $tel = isset($_POST['phonenumber']) ? trim($_POST['phonenumber']) : '';
        $email = isset($_POST['emailaddress']) ? trim($_POST['emailaddress']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        if ($password === '') {
            $password = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
        }

        if ($fname === '' || $lname === '' || $tel === '' || $email === '') {
            throw new Exception("Please fill all required fields.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please provide a valid email address.");
        }

        if (umuIsStudentEmailAddress($email)) {
            throw new Exception("Student emails cannot be used for university supervisors.");
        }

        $duplicateError = '';
        if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
            throw new Exception($duplicateError);
        }

        $sqlId = "SELECT univ_supervisor_id AS max_id FROM universitysupervisor ORDER BY univ_supervisor_id DESC LIMIT 1";
        $resultId = mysqli_query($conn, $sqlId);
        $supervisorId = "UMU0001";
        if ($resultId && ($rowId = mysqli_fetch_assoc($resultId)) && !empty($rowId['max_id'])) {
            $digits = preg_replace('/\D/', '', $rowId['max_id']);
            $next = (int) $digits + 1;
            $supervisorId = "UMU".str_pad((string)$next, 4, "0", STR_PAD_LEFT);
        }

        $supervisorIdSafe = mysqli_real_escape_string($conn, $supervisorId);
        $fnameSafe = mysqli_real_escape_string($conn, $fname);
        $lnameSafe = mysqli_real_escape_string($conn, $lname);
        $telSafe = mysqli_real_escape_string($conn, $tel);
        $emailSafe = mysqli_real_escape_string($conn, $email);
        $passwordSafe = mysqli_real_escape_string($conn, $password);
        $designation = 'universitysupervisor';
        $designationSafe = mysqli_real_escape_string($conn, $designation);

        $sqlUser = "INSERT INTO user (user_id, password, username, designation)
                VALUES ('$supervisorIdSafe', '$passwordSafe', '$emailSafe', '$designationSafe')";
        $sqlSupervisor = "INSERT INTO universitysupervisor (univ_supervisor_id, fname, lname, tel, email)
                          VALUES ('$supervisorIdSafe', '$fnameSafe', '$lnameSafe', '$telSafe', '$emailSafe')";

        if (!mysqli_query($conn, $sqlUser)) {
            throw new Exception(mysqli_error($conn));
        }
        if (!mysqli_query($conn, $sqlSupervisor)) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_commit($conn);

        $supervisorEmailError = '';
        $supervisorEmailSent = umuSendAccountSetupEmail($conn, $supervisorId, $email, $fname.' '.$lname, 'University Supervisor', $supervisorEmailError);
        if (!$supervisorEmailSent) {
            backToSupervisors($adminId, "University supervisor added, but the password setup email could not be sent right now.");
        }

        backToSupervisors($adminId, "University supervisor added and password setup email sent.");
    }

    if ($action === 'update') {
        $supervisorId = isset($_POST['supervisor_id']) ? trim($_POST['supervisor_id']) : '';
        $fname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
        $lname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
        $tel = isset($_POST['phonenumber']) ? trim($_POST['phonenumber']) : '';
        $email = isset($_POST['emailaddress']) ? trim($_POST['emailaddress']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        if ($supervisorId === '' || $fname === '' || $lname === '' || $tel === '' || $email === '') {
            throw new Exception("Missing required update fields.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Please provide a valid email address.");
        }

        if (umuIsStudentEmailAddress($email)) {
            throw new Exception("Student emails cannot be used for university supervisors.");
        }

        $duplicateError = '';
        if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError, $supervisorId)) {
            throw new Exception($duplicateError);
        }

        $supervisorIdSafe = mysqli_real_escape_string($conn, $supervisorId);
        $fnameSafe = mysqli_real_escape_string($conn, $fname);
        $lnameSafe = mysqli_real_escape_string($conn, $lname);
        $telSafe = mysqli_real_escape_string($conn, $tel);
        $emailSafe = mysqli_real_escape_string($conn, $email);

        $sqlSupervisor = "UPDATE universitysupervisor
                          SET fname = '$fnameSafe', lname = '$lnameSafe', tel = '$telSafe', email = '$emailSafe'
                          WHERE univ_supervisor_id = '$supervisorIdSafe'";

        if (!mysqli_query($conn, $sqlSupervisor)) {
            throw new Exception(mysqli_error($conn));
        }

        $sqlUser = "UPDATE user SET username = '$emailSafe' WHERE user_id = '$supervisorIdSafe' AND designation='universitysupervisor'";
        if (!mysqli_query($conn, $sqlUser)) {
            throw new Exception(mysqli_error($conn));
        }

        if ($password !== '') {
            $passwordSafe = mysqli_real_escape_string($conn, $password);
            $sqlPassword = "UPDATE user SET password = '$passwordSafe' WHERE user_id = '$supervisorIdSafe' AND designation='universitysupervisor'";
            if (!mysqli_query($conn, $sqlPassword)) {
                throw new Exception(mysqli_error($conn));
            }
        }

        mysqli_commit($conn);
        backToSupervisors($adminId, "University supervisor details updated successfully.");
    }

    if ($action === 'delete') {
        $supervisorId = isset($_POST['supervisor_id']) ? trim($_POST['supervisor_id']) : '';
        if ($supervisorId === '') {
            throw new Exception("Missing supervisor id.");
        }
        $supervisorIdSafe = mysqli_real_escape_string($conn, $supervisorId);

        $sqlUnassignStudents = "UPDATE student SET univ_supervisor_id = NULL WHERE univ_supervisor_id = '$supervisorIdSafe'";
        if (!mysqli_query($conn, $sqlUnassignStudents)) {
            throw new Exception(mysqli_error($conn));
        }

        $sqlDeleteSupervisor = "DELETE FROM universitysupervisor WHERE univ_supervisor_id = '$supervisorIdSafe'";
        if (!mysqli_query($conn, $sqlDeleteSupervisor)) {
            throw new Exception(mysqli_error($conn));
        }

        $sqlDeleteUser = "DELETE FROM user WHERE user_id = '$supervisorIdSafe' AND designation='universitysupervisor'";
        if (!mysqli_query($conn, $sqlDeleteUser)) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_commit($conn);
        backToSupervisors($adminId, "University supervisor deleted and assigned students unassigned.");
    }

    throw new Exception("Unsupported action.");
} catch (Exception $e) {
    mysqli_rollback($conn);
    backToSupervisors($adminId, "Action failed: ".$e->getMessage());
}
?>
