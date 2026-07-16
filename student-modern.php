<?php
// CRITICAL: Session initialization MUST be first
require_once(__DIR__ . '/constants/session-init.php');

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_SESSION['id']) ? $_SESSION['id'] : '');
$_SESSION["id"] = $id;

if(strlen($id) < 1){
    header("Location:index.php");
    exit;
}

include("dbconfig.php");

// Fetch student stats
function getStudentStats($conn, $id) {
    $stats = array(
        'logbook_entries' => 0,
        'weeks_completed' => 0,
        'average_rating' => 0
    );
    
    $result = mysqli_query($conn, "SELECT COUNT(id) as total FROM logbook WHERE student_id = '$id'");
    if($result && $row = mysqli_fetch_assoc($result)) {
        $stats['logbook_entries'] = $row['total'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(DISTINCT weeknumber) as total FROM logbook WHERE student_id = '$id'");
    if($result && $row = mysqli_fetch_assoc($result)) {
        $stats['weeks_completed'] = $row['total'];
    }
    
    return $stats;
}

$stats = getStudentStats($conn, $id);

$studentActionLink = 'viewprofilestd.php?id='.urlencode($id);
$studentActionTitle = 'Manage My Account';
$studentActionDesc = 'Update your account details';
$studentActionIcon = 'fas fa-user-circle';
$studentActionColor = 'var(--color-orange)';

$studentIdSafe = mysqli_real_escape_string($conn, $id);
$placementResult = mysqli_query($conn, "SELECT placement_id FROM student WHERE student_id = '$studentIdSafe' LIMIT 1");
if ($placementResult && ($placementRow = mysqli_fetch_assoc($placementResult))) {
    $placementId = isset($placementRow['placement_id']) ? trim((string)$placementRow['placement_id']) : '';
    if ($placementId === '') {
        $studentActionLink = 'intern-form.php?id='.urlencode($id);
        $studentActionTitle = 'Placement Details';
        $studentActionDesc = 'Submit your placement information';
        $studentActionIcon = 'fas fa-map-marker-alt';
        $studentActionColor = 'var(--color-orange)';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Student Dashboard - UMU Internship System</title>
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
</head>
<body>
    <div class="main-container">
        <!-- HEADER -->
        <?php include('constants/header-modern.php'); ?>

        <!-- SIDEBAR -->
        <?php include('constants/sidebar-modern.php'); ?>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Student Dashboard</h1>
                <p class="page-subtitle">Track your internship progress</p>
            </div>

            <!-- STATISTICS CARDS -->
            <div class="dashboard-grid">
                <div class="stat-card stat-card-blue">
                    <div class="stat-card-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['logbook_entries']; ?></div>
                    <div class="stat-label">Logbook Entries</div>
                    <div class="stat-subtext">Activities recorded</div>
                </div>

                <div class="stat-card stat-card-green">
                    <div class="stat-card-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['weeks_completed']; ?></div>
                    <div class="stat-label">Weeks Completed</div>
                    <div class="stat-subtext">Out of 12 weeks</div>
                </div>

                <div class="stat-card stat-card-purple">
                    <div class="stat-card-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Feedback</div>
                    <div class="stat-subtext">From supervisors</div>
                </div>

                <div class="stat-card stat-card-orange">
                    <div class="stat-card-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Rating</div>
                    <div class="stat-subtext">Current score</div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div class="dashboard-grid">
                    <div class="quick-action-tile" onclick="location.href='newentry.php?id=<?php echo $id; ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-plus" style="color: var(--color-blue);"></i>
                        </div>
                        <div class="quick-action-title">New Activity</div>
                        <div class="quick-action-desc">Create a new logbook entry</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='viewentry.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-book" style="color: var(--color-green);"></i>
                        </div>
                        <div class="quick-action-title">My Activities</div>
                        <div class="quick-action-desc">Review all submitted activities</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='viewcomments.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-comments" style="color: var(--color-purple);"></i>
                        </div>
                        <div class="quick-action-title">Supervisor Comments</div>
                        <div class="quick-action-desc">Supervisor comments</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='<?php echo $studentActionLink; ?>'">
                        <div class="quick-action-icon">
                            <i class="<?php echo $studentActionIcon; ?>" style="color: <?php echo $studentActionColor; ?>;"></i>
                        </div>
                        <div class="quick-action-title"><?php echo htmlspecialchars($studentActionTitle); ?></div>
                        <div class="quick-action-desc"><?php echo htmlspecialchars($studentActionDesc); ?></div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
</html>
