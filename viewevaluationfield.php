<?php require_once 'constants/field-session-init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>View Student Evaluation - UMU Internship System</title>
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
				<h1 class="page-title"><span class="fa fa-chart-line"></span> Evaluation Results</h1>
				<p class="page-subtitle">View submitted student evaluations</p>
			</div>

			<div class="page-content-wrap">
				<div class="row">
					<div class="col-md-2">
						<div class="panel panel-info">
							<div class="panel-heading">
								<h3 class="panel-title">Student Names</h3>
							</div>
							<div class="panel-body list-group list-group-contacts">
								<?php
									$safeId = mysqli_real_escape_string($conn, $id);
									$sqlStudents = "SELECT `student_id`, `fname`, `lname` FROM `student` WHERE f_supervisor_id = '$safeId';";
									$resultStudents = mysqli_query($conn, $sqlStudents);
									while ($row = mysqli_fetch_array($resultStudents)) {
										$sName = $row['fname'] . " " . $row['lname'];
										$sReg  = $row['student_id'];
										echo "<a class=\"list-group-item overme\" studentlinkid=\"" . htmlspecialchars($sReg) . "\" onclick=\"myFunction('" . htmlspecialchars($sName, ENT_QUOTES) . "','" . htmlspecialchars($sReg, ENT_QUOTES) . "')\" href=\"#\">";
										echo "    <div class=\"list-group-status status-offline\"></div>";
										echo "    <span class=\"contacts-title\">" . htmlspecialchars($sName) . "</span>";
										echo "    <p>" . htmlspecialchars($sReg) . "</p>";
										echo "</a>";
									}
								?>
							</div>
						</div>
					</div>
					<div class="col-md-10">
						<div class="panel panel-default" style="background-color:rgba(255,255,255,0.5);">
							<div class="panel-heading">
								<h3 class="panel-title" id="studentname"></h3>
							</div>
							<div class="panel-body" id="logbookdiv">
								<div class="col-md-12" id="instructions">
									<div class="widget widget-info">
										<div class="widget-int">
											<span class="fa fa-arrow-left"></span>
											<label class="widget-subtitle" style="padding-top:15px;font-size:22px;">
												Select a student on the left to view more
											</label>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
	</div>

	<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
	<script type="text/javascript">
		function myFunction(name, reg) {
			if (name.length > 0) {
				document.getElementById("studentname").innerHTML = "" + name + " - " + reg;
			}
			if (document.getElementById('instructions')) {
				document.getElementById('instructions').style.display = "none";
			}
		}

		$(document).ready(function () {
			$(".overme").click(function (e) {
				var x = $(this).attr("studentlinkid");
				$("#logbookdiv").load('loadstudentmarksuniversityview.php?id=' + encodeURIComponent(x));
			});
		});
	</script>
</body>
</html>
