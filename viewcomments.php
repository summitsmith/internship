<html>

<head>
<title>NEWENTRY</title>         

<?php include "inactivity.php";
	$id = isset($_GET['id']) ? trim($_GET['id']) : (isset($_SESSION['id']) ? trim($_SESSION['id']) : '');
	if ($id === '') {
		header("Location:index.php");
		exit;
	}
	$_SESSION["id"] = $id;
	include "constants/head.php";
	
	echo '<link rel="stylesheet" href="css/student-layout-bridge.css?v=20260515a"/>';
	
?>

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

<div class="page-content-wrap">
	<div class="col-md-12">
		<div class="tasks ui-sortable" id="tasks">
			<table class="table datatable_simple">
		        <thead style="opacity: 1; height: 0px;">
		            <tr role="row">
		            	<th class="sorting_disabled"></th>
		            	<th class="sorting_disabled"></th>
		            </tr>
		        </thead>
		        <tbody>

				    <!-- START PORTLET -->   
					<?php
						include('dbconfig.php');
						
						$sql = "SELECT `id`, `dateofentry`, `weeknumber`, `weekcomment`, `studentid`, `supervisorid` FROM `logbookcoments` WHERE `studentid` = '".$id."' ORDER BY dateofentry asc";
						$result = mysqli_query($conn, $sql);
						
						while($row = mysqli_fetch_array($result)){
							$weeknumber = $row['weeknumber'];
							$comment = $row['weekcomment'];
							$date = $row['dateofentry'];
							
							echo "<tr role=\"row\" class=\"odd\">";
							/*
							echo	"	<div class=\"row scRow\">";
							echo	"		<div class=\"col-md-12 scCol\">";

							echo	"			<div class=\"panel panel-info\" id=\"grid_block_5\">";
							echo	"				<div class=\"panel-heading\"> ";                                 
							echo	"					<h3 class=\"panel-title\">".$weeknumber."</h3>";
							echo	"					<h5 class=\"panel-title pull-right\"><span>Comment Made on: </span>".$date."</h5>";
							echo	"				</div>";
							echo	"				<div class=\"panel-body\">";
							echo	"					".$comment."";
							echo	"				</div>";
							echo	"			</div>";               

							echo	"		</div>";
							echo	"	</div>";*/
							echo "	<td>";
							echo "		<div class=\"panel-body panel-body-image\">";
							echo "			<a href=\"#\" class=\"panel-body-inform\">";
                            echo "				<span class=\"glyphicon glyphicon-saved\"></span>";
                            echo "			</a>";        
                            echo "			Comment";        
                            echo "		</div>";        
							echo "	</td>";
							echo "	<td>";
							echo 	"	<div class=\"task-item task-info\">";                                    
							echo 	"   	<div class=\"task-text ui-sortable-handle\">$comment</div>";
							echo 	"       <div class=\"task-footer\">";
							echo 	"       	<div class=\"pull-left\"><span class=\"fa fa-clock-o\"></span> $weeknumber</div>";
							echo 	"       	<div class=\"pull-right\">";
							echo 	"				<span class=\"fa fa-clock-o\"></span> Comment Made on: $date"; 
							echo	"			</div>";
							echo 	"       </div>";                                    
							echo 	"   </div>";
							echo "	</td>";
							echo "</tr>";
						}
						
					?>
				    <!-- END PORTLET -->
				    
		        </tbody>
		    </table>
		</div>
	</div>
</div>
</div>
</div>
		

        <!-- MESSAGE BOX-->
        <div class="message-box animated fadeIn" data-sound="alert" id="mb-signout">
            <div class="mb-container">
                <div class="mb-middle">
                    <div class="mb-title"><span class="fa fa-sign-out"></span> Log <strong>Out</strong> ?</div>
                    <div class="mb-content">
                        <p>Are you sure you want to log out?</p>                    
                        <p>Press No if youwant to continue work. Press Yes to logout current user.</p>
                    </div>
                    <div class="mb-footer">
                        <div class="pull-right">
                            <a href="index.php" class="btn btn-success btn-lg">Yes</a>
                            <button class="btn btn-default btn-lg mb-control-close">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MESSAGE BOX-->

        <!-- START PRELOADS -->
        <audio id="audio-alert" src="audio/alert.mp3" preload="auto"></audio>
        <audio id="audio-fail" src="audio/fail.mp3" preload="auto"></audio>
        <!-- END PRELOADS -->                       
        
    <!-- START SCRIPTS -->
        <!-- START PLUGINS -->
        <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>        
        <!-- END PLUGINS -->                

        <!-- THIS PAGE PLUGINS -->
        <script type='text/javascript' src='html/js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="html/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        
        <script type="text/javascript" src="html/js/plugins/datatables/jquery.dataTables.min.js"></script>    
        <!-- END PAGE PLUGINS -->

        <!-- START TEMPLATE -->
        <script type="text/javascript" src="html/js/settings.js"></script>
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->                  

</body>

</html>