<?php require_once 'constants/uni-session-init.php'; ?>


<html>

<head>

	<?php include "constants/head.php"; ?>
	<link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>

	<script type="text/javascript">
		function myfunction(name, regno){
			document.getElementById('headname').innerHTML = name+" ("+regno+")";
			
			if(document.getElementById('instructions').style.display === "block"){
				document.getElementById('instructions').style.display = "none";
			}
			$("#studentdisplay").load("one.php?regno="+regno+"");
		}
	</script>
</head>

<body>

<div class="page-container">

<div class="page-sidebar">

<?php include "constants/sidebar-modern.php"; ?>

</div>

<div class="page-content">
		<?php include "constants/header-modern.php"; ?>
	<!-- START BREADCRUMB -->
		<?php include('constants/universitybreadscrumb.php');?>
	<!-- END BREADCRUMB -->   
		                
	<!-- PAGE CONTENT WRAPPER -->
	<div class="page-content-wrap"> 
		<div class="row">
			<div class="col-md-12">
				<div class="alert alert-info">
					<strong>Guide:</strong> Select a student to view weekly activities and related logbook entries.
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-2">
				<div class="panel panel-info">
		            <div class="panel-heading">
		                <h3 class="panel-title">                              
		                Student Names</h3> 	                
		            </div>
		            <div class="panel-body list-group">

		            	<?php
		            		include('dbconfig.php');

		            		$sql = "SELECT `student_id`, `fname`, `lname`, `univ_supervisor_id` FROM `student` WHERE univ_supervisor_id = '".$id."';";
		            		$result = mysqli_query($conn,$sql);
                            $hasStudents = false;

		            		while($row = mysqli_fetch_array($result)){
                                $hasStudents = true;
		            			$name = $row['fname']." ".$row['lname'];
		            			$reg = $row['student_id'];

					            echo	"<a class=\"list-group-item\" onclick=\"myfunction('".$name."','".$reg."')\" href=\"#\"> ";
								echo	"	<p><strong class=\"\">".$name."</strong>";
								echo	"	</p>     ";                             
								echo	"</a>";
		            		}
                            if(!$hasStudents){
                                echo "<div class=\"alert alert-warning\">No students are currently assigned to you. Contact admin for allocation.</div>";
                            }
		            	?>
		                
		            </div>                            
		        </div> 		
			</div>

			<div class="col-md-10">
	            <div class="panel-heading" style="">
	                <h5 class="pull-right panel-title" id="headname"></h5>   	                
	            </div>
	            <div id="studentdisplay" style=\"width:100%;\">
	            	<div class="col-md-8" id="instructions" style="display: block;">
	   					<div class="widget widget-default">
       						<div class="widget-int"><span class="glyphicon glyphicon-circle-arrow-left"></span>
       							<lable class="widget-subtitle" style="padding-top: 15px; font-size: 22px;"> 
       								Select a Student on the Left to View More
       							</label>
       						</div>
	   					</div>
					</div>
	            </div>  	
			</div>
		</div>
	</div>
	<!-- END PAGE CONTENT WRAPPER -->    
	
</div>

</div>
        

        <!-- START PRELOADS -->
        <audio id="audio-alert" src="" preload="auto"></audio>
        <audio id="audio-fail" src="" preload="auto"></audio>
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
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-datepicker.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-timepicker.min.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-colorpicker.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-file-input.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
        <script type="text/javascript" src="html/js/plugins/tagsinput/jquery.tagsinput.min.js"></script>

        <script type="text/javascript" src="html/js/plugins/codemirror/codemirror.js"></script>        
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/htmlmixed/htmlmixed.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/xml/xml.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/javascript/javascript.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/css/css.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/clike/clike.js"></script>
        <script type='text/javascript' src="html/js/plugins/codemirror/mode/php/php.js"></script>    

        <script type="text/javascript" src="html/js/plugins/summernote/summernote.js"></script>
        <!-- END PAGE PLUGINS -->
        
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>  
</body>

</html>
