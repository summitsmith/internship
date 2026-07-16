<li>
    <a href="students-dashboard.php<?php echo "?id=".$id."";?>"><span class="fa fa-home"></span> <span class="xn-text">Home</span></a>
</li>
<li class="xn-title">My Logbook</li>
<li><a href="newentry.php<?php echo "?id=".$id."";?>"><span class="fa fa-plus"></span> <span class="xn-text">New Activity</span></a></li>
<li><a href="viewentry.php<?php echo "?id=".$id."";?>"><span class="fa fa-list"></span> <span class="xn-text">My Activities</span></a></li>
<li><a href="viewcomments.php<?php echo "?id=".$id."";?>"><span class="fa fa-comments"></span> <span class="xn-text">Supervisor Comments</span></a></li>

<?php
    $id = isset($_GET['id']) ? trim((string) $_GET['id']) : (isset($_SESSION['id']) ? trim((string) $_SESSION['id']) : '');
    include_once(__DIR__ . '/../dbconfig.php');
    $studentPlacementEnded = false;
    $studentReportWindowOpen = false;

    if ($id !== '') {
        $_SESSION["id"] = $id;

        $safeStudentId = mysqli_real_escape_string($conn, $id);
        $placementSql = "SELECT p.placement_end_date
                         FROM student s
                         LEFT JOIN internplacement p ON p.placement_id = s.placement_id
                         WHERE s.student_id = '".$safeStudentId."'
                         LIMIT 1";
        $placementRes = mysqli_query($conn, $placementSql);
        if ($placementRes && ($placementRow = mysqli_fetch_assoc($placementRes))) {
            $placementEndDate = isset($placementRow['placement_end_date']) ? trim((string)$placementRow['placement_end_date']) : '';
            if ($placementEndDate !== '') {
                $today = new DateTime('today');
                $endDate = DateTime::createFromFormat('Y-m-d', $placementEndDate);
                if ($endDate instanceof DateTime) {
                    $studentPlacementEnded = $today >= $endDate;
                    $reportDeadline = clone $endDate;
                    $reportDeadline->modify('+7 day');
                    $studentReportWindowOpen = $studentPlacementEnded && $today <= $reportDeadline;
                }
            }
        }
    }

    $reportStatusLabel = 'Pending';
    $reportStatusColor = '#6c757d';
    if ($studentPlacementEnded) {
        if ($studentReportWindowOpen) {
            $reportStatusLabel = 'Open';
            $reportStatusColor = '#2b7a3f';
        } else {
            $reportStatusLabel = 'Closed';
            $reportStatusColor = '#a94442';
        }
    } elseif ($id !== '') {
        $reportStatusLabel = 'Upcoming';
        $reportStatusColor = '#8c6d1f';
    }

    echo "<li><a href=\"intern-form.php?id=".urlencode($id)."\"><span class=\"fa fa-map-marker\"></span> <span class=\"xn-text\">Placement Details</span></a></li>";
    if ($studentPlacementEnded) {
        echo "<li><a href=\"student-marks.php?id=".urlencode($id)."\"><span class=\"fa fa-line-chart\"></span> <span class=\"xn-text\">My Marks</span></a></li>";
    }
    echo "<li><a href=\"submit-internship-report.php?id=".urlencode($id)."\"><span class=\"fa fa-file-pdf-o\"></span> <span class=\"xn-text\">Submit Internship Report</span><span style=\"float:right; margin-top:1px; font-size:10px; line-height:1; padding:3px 7px; border-radius:999px; color:#fff; background:".$reportStatusColor.";\">".htmlspecialchars($reportStatusLabel)."</span></a></li>";
    echo "<li class=\"xn-title\">Account Profile</li>";
    echo "<li><a href=\"viewprofilestd.php?id=".urlencode($id)."\"><span class=\"fa fa-user\"></span> <span class=\"xn-text\">Manage My Account</span></a></li>";
    echo "<li><a href=\"university-student-messages.php?id=".urlencode($id)."\"><span class=\"fa fa-envelope\"></span> <span class=\"xn-text\">Messages</span></a></li>";
?>

<li class="xn-title">Session</li>
<li>
    <a href="logout.php"><span class="fa fa-sign-out"></span> <span class="xn-text">Log out</span></a>
</li>
