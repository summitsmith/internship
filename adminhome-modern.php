<?php
// Initialize session FIRST before any other code
require_once('constants/session-init.php');

// Authentication check
if(!isset($_SESSION['id'])){
	header("Location:index.php");
	exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : (isset($_SESSION['id']) ? $_SESSION['id'] : '');
$_SESSION["id"] = $id;

if(strlen($id) < 1){
	header("Location:index.php");
	exit;
}

include ("dbconfig.php");

function fetchCount($conn, $sql) {
	$result = mysqli_query($conn, $sql);
	if (!$result) {
		return 0;
	}
	$row = mysqli_fetch_row($result);
	return isset($row[0]) ? (int) $row[0] : 0;
}

function fetchAssocRows($conn, $sql) {
	$result = mysqli_query($conn, $sql);
	$rows = array();
	if (!$result) {
		return $rows;
	}
	while ($row = mysqli_fetch_assoc($result)) {
		$rows[] = $row;
	}
	return $rows;
}

// Fetch dashboard statistics
$totalStudents = fetchCount($conn, "SELECT COUNT(*) FROM student");
$totalUniversitySupervisors = fetchCount($conn, "SELECT COUNT(*) FROM universitysupervisor");
$totalFieldSupervisors = fetchCount($conn, "SELECT COUNT(*) FROM fieldsupervisor");
$totalPlacements = fetchCount($conn, "SELECT COUNT(*) FROM internplacement");
$placedStudents = fetchCount($conn, "SELECT COUNT(*) FROM student WHERE placement_id IS NOT NULL AND placement_id <> ''");
$unplacedStudents = max($totalStudents - $placedStudents, 0);
$totalLogEntries = fetchCount($conn, "SELECT COUNT(*) FROM logbook");
$studentsWithComments = fetchCount($conn, "SELECT COUNT(DISTINCT studentid) FROM logbookcoments");
$assessedStudents = fetchCount($conn, "SELECT COUNT(DISTINCT student_id) FROM mark");

// Calculate percentages
$placementRate = $totalStudents > 0 ? round(($placedStudents / $totalStudents) * 100, 1) : 0;
$assessmentRate = $totalStudents > 0 ? round(($assessedStudents / $totalStudents) * 100, 1) : 0;
$commentCoverage = $totalStudents > 0 ? round(($studentsWithComments / $totalStudents) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Admin Dashboard - UMU Internship System</title>
	<link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
	<link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
</head>
<body>
	<div class="main-container">
		<!-- HEADER -->
		<?php include('constants/header-modern.php'); ?>

		<!-- SIDEBAR -->
		<?php include('constants/admin.php'); ?>

		<!-- MAIN CONTENT -->
		<main class="main-content">
			<div class="page-header">
				<h1 class="page-title">Dashboard</h1>
				<p class="page-subtitle">Overview of internship system metrics and activities</p>
			</div>

			<!-- STATISTICS CARDS -->
			<div class="dashboard-grid">
				<div class="stat-card stat-card-blue">
					<div class="stat-card-icon">
						<i class="fas fa-graduation-cap"></i>
					</div>
					<div class="stat-value"><?php echo $totalStudents; ?></div>
					<div class="stat-label">Total Students</div>
					<div class="stat-subtext">Registered in system</div>
				</div>

				<div class="stat-card stat-card-green">
					<div class="stat-card-icon">
						<i class="fas fa-users"></i>
					</div>
					<div class="stat-value"><?php echo $totalUniversitySupervisors; ?></div>
					<div class="stat-label">University Supervisors</div>
					<div class="stat-subtext">Active supervisors</div>
				</div>

				<div class="stat-card stat-card-purple">
					<div class="stat-card-icon">
						<i class="fas fa-briefcase"></i>
					</div>
					<div class="stat-value"><?php echo $totalFieldSupervisors; ?></div>
					<div class="stat-label">Field Supervisors</div>
					<div class="stat-subtext">Assigned supervisors</div>
				</div>

				<div class="stat-card stat-card-orange">
					<div class="stat-card-icon">
						<i class="fas fa-building"></i>
					</div>
					<div class="stat-value"><?php echo $totalPlacements; ?></div>
					<div class="stat-label">Placements</div>
					<div class="stat-subtext">Partner organizations</div>
				</div>
			</div>

			<!-- KEY METRICS -->
			<div class="dashboard-grid">
				<div class="content-card">
					<div class="stat-value" style="color: #52C084;"><?php echo $placementRate; ?>%</div>
					<div class="stat-label">Placement Rate</div>
					<div class="stat-subtext"><?php echo $placedStudents; ?> placed, <?php echo $unplacedStudents; ?> pending</div>
				</div>

				<div class="content-card">
					<div class="stat-value" style="color: #4A90E2;"><?php echo $assessmentRate; ?>%</div>
					<div class="stat-label">Assessment Progress</div>
					<div class="stat-subtext"><?php echo $assessedStudents; ?> students assessed</div>
				</div>

				<div class="content-card">
					<div class="stat-value" style="color: #9B6DD0;"><?php echo $commentCoverage; ?>%</div>
					<div class="stat-label">Comment Coverage</div>
					<div class="stat-subtext"><?php echo $studentsWithComments; ?> with supervisor comments</div>
				</div>

				<div class="content-card">
					<div class="stat-value" style="color: #F5A623;"><?php echo $totalLogEntries; ?></div>
					<div class="stat-label">Logbook Entries</div>
					<div class="stat-subtext">Total activities captured</div>
				</div>
			</div>

			<!-- QUICK ACTIONS -->
			<div class="content-card">
				<div class="card-header">
					<h2 class="card-title">Quick Actions</h2>
				</div>
				<div class="dashboard-grid">
					<div class="quick-action-tile" onclick="location.href='adminstudents.php?id=<?php echo urlencode($id); ?>'">
						<div class="quick-action-icon">
							<i class="fas fa-user-graduate" style="color: var(--color-blue);"></i>
						</div>
						<div class="quick-action-title">Manage Students</div>
						<div class="quick-action-desc">View and manage student information</div>
					</div>

					<div class="quick-action-tile" onclick="location.href='admin-edit-students.php?id=<?php echo urlencode($id); ?>'">
						<div class="quick-action-icon">
							<i class="fas fa-user-edit" style="color: #2f5dba;"></i>
						</div>
						<div class="quick-action-title">Edit Student Details</div>
						<div class="quick-action-desc">Update student records and notify by email</div>
					</div>

					<div class="quick-action-tile" onclick="location.href='adminfieldsupervisors.php?id=<?php echo urlencode($id); ?>'">
						<div class="quick-action-icon">
							<i class="fas fa-chalkboard-user" style="color: var(--color-green);"></i>
						</div>
						<div class="quick-action-title">Field Supervisors</div>
						<div class="quick-action-desc">View registered field supervisors</div>
					</div>

					<div class="quick-action-tile" onclick="location.href='admin-evaluations.php?id=<?php echo urlencode($id); ?>'">
						<div class="quick-action-icon">
							<i class="fas fa-star" style="color: var(--color-purple);"></i>
						</div>
						<div class="quick-action-title">View Evaluations</div>
						<div class="quick-action-desc">Review student evaluations</div>
					</div>

					<div class="quick-action-tile" onclick="location.href='resultsadminview.php?id=<?php echo urlencode($id); ?>'">
						<div class="quick-action-icon">
							<i class="fas fa-check-circle" style="color: var(--color-orange);"></i>
						</div>
						<div class="quick-action-title">View Marks</div>
						<div class="quick-action-desc">Check student marks and grades</div>
					</div>

					<div class="quick-action-tile" onclick="location.href='admin-placements-dashboard.php?id=<?php echo urlencode($id); ?>'">
						<div class="quick-action-icon">
							<i class="fas fa-map-marker-alt" style="color: #3f7d4e;"></i>
						</div>
						<div class="quick-action-title">Placements Dashboard</div>
						<div class="quick-action-desc">Map placements and export contacts</div>
					</div>
				</div>
			</div>

		</main>
	</div>
</body>
</html>
