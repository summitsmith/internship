<?php require_once 'constants/field-session-init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Student Contacts - UMU Internship System</title>
	<link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
	<link rel="stylesheet" href="css/modern-design.css?v=20260515a"/>
	<link rel="stylesheet" href="css/field-supervisor-layout-bridge.css?v=20260519a"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"/>
</head>
<body>
	<div class="main-container">
		<?php include('constants/header-modern.php'); ?>
		<?php include('constants/sidebar-modern.php'); ?>
		<main class="main-content">
			<div class="page-header">
				<h1 class="page-title"><span class="fa fa-users"></span> Student Contacts</h1>
				<p class="page-subtitle">Contact details for your assigned students</p>
			</div>

			<div class="page-content-wrap">
				<div class="row student-contacts-grid">
					<?php
						$safeId = mysqli_real_escape_string($conn, $id);
						$sqlStudents = "SELECT * FROM student WHERE f_supervisor_id = '$safeId'";
						$resultStudents = mysqli_query($conn, $sqlStudents);

						if ($resultStudents && mysqli_num_rows($resultStudents) > 0) {
							while ($row = mysqli_fetch_array($resultStudents)) {
							$sName    = $row['lname'] . " " . $row['fname'];
							$sCourse  = $row['course'];
							$sTel     = $row['tel'];
							$sEmail   = $row['email'];
							echo "<div class=\"student-contact-col\">";
							echo "<!-- CONTACT ITEM -->";
							echo "<div class=\"panel panel-default student-contact-card\">";
							echo "    <div class=\"panel-body profile\">";
							echo "        <div class=\"profile-data\">";
							echo "            <div class=\"profile-data-name\">" . htmlspecialchars($sName) . "</div>";
							echo "            <div class=\"profile-data-title\">Student</div>";
							echo "        </div>";
							echo "    </div>";
							echo "    <div class=\"panel-body list-group list-group-contacts student-contact-list\">";
							echo "        <div class=\"list-group-item contact-meta-item\">";
							echo "            <div class=\"list-group-status status-online\"></div>";
							echo "            <span class=\"contacts-title\">Course | Program</span>";
							echo "            <p>" . htmlspecialchars($sCourse) . "</p>";
							echo "        </div>";
							echo "        <div class=\"list-group-item contact-meta-item\">";
							echo "            <div class=\"list-group-status status-offline\"></div>";
							echo "            <span class=\"contacts-title\">Telephone | Mobile No</span>";
							echo "            <p>" . htmlspecialchars($sTel) . "</p>";
							echo "        </div>";
							echo "        <div class=\"list-group-item contact-meta-item\">";
							echo "            <div class=\"list-group-status status-away\"></div>";
							echo "            <span class=\"contacts-title\">E-mail Address</span>";
							echo "            <p>" . htmlspecialchars($sEmail) . "</p>";
							echo "        </div>";
							echo "    </div>";
							echo "</div>";
							echo "<!-- END CONTACT ITEM -->";
							echo "</div>";
							}
						} else {
							echo "<div class=\"student-contact-empty\">No students are currently assigned to you.</div>";
						}
					?>
				</div>
			</div>
		</main>
	</div>

	<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
	<script type="text/javascript" src="html/js/plugins.js"></script>
	<script type="text/javascript" src="html/js/actions.js"></script>
</body>
</html>
