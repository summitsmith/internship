<?php require_once 'constants/field-session-init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Add Comment - UMU Internship System</title>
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
				<h1 class="page-title"><span class="fa fa-pen-to-square"></span> Add Weekly Comment</h1>
				<p class="page-subtitle">Add a weekly comment for a student</p>
			</div>

			<div class="page-content-wrap">
				<div class="row">
					<div class="tabs" style="width:100%;">
						<ul class="nav nav-tabs nav-justified">
							<?php
								$sqlStudents = "SELECT `student_id`, `fname`, `lname` FROM `student` WHERE f_supervisor_id = '" . mysqli_real_escape_string($conn, $id) . "';";
								$resultStudents = mysqli_query($conn, $sqlStudents);
								while ($row = mysqli_fetch_array($resultStudents)) {
									$sName = $row['fname'] . " " . $row['lname'];
									$sReg  = $row['student_id'];
									echo "<li><a href=\"#\" onclick=\"myfunction('" . htmlspecialchars($sName, ENT_QUOTES) . "','" . htmlspecialchars($sReg, ENT_QUOTES) . "','" . htmlspecialchars($id, ENT_QUOTES) . "')\" data-toggle=\"tab\">" . htmlspecialchars($sName) . "</a></li>";
								}
							?>
						</ul>
					</div>
					<div class="col-md-12">
						<div class="panel-heading">
							<div class="alert alert-info push-down-20" id="headname" style="display:none"></div>
						</div>
						<div id="studentdisplay" style="width:100%;">
							<div class="col-md-12" id="instructions" style="display:block;">
								<div class="widget widget-info">
									<div class="widget-int">
										<span class="fa fa-hand-pointer"></span>
										<label class="widget-subtitle" style="padding-top:15px;font-size:22px;">
											Select a student above to add a comment
										</label>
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
	<script type='text/javascript' src='html/js/plugins/noty/jquery.noty.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/topCenter.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/topLeft.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/topRight.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/bottomRight.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/layouts/bottomCenter.js'></script>
	<script type='text/javascript' src='html/js/plugins/noty/themes/default.js'></script>
	<script type="text/javascript">
		function myfunction(name, regno, id) {
			document.getElementById('headname').style.display = "block";
			document.getElementById('headname').innerHTML = "<h5 class=\"pull-left panel-title\">" + name + " (" + regno + ")</h5>";
			if (document.getElementById('instructions')) {
				document.getElementById('instructions').style.display = "none";
			}
			$("#studentdisplay").load("oneshowcomment.php?regno=" + encodeURIComponent(regno) + "&id=" + encodeURIComponent(id));
		}
	</script>
</body>
</html>
