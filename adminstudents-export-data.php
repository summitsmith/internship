<?php
require_once(__DIR__ . '/constants/session-init.php');
include('dbconfig.php');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if (!isset($_SESSION['id']) || trim((string)$_SESSION['id']) === '') {
    echo json_encode(array('ok' => false, 'error' => 'Unauthorized'));
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_errno) {
    echo json_encode(array('ok' => false, 'error' => 'Database connection failed'));
    exit;
}

$sql = "SELECT s.student_id, s.fname, s.lname, p.organisationname, p.placement_end_date,
               COALESCE(NULLIF(s.placement_letter_path, ''), p.attachment_letter_path) AS attachment_letter_path,
               COALESCE(NULLIF(s.placement_letter_name, ''), p.attachment_letter_name) AS attachment_letter_name,
               s.internship_report_path, s.internship_report_name, s.internship_report_submitted_at
        FROM student s
        LEFT JOIN internplacement p ON p.placement_id = s.placement_id
        ORDER BY s.student_id ASC";

$res = mysqli_query($conn, $sql);
if (!$res) {
    echo json_encode(array('ok' => false, 'error' => 'Could not load students'));
    exit;
}

$rows = array();
while ($row = mysqli_fetch_assoc($res)) {
    $studentName = trim(((string)$row['fname']) . ' ' . ((string)$row['lname']));
    $regNo = (string)$row['student_id'];
    $org = trim((string)$row['organisationname']);
    $endDate = trim((string)$row['placement_end_date']);

    $letterPath = trim((string)$row['attachment_letter_path']);
    $letterName = trim((string)$row['attachment_letter_name']);
    $letterDisplay = $letterPath !== '' ? ($letterName !== '' ? $letterName : basename($letterPath)) : '-';

    $reportPath = trim((string)$row['internship_report_path']);
    $reportName = trim((string)$row['internship_report_name']);
    $reportDisplay = $reportPath !== '' ? ($reportName !== '' ? $reportName : basename($reportPath)) : '-';

    $submittedAt = trim((string)$row['internship_report_submitted_at']);

    $rows[] = array(
        'student' => $studentName,
        'reg_no' => $regNo,
        'organisation' => ($org !== '' ? $org : '-'),
        'placement_end_date' => ($endDate !== '' ? $endDate : '-'),
        'placement_letter' => $letterDisplay,
        'internship_report' => $reportDisplay,
        'submitted_at' => ($submittedAt !== '' ? $submittedAt : '-')
    );
}

echo json_encode(array('ok' => true, 'rows' => $rows));
