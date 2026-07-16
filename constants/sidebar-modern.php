<?php
$current_page = basename($_SERVER['PHP_SELF']);
$user_role = isset($_SESSION['designation']) ? strtolower(trim((string)$_SESSION['designation'])) : '';

if ($user_role === '') {
    $studentPages = array('student-modern.php', 'students-dashboard.php', 'newentry.php', 'viewentry.php', 'viewcomments.php', 'viewprofilestd.php', 'intern-form.php', 'student-marks.php', 'submit-internship-report.php', 'university-student-messages.php');
    $fieldPages = array('fieldsupervisor-modern.php', 'studentlogbookfielsupervisor.php', 'viewcommentsfieldsupervisor.php', 'weeklycomment.php', 'evaluation.php', 'evaluationform.php', 'viewevaluationfield.php', 'contact.php');
    $universityPages = array('universitysupervisor-modern.php', 'viewlogbookactivities.php', 'viewevaluation.php', 'enterreportmarks.php', 'results.php', 'contact_universitysupervisor.php', 'studentsuniversitysupervisor.php', 'studentlogbookuniversitysupervisor.php', 'unisuperviewlogbook.php', 'universitysupervisor_dashboard.php', 'uni-supervisor-marks.php', 'university-supervisor-budget-summary.php', 'university-student-messages.php');

    if (in_array($current_page, $studentPages, true)) {
        $user_role = 'student';
    } elseif (in_array($current_page, $fieldPages, true)) {
        $user_role = 'fieldsupervisor';
    } elseif (in_array($current_page, $universityPages, true)) {
        $user_role = 'universitysupervisor';
    } else {
        $user_role = 'admin';
    }
}

$id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
$_SESSION['id'] = $id;

function modernNavUrl($path, $id) {
    return $id !== '' ? $path.'?id='.urlencode($id) : $path;
}

$studentPlacementEnded = false;
$studentReportWindowOpen = false;
$studentReportStatusLabel = 'Pending';
$studentReportStatusClass = 'background:#6c757d;';
if ($user_role === 'student' && $id !== '') {
    include_once(__DIR__ . '/../dbconfig.php');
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
                if ($today < $endDate) {
                    $studentReportStatusLabel = 'Upcoming';
                    $studentReportStatusClass = 'background:#8c6d1f;';
                }
                $studentPlacementEnded = $today >= $endDate;
                $reportDeadline = clone $endDate;
                $reportDeadline->modify('+7 day');
                $studentReportWindowOpen = $studentPlacementEnded && $today <= $reportDeadline;
                if ($studentReportWindowOpen) {
                    $studentReportStatusLabel = 'Open';
                    $studentReportStatusClass = 'background:#2b7a3f;';
                } elseif ($studentPlacementEnded) {
                    $studentReportStatusLabel = 'Closed';
                    $studentReportStatusClass = 'background:#a94442;';
                }
            }
        }
    }
}
?>

<aside class="sidebar" id="sidebar">
    <ul class="sidebar-menu">
        <?php if ($user_role === 'fieldsupervisor') { ?>
            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('fieldsupervisor-modern.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'fieldsupervisor-modern.php' || $current_page === 'supervisorhome.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home sidebar-icon"></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="sidebar-section-title">SUPERVISION</li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('studentlogbookfielsupervisor.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'studentlogbookfielsupervisor.php') ? 'active' : ''; ?>">
                    <i class="fas fa-book sidebar-icon"></i>
                    <span>Student Logbook</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewcommentsfieldsupervisor.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewcommentsfieldsupervisor.php') ? 'active' : ''; ?>">
                    <i class="fas fa-comments sidebar-icon"></i>
                    <span>My Comments</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('weeklycomment.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'weeklycomment.php') ? 'active' : ''; ?>">
                    <i class="fas fa-pen sidebar-icon"></i>
                    <span>Add Weekly Comment</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('evaluation.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'evaluation.php' || $current_page === 'evaluationform.php') ? 'active' : ''; ?>">
                    <i class="fas fa-check-square sidebar-icon"></i>
                    <span>Evaluate Student</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewevaluationfield.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewevaluationfield.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar sidebar-icon"></i>
                    <span>Evaluation Results</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('contact.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'contact.php') ? 'active' : ''; ?>">
                    <i class="fas fa-address-book sidebar-icon"></i>
                    <span>Contacts</span>
                </a>
            </li>

            <li class="sidebar-section-title">SESSION</li>
            <li class="sidebar-item">
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt sidebar-icon"></i>
                    <span>Logout</span>
                </a>
            </li>

        <?php } elseif ($user_role === 'universitysupervisor') { ?>
            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('universitysupervisor-modern.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'universitysupervisor-modern.php' || $current_page === 'viewlogbookactivities.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home sidebar-icon"></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="sidebar-section-title">ACADEMIC REVIEW</li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewlogbookactivities.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewlogbookactivities.php') ? 'active' : ''; ?>">
                    <i class="fas fa-search sidebar-icon"></i>
                    <span>Logbook Activities</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewevaluation.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewevaluation.php') ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard sidebar-icon"></i>
                    <span>Field Evaluation</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('enterreportmarks.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'enterreportmarks.php') ? 'active' : ''; ?>">
                    <i class="fas fa-pencil-alt sidebar-icon"></i>
                    <span>Enter Report Marks</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('results.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'results.php') ? 'active' : ''; ?>">
                    <i class="fas fa-line-chart sidebar-icon"></i>
                    <span>View Marks</span>
                </a>
            </li>

            <li class="sidebar-section-title">ACCOUNT</li>
            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('contact_universitysupervisor.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'contact_universitysupervisor.php') ? 'active' : ''; ?>">
                    <i class="fas fa-address-book sidebar-icon"></i>
                    <span>Student Contacts</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('university-supervisor-budget-summary.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'university-supervisor-budget-summary.php') ? 'active' : ''; ?>">
                    <i class="fas fa-money-bill-wave sidebar-icon"></i>
                    <span>Allowance Summary</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('university-student-messages.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'university-student-messages.php') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope sidebar-icon"></i>
                    <span>Messages</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt sidebar-icon"></i>
                    <span>Logout</span>
                </a>
            </li>

        <?php } elseif ($user_role === 'student') { ?>
            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('student-modern.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'student-modern.php' || $current_page === 'students-dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home sidebar-icon"></i>
                    <span>Home</span>
                </a>
            </li>

            <li class="sidebar-section-title">MY LOGBOOK</li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('newentry.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'newentry.php') ? 'active' : ''; ?>">
                    <i class="fas fa-plus sidebar-icon"></i>
                    <span>New Activity</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewentry.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewentry.php') ? 'active' : ''; ?>">
                    <i class="fas fa-list sidebar-icon"></i>
                    <span>My Activities</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewcomments.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewcomments.php') ? 'active' : ''; ?>">
                    <i class="fas fa-comments sidebar-icon"></i>
                    <span>Supervisor Comments</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('intern-form.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'intern-form.php') ? 'active' : ''; ?>">
                    <i class="fas fa-map-marker-alt sidebar-icon"></i>
                    <span>Placement Details</span>
                </a>
            </li>

            <?php if ($studentPlacementEnded) { ?>
            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('student-marks.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'student-marks.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line sidebar-icon"></i>
                    <span>My Marks</span>
                </a>
            </li>
            <?php } ?>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('submit-internship-report.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'submit-internship-report.php') ? 'active' : ''; ?>">
                    <i class="fas fa-file-pdf sidebar-icon"></i>
                    <span>Submit Internship Report</span>
                    <span style="margin-left:auto; font-size:11px; line-height:1; padding:4px 8px; border-radius:999px; color:#fff; <?php echo $studentReportStatusClass; ?>"><?php echo htmlspecialchars($studentReportStatusLabel); ?></span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('viewprofilestd.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'viewprofilestd.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user sidebar-icon"></i>
                    <span>Manage My Account</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('university-student-messages.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'university-student-messages.php') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope sidebar-icon"></i>
                    <span>Messages</span>
                </a>
            </li>

            <li class="sidebar-section-title">SESSION</li>
            <li class="sidebar-item">
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt sidebar-icon"></i>
                    <span>Logout</span>
                </a>
            </li>

        <?php } else { ?>
            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('adminhome-modern.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminhome-modern.php' || $current_page === 'adminhome.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line sidebar-icon"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-section-title">MANAGEMENT</li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('adminregistration.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminregistration.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user-plus sidebar-icon"></i>
                    <span>Create Account</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('adminstudents.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminstudents.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user-graduate sidebar-icon"></i>
                    <span>Students</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('admin-edit-students.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-edit-students.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user-edit sidebar-icon"></i>
                    <span>Edit Student Details</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('adminsupervisors.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminsupervisors.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chalkboard-user sidebar-icon"></i>
                    <span>University Supervisors</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('adminfieldsupervisors.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminfieldsupervisors.php') ? 'active' : ''; ?>">
                    <i class="fas fa-briefcase sidebar-icon"></i>
                    <span>Field Supervisors</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('assignsupervisors.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'assignsupervisors.php') ? 'active' : ''; ?>">
                    <i class="fas fa-random sidebar-icon"></i>
                    <span>Student Allocation</span>
                </a>
            </li>

            <li class="sidebar-section-title">ACTIVITIES</li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('admin-evaluations.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-evaluations.php') ? 'active' : ''; ?>">
                    <i class="fas fa-star sidebar-icon"></i>
                    <span>Evaluations</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('marks.php', $id); ?>" class="sidebar-link <?php echo (strcasecmp($current_page, 'Marks.php') === 0 || strcasecmp($current_page, 'marks.php') === 0) ? 'active' : ''; ?>">
                    <i class="fas fa-check-circle sidebar-icon"></i>
                    <span>Marks</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('resultsadminview.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'resultsadminview.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line sidebar-icon"></i>
                    <span>Internship Marks</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('admin-placements-dashboard.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-placements-dashboard.php') ? 'active' : ''; ?>">
                    <i class="fas fa-map-marker-alt sidebar-icon"></i>
                    <span>Placements Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('adminstudents.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'adminstudents.php') ? 'active' : ''; ?>">
                    <i class="fas fa-file-pdf sidebar-icon"></i>
                    <span>Placement Letters & Reports</span>
                </a>
            </li>

            <li class="sidebar-section-title">SETTINGS</li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('profile.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'profile.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user sidebar-icon"></i>
                    <span>Profile</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('admin-google-auth.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-google-auth.php') ? 'active' : ''; ?>">
                    <i class="fab fa-google sidebar-icon"></i>
                    <span>Google Login</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="<?php echo modernNavUrl('admin-user-management.php', $id); ?>" class="sidebar-link <?php echo ($current_page === 'admin-user-management.php') ? 'active' : ''; ?>">
                    <i class="fas fa-users sidebar-icon"></i>
                    <span>User Management</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt sidebar-icon"></i>
                    <span>Logout</span>
                </a>
            </li>
        <?php } ?>
    </ul>
</aside>

<script>
document.getElementById('menuToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('open');
});

document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    if (!sidebar?.contains(event.target) && !menuToggle?.contains(event.target)) {
        sidebar?.classList.remove('open');
    }
});
</script>
