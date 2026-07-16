<?php 
	
	require 'dbconfig.php';
	include 'functions.php';
	
	$user_id = 1;
	
	$fname = fname_from_id($user_id);
	$lname = lname_from_id($user_id);
	$regno = regno_from_id($user_id);
	
	
	
	$marks = ( " SELECT * FROM `marks` WHERE `student_id` = '1' " );
	
	
	
	$get_marks = mysql_query($marks);
	
	
	while( $display_marks = mysql_fetch_assoc($get_marks) ){
		$marks =  $display_marks["marks"]." " ;
		
		$display_supervisor_by =  $display_marks["uni_supervisor_id"];
		
		$fname = fname_from_id($display_supervisor_by)." ";
		$lname = lname_from_id($display_supervisor_by)."<br>";
		
		
		
		
		$passmark = 50;
		//$marks = 1;
		
		
		if($marks > $passmark ){
			
			$color = ' #00FF00';
			
			}else if ($marks < $passmark){
			$color = '#FF0000';
			
			}else if($marks == $passmark){
			
			$color = ' #00FF00';
		}
	}
	
?>


<html>
	
	<head>
		
		<?php include "constants/head.php"; ?>
		
	</head>
	
	<link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
	<script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
	
	<body>
		
		<div class="page-container">
			
			<div class="page-sidebar">
				
				<?php include "constants/sidebar.php"; ?>
				
			</div>
			
			<div class="page-content">
				<?php include "constants/topbar.php"; ?>
				
				
				
				
				<div class="row">
				<div class="col-md-2"></div>
				
				<div class="col-md-8">
					
					
					<div style="display:inline;">
					<br>
					<div style="display:inline;">
						<input class="knob" data-thickness=".3" data-skin="tron" data-width="500" data-min="0" data-max="100"data-displayPrevious=true data-angleOffset=-90 data-angleArc=360 data-fgColor="<?php echo $color; ?>" value="<?php echo $marks; ?>">
					</div> 
					
					
				</div>
					</div>
				
				<div class="col-md-2"></div>
				
				
				
				<div>
				
				
				
				
				
			</div>
			
			
			
			
			
			
		</div>
		
		<?php include "constants/page-scripts.php"; ?>
	</body>
	
	<?php include 'constants/marks.js'; ?>
</html>