<html>

<head>
	<?php include "inactivity.php"?>
	<?php
	$id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
	if ($id === '') {
		header("Location:index.php");
		exit;
	}
	$_SESSION["id"] = $id;
	?>

<?php include "constants/head.php"; ?>
<link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>

<!-- <script type="text/javascript" src="ajax.js"></script> -->
</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar-modern.php"; ?>

</div>

<div class="page-content">
		<?php include "constants/header-modern.php"; ?>
	<!-- START BREADCRUMB -->
		<?php include('constants/studentbreadscrumb.php');?>
	<!-- END BREADCRUMB -->   
	
	                
	<!-- PAGE CONTENT WRAPPER -->
	<div class="page-content-wrap">
		<div class="dashboard-hero">
			<h2>Student Dashboard</h2>
		</div>
		
		<!-- START WIDGETS -->                    
		<div class="row">
			<div class="col-md-3">
				
				<!-- START WIDGET MESSAGES -->
				<div class="widget widget-info widget-item-icon stat-card" onclick="location.href='#'=<?php echo $id;?>';">
					<div class="widget-item-left">
						<span class="fa fa-book"></span>
					</div>                             
					<div class="widget-data">
						<?php 
							include('dbconfig.php');
							$sql = "SELECT COUNT(student_id) AS num FROM logbook WHERE student_id = '".$id."'";
							
							$result = mysqli_query($conn,$sql);
							while($row = mysqli_fetch_array($result)){
								$num = $row['num'];
								$percentage = round((($num)/72)*100, 1);
								echo	"<div class=\"widget-int num-count\">".$percentage." %</div>";
							}
						?>
						
						<div class="widget-title">Complete</div>
						<div class="widget-subtitle"> Logbook Progress</div>
					</div>     
				</div>                            
				<!-- END WIDGET MESSAGES -->
				
			</div>
			<div class="col-md-3">
				
				<!-- START WIDGET MESSAGES -->
				<div class="widget widget-info widget-item-icon stat-card" onclick="location.href='#'=<?php echo $id;?>'">
					<div class="widget-item-left">
						<span class="fa fa-book"></span>
					</div>                             
					<div class="widget-data">
						<?php
							include('dbconfig.php');
							$sql = "SELECT COUNT(student_id) AS num FROM logbook WHERE student_id = '".$id."'";
							
							$result = mysqli_query($conn, $sql);
							while($row = mysqli_fetch_array($result)){
								$num = 72 - $row['num'];								
								echo	"<div class=\"widget-int num-count\">".$num."</div>";
							}
						?>
						<div class="widget-title">Activities</div>
						<div class="widget-subtitle">Remaining to be Filled </div>
					</div>   
				</div>                            
				<!-- END WIDGET MESSAGES -->
				
			</div>
			<div class="col-md-3">
				
				<!-- START WIDGET REGISTRED -->
				<div class="widget widget-info widget-item-icon stat-card" onclick="location.href='#'=<?php echo $id?>';">
					<div class="widget-item-left">
						<span class="fa fa-user"></span>
					</div>
					<div class="widget-data">
						<?php
							include('dbconfig.php');
							$sql = "SELECT COUNT(studentid) as num FROM logbookcoments WHERE studentid = '".$id."'";
							
							$result = mysqli_query($conn, $sql);
							while($row = mysqli_fetch_array($result)){
								$num = $row['num'];
								echo 	"<div class=\"widget-int num-count\">".$num."</div>";
							}
							
						?>
						<div class="widget-title">Comments</div>
						<div class="widget-subtitle">From Your Field Supervisor</div>
					</div>                          
				</div>                            
				<!-- END WIDGET REGISTRED -->
				
			</div>
			<div class="col-md-3">
				
				<!-- START WIDGET CLOCK -->
				<div class="widget widget-danger widget-padding-sm stat-card">
					<div class="widget-big-int plugin-clock">00:00</div>                            
					<div class="widget-subtitle plugin-date">Loading...</div>
					                         
					<div class="widget-buttons widget-c3">
						<div class="col">
							<a href="#"><span class="fa fa-clock"></span></a>
						</div>
						<div class="col">
							<a href="#"><span class="fa fa-bell"></span></a>
						</div>
						<div class="col">
							<a href="#"><span class="fa fa-calendar"></span></a>
						</div>
					</div>                            
				</div>                        
				<!-- END WIDGET CLOCK -->
				
			</div>
	        <div class="col-md-3">                  
	            <a class="tile tile-info stat-card">
	            	
	            	<?php
	            		include('dbconfig.php');
	            		$safeStudentId = mysqli_real_escape_string($conn, $id);
	            		$refColumn = "reference";
	            		$checkRef = mysqli_query($conn, "SHOW COLUMNS FROM `mark` LIKE 'reference'");
	            		if (!$checkRef || mysqli_num_rows($checkRef) === 0) {
	            			$checkRefs = mysqli_query($conn, "SHOW COLUMNS FROM `mark` LIKE 'references'");
	            			if ($checkRefs && mysqli_num_rows($checkRefs) > 0) {
	            				$refColumn = "references";
	            			}
	            		}
	            		$sql2 = "SELECT `answer1`,`answer2`,`answer3`,`answer4`,`answer5`,`answer6`,`answer7`,`answer8`,`answer9`,`answer10`,`answer11`,`answer12`,`answer13`,`answer14`,`chapter1`,`chapter2`,`chapter3`,`chapter4`,`".$refColumn."` AS report_reference,`others` FROM `mark` WHERE `student_id` = '".$safeStudentId."' LIMIT 1";
	            		$result2 = mysqli_query($conn,$sql2);
	            		if(mysqli_num_rows($result2)>0){
		            		while($row = mysqli_fetch_array($result2)) {
		            			$fieldassess = round((($row['answer1']+$row['answer2']+$row['answer3']+$row['answer4']+
		            					$row['answer5']+$row['answer6']+$row['answer7']+$row['answer8']+
		            					$row['answer9']+$row['answer10']+$row['answer11']+$row['answer12']+
		            					$row['answer13']+$row['answer14'])/70)*50, 0);

		            			$report = $row['chapter1']+$row['chapter2']+
		            					$row['chapter3']+$row['chapter4']+$row['report_reference']+$row['others'];
		            			$marks = $fieldassess+$report;
		            			
		            			if(strlen($marks)>0){
		            				echo "".$marks." %";
		                			echo "<p>Current Internship Score</p> ";
		            			}
		            			if(strlen($marks)<=0){		            				            				
		            				echo "<p>No Marks Available Now</p>";
		            			}
		            			break;
		            		}
		            	}
		            	else if(mysqli_num_rows($result2)<=0){
		            		echo "Sorry";
		            		echo "<p>No Marks Available Now</p>";
		            	}
	            	?>   
	            </a>
		    </div>
		</div>
		<!-- END WIDGETS -->    
	</div>
	<!-- END PAGE CONTENT WRAPPER -->  
</div>
</div>

<?php include "constants/page-scripts.php"; ?>
</body>


</html>
