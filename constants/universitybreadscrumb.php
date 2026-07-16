<ul class="breadcrumb">
    <li><a href="viewlogbookactivities.php<?php echo "?id=".$id."";?>">Home</a></li>      
	<li><a href="viewlogbookactivities.php<?php echo "?id=".$id."";?>">View Logbook Activities</a></li>                    
	<li><a href="viewevaluation.php<?php echo "?id=".$id."";?>">Field Evaluation Results</a></li>                    
	<li><a href="enterreportmarks.php<?php echo "?id=".$id."";?>">Enter Report Marks</a></li>
	<li><a href="results.php<?php echo "?id=".$id."";?>">View Marks</a></li>

	<?php include 'constants/head.php'; 
	$id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
			$_SESSION["id"] = $id;	
	?> 
	<?php 
		include('dbconfig.php');
		$name = "";
		$sql = "SELECT `fname`, `lname` FROM `universitysupervisor` WHERE `univ_supervisor_id` = '".$id."'";
		$results = mysqli_query($conn, $sql);
		while($row = mysqli_fetch_array($results)){
			$name = $row['lname']." ".$row['fname'];			
		}
		
	?>

	<span class="pull-right"> Logged in As: 
		<label><?php echo htmlspecialchars($name);?></label> |
		<a href="" class="mb-control" data-box="#mb-signout">Log Out</a>
	</span>
</ul>

        
        <!-- MESSAGE BOX-->
        <div class="message-box animated fadeIn" data-sound="fail" id="mb-signout">
            <div class="mb-container">
                <div class="mb-middle">
                    <div class="mb-title"><span class="fa fa-sign-out"></span> Log <strong>Out</strong> ?</div>
                    <div class="mb-content">
                        <p>Are you sure you want to log out?</p>                    
                        <p>Press No if youwant to continue work. Press Yes to logout current user.</p>
                    </div>
                    <div class="mb-footer">
                        <div class="pull-right">
                            <a href="logout.php" class="btn btn-success btn-lg">Yes</a>
                            <button class="btn btn-default btn-lg mb-control-close">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MESSAGE BOX-->
