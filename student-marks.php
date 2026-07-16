<?php
include "inactivity.php";
include "dbconfig.php";

$id = isset($_GET['id']) ? trim((string)$_GET['id']) : (isset($_SESSION['id']) ? trim((string)$_SESSION['id']) : '');
if ($id === '') {
    header("Location:index.php");
    exit;
}
$_SESSION['id'] = $id;

$safeStudentId = mysqli_real_escape_string($conn, $id);
$placementEnded = false;
$placementEndDate = '';

$placementSql = "SELECT p.placement_end_date
                 FROM student s
                 LEFT JOIN internplacement p ON p.placement_id = s.placement_id
                 WHERE s.student_id = '".$safeStudentId."'
                 LIMIT 1";
$placementRes = mysqli_query($conn, $placementSql);
if ($placementRes && ($placementRow = mysqli_fetch_assoc($placementRes))) {
    $placementEndDate = isset($placementRow['placement_end_date']) ? trim((string)$placementRow['placement_end_date']) : '';
    if ($placementEndDate !== '') {
        $endDateObj = DateTime::createFromFormat('Y-m-d', $placementEndDate);
        if ($endDateObj instanceof DateTime) {
            $placementEnded = (new DateTime('today')) >= $endDateObj;
        }
    }
}

$marksReady = false;
$fieldScore = 0;
$reportScore = 0;
$finalScore = 0;

if ($placementEnded) {
    $refColumn = 'reference';
    $checkRef = mysqli_query($conn, "SHOW COLUMNS FROM `mark` LIKE 'reference'");
    if (!$checkRef || mysqli_num_rows($checkRef) === 0) {
        $checkRefs = mysqli_query($conn, "SHOW COLUMNS FROM `mark` LIKE 'references'");
        if ($checkRefs && mysqli_num_rows($checkRefs) > 0) {
            $refColumn = 'references';
        }
    }

    $otherColumn = 'others';
    $checkOther = mysqli_query($conn, "SHOW COLUMNS FROM `mark` LIKE 'others'");
    if (!$checkOther || mysqli_num_rows($checkOther) === 0) {
        $checkOtherAlt = mysqli_query($conn, "SHOW COLUMNS FROM `mark` LIKE 'other'");
        if ($checkOtherAlt && mysqli_num_rows($checkOtherAlt) > 0) {
            $otherColumn = 'other';
        }
    }

    $sql = "SELECT `answer1`,`answer2`,`answer3`,`answer4`,`answer5`,`answer6`,`answer7`,`answer8`,`answer9`,`answer10`,`answer11`,`answer12`,`answer13`,`answer14`,`chapter1`,`chapter2`,`chapter3`,`chapter4`,`".$refColumn."` AS report_reference,`".$otherColumn."` AS report_other FROM `mark` WHERE `student_id` = '".$safeStudentId."' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && ($row = mysqli_fetch_assoc($result))) {
        $fieldRaw =
            (int)$row['answer1'] + (int)$row['answer2'] + (int)$row['answer3'] + (int)$row['answer4'] +
            (int)$row['answer5'] + (int)$row['answer6'] + (int)$row['answer7'] + (int)$row['answer8'] +
            (int)$row['answer9'] + (int)$row['answer10'] + (int)$row['answer11'] + (int)$row['answer12'] +
            (int)$row['answer13'] + (int)$row['answer14'];

        $fieldScore = (int)round(($fieldRaw / 70) * 50, 0);
        $reportScore =
            (int)$row['chapter1'] + (int)$row['chapter2'] + (int)$row['chapter3'] +
            (int)$row['chapter4'] + (int)$row['report_reference'] + (int)$row['report_other'];
        $finalScore = $fieldScore + $reportScore;
        $marksReady = true;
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
                    <h3 class="panel-title"><strong>My Final Internship Mark</strong></h3>
                </div>
                <div class="panel-body">
                    <?php if (!$placementEnded) { ?>
                        <div class="alert alert-warning">Marks are available only after your placement has ended.<?php if ($placementEndDate !== '') { echo ' Placement end date: '.htmlspecialchars($placementEndDate); } ?></div>
                    <?php } elseif (!$marksReady) { ?>
                        <div class="alert alert-info">Final marks are not yet available. They will appear once field and university supervisors submit marks.</div>
                    <?php } else { ?>
                        <div class="row">
                            <div class="col-md-4">
                                <a class="tile tile-info">
                                    <?php echo (int)$fieldScore; ?>
                                    <p>Field Supervisor Score (Out of 50)</p>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a class="tile tile-success">
                                    <?php echo (int)$reportScore; ?>
                                    <p>University Supervisor Score (Out of 50)</p>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a class="tile tile-primary">
                                    <?php echo (int)$finalScore; ?>
                                    <p>Final Score (Out of 100)</p>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "constants/page-scripts.php"; ?>
</body>
</html>
