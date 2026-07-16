<?php
require_once(__DIR__ . '/constants/uni-session-init.php');

// $id and session vars already set by uni-session-init

// Fetch university supervisor stats
function getUniversitySupervisorStats($conn, $id) {
    $stats = array(
        'assigned_students' => 0,
        'evaluations_pending' => 0,
        'total_comments' => 0
    );
    
    $result = mysqli_query($conn, "SELECT COUNT(student_id) as total FROM student WHERE univ_supervisor_id = '$id'");
    if($result && $row = mysqli_fetch_assoc($result)) {
        $stats['assigned_students'] = $row['total'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) as total FROM logbook WHERE student_id IN (SELECT student_id FROM student WHERE univ_supervisor_id = '$id') AND student_id NOT IN (SELECT DISTINCT student_id FROM mark)");
    if($result && $row = mysqli_fetch_assoc($result)) {
        $stats['evaluations_pending'] = $row['total'];
    }
    
    return $stats;
}

$stats = getUniversitySupervisorStats($conn, $id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>University Supervisor Dashboard - UMU Internship System</title>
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
                <h1 class="page-title">University Supervisor Dashboard</h1>
                <p class="page-subtitle">Oversee student internship progress</p>
            </div>

            <!-- STATISTICS CARDS -->
            <div class="dashboard-grid">
                <div class="stat-card stat-card-blue">
                    <div class="stat-card-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['assigned_students']; ?></div>
                    <div class="stat-label">Assigned Students</div>
                    <div class="stat-subtext">Under your supervision</div>
                </div>

                <div class="stat-card stat-card-green">
                    <div class="stat-card-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['evaluations_pending']; ?></div>
                    <div class="stat-label">Pending Evaluations</div>
                    <div class="stat-subtext">Awaiting your review</div>
                </div>

                <div class="stat-card stat-card-purple">
                    <div class="stat-card-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Total Logbooks</div>
                    <div class="stat-subtext">From students</div>
                </div>

                <div class="stat-card stat-card-orange">
                    <div class="stat-card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-subtext">Evaluations done</div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div class="dashboard-grid">
                    <div class="quick-action-tile" onclick="location.href='viewlogbookactivities.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-search" style="color: var(--color-blue);"></i>
                        </div>
                        <div class="quick-action-title">Logbook Activities</div>
                        <div class="quick-action-desc">Review student activity logs</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='viewevaluation.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-clipboard" style="color: var(--color-green);"></i>
                        </div>
                        <div class="quick-action-title">Field Evaluation</div>
                        <div class="quick-action-desc">Review field evaluations</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='enterreportmarks.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-pen-to-square" style="color: var(--color-purple);"></i>
                        </div>
                        <div class="quick-action-title">Enter Report Marks</div>
                        <div class="quick-action-desc">Capture university report scores</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='results.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-line-chart" style="color: var(--color-orange);"></i>
                        </div>
                        <div class="quick-action-title">View Marks</div>
                        <div class="quick-action-desc">Check student final marks</div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
</html>
