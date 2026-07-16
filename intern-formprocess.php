<?php
include "constants/head.php";
include 'dbconfig.php';
require_once('constants/email-template.php');
require_once('constants/mail-config.php');
require_once('constants/account-setup-email.php');

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$_SESSION["id"] = $id;

function redirectWithAlert($id, $message) {
    echo "<script type=\"text/javascript\">";
    echo "alert(".json_encode($message).");";
    echo "document.location = \"students-dashboard.php?id=".rawurlencode($id)."\";";
    echo "</script>";
    exit;
        require_once('constants/system-popup-response.php');
        umuRenderSystemPopupResponse($message, 'intern-form.php?id='.rawurlencode((string)$id), 'Placement Details', 'Back to Form', 'info');
}

function normalizeCoordinate($value, $min, $max) {
    $value = trim((string)$value);
    if ($value === '' || !is_numeric($value)) {
        return null;
    }
    $number = (float)$value;
    if ($number < $min || $number > $max) {
        return null;
    }
    return $number;
}

function ensurePlacementGeoTable($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS `placement_geolocation` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `placement_id` VARCHAR(30) NOT NULL,
                `latitude` DECIMAL(10,7) NOT NULL,
                `longitude` DECIMAL(10,7) NOT NULL,
                `picked_address` VARCHAR(500) DEFAULT NULL,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_placement_geolocation_placement` (`placement_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    return mysqli_query($conn, $sql);
}

function ensureFieldSupervisorSchema($conn) {
    $ok = true;
    $ok = $ok && mysqli_query($conn, "ALTER TABLE `fieldsupervisor` MODIFY `organisation` VARCHAR(120) NOT NULL");
    $ok = $ok && mysqli_query($conn, "ALTER TABLE `fieldsupervisor` MODIFY `tel` VARCHAR(50) NOT NULL");
    $ok = $ok && mysqli_query($conn, "ALTER TABLE `fieldsupervisor` MODIFY `email` VARCHAR(230) NOT NULL");
    return $ok;
}

function ensureInternPlacementColumns($conn) {
    $columns = array(
        'placement_end_date' => "ALTER TABLE `internplacement` ADD `placement_end_date` DATE NULL AFTER `location`",
        'attachment_letter_path' => "ALTER TABLE `internplacement` ADD `attachment_letter_path` VARCHAR(255) NULL AFTER `placement_end_date`",
        'attachment_letter_name' => "ALTER TABLE `internplacement` ADD `attachment_letter_name` VARCHAR(255) NULL AFTER `attachment_letter_path`"
    );

    foreach ($columns as $columnName => $alterSql) {
        $checkSql = "SHOW COLUMNS FROM `internplacement` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
        $checkResult = mysqli_query($conn, $checkSql);
        if (!$checkResult) {
            return false;
        }
        if (mysqli_num_rows($checkResult) === 0) {
            if (!mysqli_query($conn, $alterSql)) {
                return false;
            }
        }
    }

    return true;
}

function ensureStudentPlacementLetterColumns($conn) {
    $columns = array(
        'placement_letter_path' => "ALTER TABLE `student` ADD `placement_letter_path` VARCHAR(255) NULL AFTER `placement_id`",
        'placement_letter_name' => "ALTER TABLE `student` ADD `placement_letter_name` VARCHAR(255) NULL AFTER `placement_letter_path`"
    );

    foreach ($columns as $columnName => $alterSql) {
        $checkSql = "SHOW COLUMNS FROM `student` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
        $checkResult = mysqli_query($conn, $checkSql);
        if (!$checkResult) {
            return false;
        }
        if (mysqli_num_rows($checkResult) === 0) {
            if (!mysqli_query($conn, $alterSql)) {
                return false;
            }
        }
    }

    return true;
}

if ($id === '' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithAlert($id, "Invalid request. Please fill the placement details form again.");
}

if (!ensureFieldSupervisorSchema($conn)) {
    redirectWithAlert($id, "Could not prepare field supervisor table for updates: ".mysqli_error($conn));
}

if (!ensureInternPlacementColumns($conn)) {
    redirectWithAlert($id, "Could not prepare placement details table for attachment/end date updates: ".mysqli_error($conn));
}

if (!ensureStudentPlacementLetterColumns($conn)) {
    redirectWithAlert($id, "Could not prepare student table for unique placement letters: ".mysqli_error($conn));
}

$organisationname = isset($_POST['organisationname']) ? trim($_POST['organisationname']) : '';
$tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$location = isset($_POST['location']) ? trim($_POST['location']) : '';

$fieldFName = isset($_POST['fieldFName']) ? trim($_POST['fieldFName']) : '';
$fieldLName = isset($_POST['fieldLName']) ? trim($_POST['fieldLName']) : '';
$fielTel = isset($_POST['fieldTel']) ? trim($_POST['fieldTel']) : '';
$FieldEmail = isset($_POST['fieldEmail']) ? trim($_POST['fieldEmail']) : '';
$mapLatitude = normalizeCoordinate(isset($_POST['map_latitude']) ? $_POST['map_latitude'] : '', -90, 90);
$mapLongitude = normalizeCoordinate(isset($_POST['map_longitude']) ? $_POST['map_longitude'] : '', -180, 180);
$mapLocationLabel = isset($_POST['map_location_label']) ? trim($_POST['map_location_label']) : '';
$placementEndDate = isset($_POST['placement_end_date']) ? trim((string)$_POST['placement_end_date']) : '';

$placementEndDateObj = DateTime::createFromFormat('Y-m-d', $placementEndDate);
if ($placementEndDate === '' || !($placementEndDateObj instanceof DateTime) || $placementEndDateObj->format('Y-m-d') !== $placementEndDate) {
    redirectWithAlert($id, "Please provide a valid placement end date.");
}

if (!isset($_FILES['placement_attachment_letter']) || !is_array($_FILES['placement_attachment_letter'])) {
    redirectWithAlert($id, "Please upload the placement attachment letter.");
}

$letterUpload = $_FILES['placement_attachment_letter'];
$letterError = isset($letterUpload['error']) ? (int)$letterUpload['error'] : UPLOAD_ERR_NO_FILE;
if ($letterError !== UPLOAD_ERR_OK) {
    redirectWithAlert($id, "Attachment letter upload failed. Please try again.");
}

$letterOriginalName = isset($letterUpload['name']) ? trim((string)$letterUpload['name']) : '';
$letterTmpPath = isset($letterUpload['tmp_name']) ? (string)$letterUpload['tmp_name'] : '';
$letterSize = isset($letterUpload['size']) ? (int)$letterUpload['size'] : 0;
$letterExtension = strtolower(pathinfo($letterOriginalName, PATHINFO_EXTENSION));
$allowedLetterExtensions = array('pdf', 'jpg', 'jpeg', 'png');
if ($letterOriginalName === '' || !in_array($letterExtension, $allowedLetterExtensions, true)) {
    redirectWithAlert($id, "Invalid attachment letter type. Allowed: .pdf, .jpg, .jpeg, .png");
}

if ($letterSize <= 0 || $letterSize > (10 * 1024 * 1024)) {
    redirectWithAlert($id, "Attachment letter must be between 1 byte and 10MB.");
}

$letterUploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'Uploads';
if (!is_dir($letterUploadDirectory)) {
    redirectWithAlert($id, "Upload folder is missing. Please create the existing Uploads folder in the Intern directory.");
}
if (!is_writable($letterUploadDirectory)) {
    redirectWithAlert($id, "Uploads folder is not writable for placement letters.");
}

$letterRandomToken = '';
try {
    $letterRandomToken = bin2hex(random_bytes(4));
} catch (Exception $e) {
    $letterRandomToken = substr(md5(uniqid('', true)), 0, 8);
}
$letterStoredName = 'placement_letter_' . preg_replace('/[^a-zA-Z0-9]/', '', $id) . '_' . date('YmdHis') . '_' . $letterRandomToken . '.' . $letterExtension;
$letterDestination = $letterUploadDirectory . DIRECTORY_SEPARATOR . $letterStoredName;
if (!is_uploaded_file($letterTmpPath) || !move_uploaded_file($letterTmpPath, $letterDestination)) {
    redirectWithAlert($id, "Attachment letter upload failed while saving the file.");
}

$attachmentLetterRelativePath = 'Uploads/' . $letterStoredName;
$attachmentLetterOriginalName = basename($letterOriginalName);

if (
    $organisationname === '' || $tel === '' || $email === '' || $location === '' ||
    $fieldFName === '' || $fieldLName === '' || $fielTel === '' || $FieldEmail === ''
) {
    redirectWithAlert($id, "Please provide all placement and field supervisor details.");
}

if ($mapLatitude === null || $mapLongitude === null) {
    redirectWithAlert($id, "Please pick a valid placement point on the map.");
}

$studentName = "";
$studentFirstName = "";
$studentEmail = "";
$studentQuery = "SELECT `fname`, `lname`, `email` FROM `student` WHERE `student_id` = '".mysqli_real_escape_string($conn, $id)."' LIMIT 1";
$resultQuery = mysqli_query($conn, $studentQuery);
if ($resultQuery && ($row = mysqli_fetch_assoc($resultQuery))) {
    $studentName = trim($row['fname']." ".$row['lname']);
    $studentFirstName = trim($row['fname']);
    $studentEmail = isset($row['email']) ? trim((string)$row['email']) : '';
}

$placementid = "P0001";
$sqlid = "SELECT `placement_id` AS max_id FROM `internplacement` ORDER BY `placement_id` DESC LIMIT 1";
$resultmax = mysqli_query($conn, $sqlid);
if ($resultmax && ($row = mysqli_fetch_assoc($resultmax)) && !empty($row['max_id'])) {
    $next = (int) substr($row['max_id'], 1) + 1;
    $placementid = "P".str_pad((string)$next, 4, "0", STR_PAD_LEFT);
}

$fieldsupervisorid = "F0001";
$sqlid2 = "SELECT MAX(user_id) AS uid FROM `user` WHERE designation='fieldsupervisor'";
$resultmax2 = mysqli_query($conn, $sqlid2);
if ($resultmax2 && ($row = mysqli_fetch_assoc($resultmax2)) && !empty($row['uid'])) {
    $next = (int) substr($row['uid'], 1) + 1;
    $fieldsupervisorid = "F".str_pad((string)$next, 4, "0", STR_PAD_LEFT);
}

$fusername = $FieldEmail; // Keep login username identical to user.username in DB.
$fpass = "changeme".date('is');

$organisationnameSafe = mysqli_real_escape_string($conn, $organisationname);
$telSafe = mysqli_real_escape_string($conn, $tel);
$emailSafe = mysqli_real_escape_string($conn, $email);
$locationSafe = mysqli_real_escape_string($conn, $location);
$fieldFNameSafe = mysqli_real_escape_string($conn, $fieldFName);
$fieldLNameSafe = mysqli_real_escape_string($conn, $fieldLName);
$fielTelSafe = mysqli_real_escape_string($conn, $fielTel);
$fieldEmailSafe = mysqli_real_escape_string($conn, $FieldEmail);
$placementEndDateSafe = mysqli_real_escape_string($conn, $placementEndDate);
$attachmentLetterPathSafe = mysqli_real_escape_string($conn, $attachmentLetterRelativePath);
$attachmentLetterNameSafe = mysqli_real_escape_string($conn, $attachmentLetterOriginalName);
$placementidSafe = mysqli_real_escape_string($conn, $placementid);
$idSafe = mysqli_real_escape_string($conn, $id);
$fpassSafe = mysqli_real_escape_string($conn, $fpass);

$existingUserSql = "SELECT `user_id` FROM `user` WHERE `username` = '$fieldEmailSafe' AND `designation`='fieldsupervisor' LIMIT 1";
$existingUserRes = mysqli_query($conn, $existingUserSql);
$isExistingFieldUser = false;
if ($existingUserRes && ($existingUserRow = mysqli_fetch_assoc($existingUserRes))) {
    $fieldsupervisorid = trim((string)$existingUserRow['user_id']);
    $isExistingFieldUser = ($fieldsupervisorid !== '');
}
$fieldsupervisoridSafe = mysqli_real_escape_string($conn, $fieldsupervisorid);

$sqlPlacement = "INSERT INTO `internplacement`(`placement_id`,`organisationname`,`tel`,`email`,`location`,`placement_end_date`) VALUES ('$placementidSafe','$organisationnameSafe','$telSafe','$emailSafe','$locationSafe','$placementEndDateSafe')";

if ($isExistingFieldUser) {
    $sqlUser = "UPDATE `user` SET `password`='$fpassSafe' WHERE `user_id`='$fieldsupervisoridSafe' AND `designation`='fieldsupervisor'";
} else {
    $sqlUser = "INSERT INTO `user`(`user_id`,`username`,`password`,`designation`) VALUES ('$fieldsupervisoridSafe','$fieldEmailSafe','$fpassSafe','fieldsupervisor')";
}

$supervisorExistsSql = "SELECT `f_supervisor_id` FROM `fieldsupervisor` WHERE `f_supervisor_id` = '$fieldsupervisoridSafe' LIMIT 1";
$supervisorExistsRes = mysqli_query($conn, $supervisorExistsSql);
$isExistingSupervisorRecord = $supervisorExistsRes && mysqli_num_rows($supervisorExistsRes) > 0;

if ($isExistingSupervisorRecord) {
    $sqlSupervisor = "UPDATE `fieldsupervisor` SET
            `fname`='$fieldFNameSafe',
            `lname`='$fieldLNameSafe',
            `organisation`='$organisationnameSafe',
            `tel`='$fielTelSafe',
            `email`='$fieldEmailSafe',
            `status`='pending',
            `placement_id`='$placementidSafe'
        WHERE `f_supervisor_id`='$fieldsupervisoridSafe'";
} else {
    $sqlSupervisor = "INSERT INTO `fieldsupervisor`(`f_supervisor_id`,`fname`,`lname`,`organisation`,`tel`,`email`,`status`,`placement_id`) VALUES ('$fieldsupervisoridSafe','$fieldFNameSafe','$fieldLNameSafe','$organisationnameSafe','$fielTelSafe','$fieldEmailSafe','pending','$placementidSafe')";
}

$sqlStudent = "UPDATE `student` SET `placement_id`='$placementidSafe',`f_supervisor_id`='$fieldsupervisoridSafe',`placement_letter_path`='$attachmentLetterPathSafe',`placement_letter_name`='$attachmentLetterNameSafe' WHERE `student_id`='$idSafe'";

$saved = mysqli_query($conn, $sqlUser) && mysqli_query($conn, $sqlPlacement) && mysqli_query($conn, $sqlSupervisor) && mysqli_query($conn, $sqlStudent);

if (!$saved) {
    if (is_file($letterDestination)) {
        @unlink($letterDestination);
    }
    $dbErr = mysqli_error($conn);
    if (stripos($dbErr, 'Duplicate') !== false || stripos($dbErr, 'duplicate') !== false) {
        redirectWithAlert($id, "These details appear to already exist. Use Manage My Account to edit placement details.");
    }
    redirectWithAlert($id, "Details were not fully saved. Please try again. ".$dbErr);
}

if (!ensurePlacementGeoTable($conn)) {
    redirectWithAlert($id, "Placement details were saved, but map coordinates table could not be prepared. ".mysqli_error($conn));
}

$mapLabelSafe = mysqli_real_escape_string($conn, $mapLocationLabel !== '' ? $mapLocationLabel : $location);
$geoUpsertSql = "INSERT INTO `placement_geolocation` (`placement_id`, `latitude`, `longitude`, `picked_address`)
                 VALUES ('".$placementidSafe."', '".number_format((float)$mapLatitude, 7, '.', '')."', '".number_format((float)$mapLongitude, 7, '.', '')."', '".$mapLabelSafe."')
                 ON DUPLICATE KEY UPDATE
                    `latitude`=VALUES(`latitude`),
                    `longitude`=VALUES(`longitude`),
                    `picked_address`=VALUES(`picked_address`)";

if (!mysqli_query($conn, $geoUpsertSql)) {
    redirectWithAlert($id, "Placement details were saved, but map coordinates could not be stored. ".mysqli_error($conn));
}

$mailWasSent = false;

@set_time_limit(20);
if (file_exists(__DIR__.'/vendor/autoload.php')) {
    require_once(__DIR__.'/vendor/autoload.php');
}
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    require_once(__DIR__.'/PHPMailer/src/Exception.php');
    require_once(__DIR__.'/PHPMailer/src/PHPMailer.php');
    require_once(__DIR__.'/PHPMailer/src/SMTP.php');
}
if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
    redirectWithAlert($id, "Placement details saved successfully. Email library is not available right now.");
}

$loginUrl = umuAppBaseUrl().'/index.php';

$setupMailError = '';
$mailWasSent = umuSendAccountSetupEmail($conn, $fieldsupervisorid, $FieldEmail, $fieldFName.' '.$fieldLName, 'Field Supervisor', $setupMailError);

$studentMailWasSent = false;
if ($studentEmail !== '') {
    $studentMail = new \PHPMailer\PHPMailer\PHPMailer();
    configureSmtpMailer($studentMail);
    $studentMail->Timeout = 8;
    $studentMail->SMTPKeepAlive = false;
    $studentMail->AddAddress($studentEmail, $studentName !== '' ? $studentName : 'Student');
    $studentMail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    $studentMail->WordWrap = 50;
    $studentMail->IsHTML(true);
    $studentMail->Subject = umuEmailSubject("Placement Details Received");
    $studentMail->Body = umuBuildEmailTemplate(
        'Placement Details Received',
        '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentFirstName !== '' ? $studentFirstName : $studentName, ENT_QUOTES, 'UTF-8').'</strong>,</p><p style="margin:0;">Your placement details were saved successfully and your field supervisor has been notified.</p>',
        array(
            'Field Supervisor' => $fieldFName.' '.$fieldLName,
            'Supervisor Email' => $FieldEmail,
            'Organisation' => $organisationname,
            'Portal' => $loginUrl
        ),
        'Open Internship Portal',
        $loginUrl,
        '<p style="margin:0;">Coordinator<br>Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>'
    );
    $studentMail->AltBody = "Placement details saved. Field supervisor notified: ".$FieldEmail;
    if ($studentMail->Send()) {
        $studentMailWasSent = true;
    }
}

if ($mailWasSent && ($studentEmail === '' || $studentMailWasSent)) {
    redirectWithAlert($id, "Placement details saved successfully and password setup email was sent to your field supervisor.");
}

if ($mailWasSent) {
    redirectWithAlert($id, "Placement details saved. Field supervisor email was sent, but student confirmation email could not be delivered now.");
}

redirectWithAlert($id, "Placement details saved successfully. Field supervisor password setup email could not be sent now.");
?>
