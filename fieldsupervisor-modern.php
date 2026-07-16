<?php
require_once(__DIR__ . '/constants/field-session-init.php');

include("dbconfig.php");

// Fetch field supervisor's student count
function getFieldSupervisorStats($conn, $id) {
    $stats = array(
        'total_students' => 0,
        'logbook_entries' => 0,
        'assignments_pending' => 0
    );
    
    $result = mysqli_query($conn, "SELECT COUNT(student_id) as total FROM student WHERE f_supervisor_id = '$id'");
    if($result && $row = mysqli_fetch_assoc($result)) {
        $stats['total_students'] = $row['total'];
    }
    
    $result = mysqli_query($conn, "SELECT COUNT(id) as total FROM logbook WHERE student_id IN (SELECT student_id FROM student WHERE f_supervisor_id = '$id')");
    if($result && $row = mysqli_fetch_assoc($result)) {
        $stats['logbook_entries'] = $row['total'];
    }
    
    return $stats;
}

$stats = getFieldSupervisorStats($conn, $id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Field Supervisor Dashboard - UMU Internship System</title>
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
                <h1 class="page-title">Field Supervisor Dashboard</h1>
                <p class="page-subtitle">Manage student evaluations and logbooks</p>
            </div>

            <!-- STATISTICS CARDS -->
            <div class="dashboard-grid">
                <div class="stat-card stat-card-blue">
                    <div class="stat-card-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                    <div class="stat-label">Students Under Supervision</div>
                    <div class="stat-subtext">Assigned to you</div>
                </div>

                <div class="stat-card stat-card-green">
                    <div class="stat-card-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['logbook_entries']; ?></div>
                    <div class="stat-label">Logbook Entries</div>
                    <div class="stat-subtext">From your students</div>
                </div>

                <div class="stat-card stat-card-purple">
                    <div class="stat-card-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Pending Reviews</div>
                    <div class="stat-subtext">Awaiting your feedback</div>
                </div>

                <div class="stat-card stat-card-orange">
                    <div class="stat-card-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-value">0</div>
                    <div class="stat-label">Evaluations</div>
                    <div class="stat-subtext">Completed</div>
                </div>
            </div>

            <!-- SUPERVISED STUDENTS TABLE & EXPORT -->
            <div class="content-card" style="margin-top:32px;">
                <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
                    <h2 class="card-title">Students You Supervise</h2>
                    <div class="export-actions">
                        <button class="btn btn-default" id="exportStudentsExcel" type="button"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                        <button class="btn btn-danger" id="exportStudentsPdf" type="button"><i class="fa fa-file-pdf-o"></i> Export PDF</button>
                        <button class="btn btn-info" id="exportStudentsCsv" type="button"><i class="fa fa-file-csv"></i> Export CSV</button>
                    </div>
                </div>
                <div class="card-body">
                    <table id="studentsTable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Student ID (Reg No)</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>University Supervisor</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $students = [];
                        // FIX: Changed s.regno -> s.student_id, s.phone -> s.tel, and joined with universitysupervisor table cleanly
                        $sql = "SELECT s.student_id, s.fname, s.lname, s.email, s.tel, u.fname AS u_fname, u.lname AS u_lname 
                                FROM student s 
                                LEFT JOIN universitysupervisor u ON s.univ_supervisor_id = u.univ_supervisor_id 
                                WHERE s.f_supervisor_id = '" . mysqli_real_escape_string($conn, $id) . "'";
                        
                        $result = mysqli_query($conn, $sql);
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $students[] = $row;
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['student_id']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['fname'] . ' ' . $row['lname']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['tel']) . '</td>';
                                echo '<td>' . htmlspecialchars(($row['u_fname'] ?? '') . ' ' . ($row['u_lname'] ?? 'Not Assigned')) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align:center;">No students found attached to your supervisor profile.</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Quick Actions</h2>
                </div>
                <div class="dashboard-grid">
                    <div class="quick-action-tile" onclick="location.href='studentlogbookfielsupervisor.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-book" style="color: var(--color-blue);"></i>
                        </div>
                        <div class="quick-action-title">Student Logbook</div>
                        <div class="quick-action-desc">Review student activities</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='evaluation.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-star" style="color: var(--color-green);"></i>
                        </div>
                        <div class="quick-action-title">Evaluate Student</div>
                        <div class="quick-action-desc">Submit student evaluation</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='viewcommentsfieldsupervisor.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-comments" style="color: var(--color-purple);"></i>
                        </div>
                        <div class="quick-action-title">My Comments</div>
                        <div class="quick-action-desc">Review your submitted comments</div>
                    </div>

                    <div class="quick-action-tile" onclick="location.href='weeklycomment.php?id=<?php echo urlencode($id); ?>'">
                        <div class="quick-action-icon">
                            <i class="fas fa-pen" style="color: var(--color-orange);"></i>
                        </div>
                        <div class="quick-action-title">Add Weekly Comment</div>
                        <div class="quick-action-desc">Post weekly supervisor feedback</div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
<!-- TableExport dependencies -->
<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/tableExport.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jquery.base64.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/html2canvas.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/jspdf.js"></script>
<script type="text/javascript" src="html/js/plugins/tableexport/jspdf/libs/base64.js"></script>
<script>
    $(document).ready(function() {
        $('#exportStudentsExcel').on('click', function () {
            $('#studentsTable').tableExport({
                type: 'excel',
                escape: false,
                tableName: 'supervised_students'
            });
        });
        $('#exportStudentsPdf').on('click', function () {
            $('#studentsTable').tableExport({
                type: 'pdf',
                escape: false,
                tableName: 'supervised_students'
            });
        });
        $('#exportStudentsCsv').on('click', function () {
            $('#studentsTable').tableExport({
                type: 'csv',
                escape: false,
                tableName: 'supervised_students'
            });
        });
    });
</script>
</html>