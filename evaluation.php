<?php require_once 'constants/field-session-init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Student Evaluation - UMU Internship System</title>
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
				<h1 class="page-title"><span class="fa fa-square-check"></span> Evaluate Student</h1>
				<p class="page-subtitle">Evaluate student performance</p>
			</div>

			<div class="page-content-wrap">
				<div class="row">
					<div class="col-md-12">
						<div class="alert alert-info">
							Guide: Select a student name below, complete all required ratings, then click <strong>Submit | Save Evaluation</strong>.
						</div>
					</div>
				</div>

				<div class="row">
					<div class="tabs" style="width:100%;">
						<ul class="nav nav-tabs nav-justified">
							<?php
								$safeId = mysqli_real_escape_string($conn, $id);
								$sqlStudents = "SELECT `student_id`, `fname`, `lname` FROM `student` WHERE `f_supervisor_id` = '$safeId' ORDER BY `fname`,`lname`";
								$resultStudents = mysqli_query($conn, $sqlStudents);
								if ($resultStudents) {
									while ($row = mysqli_fetch_assoc($resultStudents)) {
										$sName = $row['fname'] . " " . $row['lname'];
										$sReg  = $row['student_id'];
										echo "<li><a class=\"overme\" studentlinkid=\"" . htmlspecialchars($sReg) . "\" href=\"#\" onclick=\"myFunction('" . htmlspecialchars($sName, ENT_QUOTES) . "','" . htmlspecialchars($sReg, ENT_QUOTES) . "')\" data-toggle=\"tab\">" . htmlspecialchars($sName) . "</a></li>";
									}
								}
							?>
						</ul>
					</div>

					<div class="col-md-12">
						<div class="panel-heading">
							<div class="alert alert-info push-down-20" id="headname" style="display:none"></div>
						</div>
						<input id="namefield" type="hidden" name="studentnamehere" />
						<div id="studentdisplay" style="width:100%;">
							<div class="col-md-12" id="instructions" style="display:block;">
								<?php
									if ($resultStudents && mysqli_num_rows($resultStudents) > 0) {
										echo "<div class=\"widget widget-info\">";
										echo "    <div class=\"widget-int\"><span class=\"fa fa-hand-pointer\"></span>";
										echo "        <label class=\"widget-subtitle\" style=\"padding-top:15px;font-size:22px;\">Click a student name above to evaluate.</label>";
										echo "    </div>";
										echo "</div>";
									} else {
										echo "<div class=\"widget widget-danger\">";
										echo "    <div class=\"widget-int\"><span class=\"fa fa-triangle-exclamation\"></span>";
										echo "        <label class=\"widget-subtitle\" style=\"padding-top:15px;font-size:22px;\">No students are currently assigned to you for evaluation.</label>";
										echo "    </div>";
										echo "</div>";
									}
								?>
							</div>
						</div>
					</div>
				</div>

				<div class="timeline timeline-right" id="loadEvaluation" style="margin-left:5px;margin-right:10px;"></div>
			</div>
		</main>
	</div>

	<script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/smartwizard/jquery.smartWizard-2.0.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/summernote/summernote.js"></script>
	<script type='text/javascript' src='html/js/plugins/noty/jquery.noty.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/topCenter.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/topLeft.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/topRight.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/bottomRight.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/bottomCenter.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/themes/default.js'></script>
	<script type="text/javascript" src="html/js/plugins.js"></script>
	<script type="text/javascript" src="html/js/actions.js"></script>
	<script type="text/javascript">
		function myFunction(name, reg) {
			var lecturerid = "<?php echo htmlspecialchars($id); ?>";
			var instructions = document.getElementById('instructions');
			if (instructions) {
				instructions.style.display = "none";
			}
			var link = "loadevaluation.php?id=" + encodeURIComponent(lecturerid) + "&reg=" + encodeURIComponent(reg) + "&name=" + encodeURIComponent(name);
			$("#loadEvaluation").load(link);
			if (name.length > 0) {
				document.getElementById("namefield").value = reg;
			}
		}
	</script>
</body>
</html>
