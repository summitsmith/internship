<?php
include "inactivity.php";
include "dbconfig.php";

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : (isset($_SESSION['id']) ? trim((string)$_SESSION['id']) : '');
if ($id === '') {
    header("Location:index.php");
    exit;
}
$_SESSION['id'] = $id;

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

if (!ensureStudentReportColumns($conn)) {
    die('Could not prepare report submission fields in student table.');
}

$safeStudentId = mysqli_real_escape_string($conn, $id);
$placementEndDate = '';
$canSubmit = false;
$windowMessage = '';
$existingReportPath = '';
$existingReportName = '';
$existingReportSubmittedAt = '';

$infoSql = "SELECT s.internship_report_path, s.internship_report_name, s.internship_report_submitted_at, p.placement_end_date
            FROM student s
            LEFT JOIN internplacement p ON p.placement_id = s.placement_id
            WHERE s.student_id = '".$safeStudentId."'
            LIMIT 1";
$infoRes = mysqli_query($conn, $infoSql);
if ($infoRes && ($row = mysqli_fetch_assoc($infoRes))) {
    $placementEndDate = isset($row['placement_end_date']) ? trim((string)$row['placement_end_date']) : '';
    $existingReportPath = isset($row['internship_report_path']) ? trim((string)$row['internship_report_path']) : '';
    $existingReportName = isset($row['internship_report_name']) ? trim((string)$row['internship_report_name']) : '';
    $existingReportSubmittedAt = isset($row['internship_report_submitted_at']) ? trim((string)$row['internship_report_submitted_at']) : '';
}

if ($placementEndDate === '') {
    $windowMessage = 'Your placement end date is not set yet. Complete or update placement details first.';
} else {
    $today = new DateTime('today');
    $endDateObj = DateTime::createFromFormat('Y-m-d', $placementEndDate);
    if (!($endDateObj instanceof DateTime)) {
        $windowMessage = 'Placement end date is invalid. Contact admin.';
    } else {
        $deadline = clone $endDateObj;
        $deadline->modify('+7 day');

        if ($today < $endDateObj) {
            $windowMessage = 'Report submission opens after your placement ends on '.htmlspecialchars($placementEndDate).'.';
        } elseif ($today > $deadline) {
            $windowMessage = 'Report submission window closed on '.$deadline->format('Y-m-d').'.';
        } else {
            $canSubmit = true;
            $windowMessage = 'Submission window is open until '.$deadline->format('Y-m-d').'.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <?php include "constants/head.php"; ?>
    <link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>
</head>
<body>
<div class="page-container">
    <div class="page-sidebar">
        <?php include "constants/sidebar-modern.php"; ?>
    </div>

    <div class="page-content">
        <?php include "constants/header-modern.php"; ?>
        <?php include('constants/studentbreadscrumb.php');?>

        <div class="page-content-wrap">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><strong>Submit Internship Report (PDF)</strong></h3>
                </div>
                <div class="panel-body">
                    <div class="alert <?php echo $canSubmit ? 'alert-info' : 'alert-warning'; ?>">
                        <?php echo $windowMessage; ?>
                    </div>

                    <?php if ($existingReportPath !== '') { ?>
                        <div class="alert alert-success">
                            Latest submission:
                            <a href="<?php echo htmlspecialchars($existingReportPath); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($existingReportName !== '' ? $existingReportName : basename($existingReportPath)); ?></a>
                            <?php if ($existingReportSubmittedAt !== '') { ?>
                                <span>(submitted on <?php echo htmlspecialchars($existingReportSubmittedAt); ?>)</span>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <form method="POST" action="submit-internship-report-process.php?id=<?php echo urlencode($id); ?>" enctype="multipart/form-data" class="form-horizontal">
                        <div class="form-group">
                            <label class="col-md-2 control-label">Report PDF</label>
                            <div class="col-md-7">
                                <input type="file" name="internship_report_pdf" class="form-control" accept=".pdf,application/pdf" <?php echo $canSubmit ? 'required=""' : 'disabled=""'; ?> />
                                <span class="help-block">Only PDF is accepted. Maximum file size: 10MB.</span>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary btn-block" <?php echo $canSubmit ? '' : 'disabled=""'; ?>>Submit Internship Report</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "constants/page-scripts.php"; ?>
</body>
</html>
