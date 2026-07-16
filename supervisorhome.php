<html>

<head>
<?php require_once 'constants/field-session-init.php'; ?>

<?php include "constants/head.php"; ?>


<script type="text/javascript" src="ajax.js"></script>
</head>

<body>

	<div class="page-container">

		<div class="page-sidebar">
			<?php include "constants/sidebar.php"; ?>
		</div>

		<div class="page-content">
		<?php include "constants/topbar.php"; ?>
				
			<!-- START BREADCRUMB -->
			<ul class="breadcrumb">
				<li><a href="#">Home</a></li>                    
				<li class="active">Dashboard</li>
			</ul>
			<!-- END BREADCRUMB -->   
			
							
			<!-- PAGE CONTENT WRAPPER -->
			<div class="page-content-wrap">
				<div class="dashboard-hero">
					<h2>Field Supervisor Dashboard</h2>
				</div>
				
				<!-- START WIDGETS -->                    
				<div class="row">
					<div class="col-md-3">
						
						<!-- START WIDGET MESSAGES -->
						<div class="widget widget-default widget-item-icon stat-card" onclick="location.href='#';">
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
						<div class="widget-subtitle"> in the students Logbook </div>
					</div>     
				</div>                                              
						<!-- END WIDGET MESSAGES -->
						
					</div>
					<div class="col-md-3">
						
						<!-- START WIDGET MESSAGES -->
						<div class="widget widget-default widget-item-icon stat-card" onclick="location.href='#'=<?php echo $id;?>';">
							<div class="widget-item-left">
								<span class="fa fa-book"></span>
							</div>                             
							<div class="widget-data">

								<div class="widget-int num-count"> Days</div>
								<div class="widget-title"> left to </div>
								<div class="widget-subtitle">end internship</div>
							</div>   
						</div>                            
						<!-- END WIDGET MESSAGES -->
						
					</div>
					<div class="col-md-3">
						
						<!-- START WIDGET REGISTRED -->
						<div class="widget widget-default widget-item-icon stat-card" onclick="location.href='#';">
							<div class="widget-item-left">
								<span class="fa fa-user"></span>
							</div>
							<div class="widget-data">
								<div class="widget-int num-count">1 </div>
								<div class="widget-title">student under your </div>
								<div class="widget-subtitle">supervision</div>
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
									<a href="#"><span class="fa fa-clock-o"></span></a>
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
				</div>
				<!-- END WIDGETS -->                    
				
				
			</div>
			<!-- END PAGE CONTENT WRAPPER -->    
			
			
	</div>


	</div>

	<?php include "constants/page-scripts.php"; ?>
</body>


</html>