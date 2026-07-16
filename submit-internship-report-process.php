<?php
include 'dbconfig.php';
require_once('constants/system-popup-response.php');

function redirectReportPage($id, $message, $type) {
    umuRenderSystemPopupResponse($message, 'submit-internship-report.php?id='.rawurlencode((string)$id), 'Submit Internship Report', 'Back', $type);
    exit;
}

function ensureStudentReportColumns($conn) {
    $columns = array(
        'internship_report_path' => "ALTER TABLE `student` ADD `internship_report_path` VARCHAR(255) NULL AFTER `placement_id`",
        'internship_report_name' => "ALTER TABLE `student` ADD `internship_report_name` VARCHAR(255) NULL AFTER `internship_report_path`",
        'internship_report_submitted_at' => "ALTER TABLE `student` ADD `internship_report_submitted_at` DATETIME NULL AFTER `internship_report_name`"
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

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : '';
if ($id === '') {
    redirectReportPage('', 'Invalid request: missing student id.', 'warning');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectReportPage($id, 'Invalid request. Submit the report from the report page.', 'warning');
}

if (!ensureStudentReportColumns($conn)) {
    redirectReportPage($id, 'Could not prepare report submission fields. '.mysqli_error($conn), 'danger');
}

$safeStudentId = mysqli_real_escape_string($conn, $id);
$placementEndDate = '';

$placementSql = "SELECT p.placement_end_date
                 FROM student s
                 LEFT JOIN internplacement p ON p.placement_id = s.placement_id
                 WHERE s.student_id = '".$safeStudentId."'
                 LIMIT 1";
$placementRes = mysqli_query($conn, $placementSql);
if ($placementRes && ($placementRow = mysqli_fetch_assoc($placementRes))) {
    $placementEndDate = isset($placementRow['placement_end_date']) ? trim((string)$placementRow['placement_end_date']) : '';
}

if ($placementEndDate === '') {
    redirectReportPage($id, 'Placement end date is not set. Please update placement details first.', 'warning');
}

$today = new DateTime('today');
$endDateObj = DateTime::createFromFormat('Y-m-d', $placementEndDate);
if (!($endDateObj instanceof DateTime)) {
    redirectReportPage($id, 'Placement end date is invalid. Contact admin.', 'danger');
}

$deadline = clone $endDateObj;
$deadline->modify('+7 day');
if ($today < $endDateObj) {
    redirectReportPage($id, 'Report submission is available only after placement end date: '.$placementEndDate, 'warning');
}
if ($today > $deadline) {
    redirectReportPage($id, 'Report submission window closed on '.$deadline->format('Y-m-d').'.', 'warning');
}

if (!isset($_FILES['internship_report_pdf']) || !is_array($_FILES['internship_report_pdf'])) {
    redirectReportPage($id, 'Please choose a PDF report to upload.', 'warning');
}

$upload = $_FILES['internship_report_pdf'];
$uploadError = isset($upload['error']) ? (int)$upload['error'] : UPLOAD_ERR_NO_FILE;
if ($uploadError !== UPLOAD_ERR_OK) {
    redirectReportPage($id, 'Report upload failed. Please try again.', 'warning');
}

$originalName = isset($upload['name']) ? trim((string)$upload['name']) : '';
$tmpPath = isset($upload['tmp_name']) ? (string)$upload['tmp_name'] : '';
$fileSize = isset($upload['size']) ? (int)$upload['size'] : 0;
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if ($originalName === '' || $extension !== 'pdf') {
    redirectReportPage($id, 'Only PDF report format is allowed.', 'warning');
}
if ($fileSize <= 0 || $fileSize > (10 * 1024 * 1024)) {
    redirectReportPage($id, 'Report file must be between 1 byte and 10MB.', 'warning');
}

$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'Uploads';
if (!is_dir($uploadDirectory)) {
    redirectReportPage($id, 'Upload folder is missing. Please create the existing Uploads folder in the Intern directory.', 'danger');
}
if (!is_writable($uploadDirectory)) {
    redirectReportPage($id, 'Uploads folder is not writable for internship reports.', 'danger');
}

$reportToken = '';
try {
    $reportToken = bin2hex(random_bytes(4));
} catch (Exception $e) {
    $reportToken = substr(md5(uniqid('', true)), 0, 8);
}

$storedName = 'internship_report_' . preg_replace('/[^a-zA-Z0-9]/', '', $id) . '_' . date('YmdHis') . '_' . $reportToken . '.pdf';
$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedName;

if (!is_uploaded_file($tmpPath) || !move_uploaded_file($tmpPath, $destination)) {
    redirectReportPage($id, 'Report upload failed while saving the file.', 'danger');
}

$reportRelativePath = 'Uploads/' . $storedName;
$reportName = basename($originalName);

$pathSafe = mysqli_real_escape_string($conn, $reportRelativePath);
$nameSafe = mysqli_real_escape_string($conn, $reportName);
$updateSql = "UPDATE `student`
              SET `internship_report_path` = '".$pathSafe."',
                  `internship_report_name` = '".$nameSafe."',
                  `internship_report_submitted_at` = NOW()
              WHERE `student_id` = '".$safeStudentId."'";

if (!mysqli_query($conn, $updateSql)) {
    redirectReportPage($id, 'Could not save report submission: '.mysqli_error($conn), 'danger');
}

redirectReportPage($id, 'Internship report submitted successfully.', 'success');
