<html>

<head>

<?php require_once 'constants/field-session-init.php'; ?>

<?php include "constants/head.php"; ?>

</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebarfield.php"; ?>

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
		
		<!-- START WIDGETS -->                    
		<div class="row">
			
			<div class="col-md-3">
				
				<!-- START WIDGET MESSAGES -->
				<div class="widget widget-default widget-item-icon" onclick="location.href='pre-viewentry.php';">
					<div class="widget-item-left">
						<span class="fa fa-book"></span>
					</div>                             
					<div class="widget-data">
						<div class="widget-int num-count"></div>
						<div class="widget-title">view student</div>
						<div class="widget-subtitle">logbook</div>
					</div>   
				</div>                            
				<!-- END WIDGET MESSAGES -->
				
			</div>
			<div class="col-md-3">
				
				<!-- START WIDGET REGISTRED -->
				<div class="widget widget-default widget-item-icon" onclick="location.href='pages-address-book.html';">
					<div class="widget-item-left">
						<span class="fa fa-user"></span>
					</div>
					<div class="widget-data">
						<div class="widget-int num-count"></div>
						<div class="widget-title">Add </div>
						<div class="widget-subtitle">comments to logbook</div>
					</div>                          
				</div>                            
				<!-- END WIDGET REGISTRED -->
				
			</div>
			<div class="col-md-3">
				
				<!-- START WIDGET CLOCK -->
				<div class="widget widget-danger widget-padding-sm">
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