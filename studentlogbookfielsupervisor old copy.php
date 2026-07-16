<html>

<head>

<?php include "constants/head.php"; ?>

 <?Php


			include "inactivity.php";
			if(!isset($_SESSION['id'])){
				header("Location:index.php");
			}
			$id = $_GET['id'];
			$_SESSION["id"] = $id;

			if(strlen($id)<0){
				header("Location:index.php");
			}
		
		?>




<script>
	function myFunction(name){	
		$(document).ready(function(){
			$(".overme").click(function(e){
				var x = $(this).attr("studentlinkid");
				$("#logbookdiv").load('loadstudentlogbook.php?id='+x);
			});
		});
		
		if(name.length > 0){
			document.getElementById("studentname").innerHTML = ""+name;
		}
	}
	window.onload = myFunction;
</script>


<script>
/*
	function load_js(){
		var head = document.getElementsByTagName('head')[0];
		
		var script4 =  document.createElement('script4');
		script4.type = 'text/javascript';
		script4.src = 'js/plugins.js';
		
		var script5 =  document.createElement('script5');
		script5.type = 'text/javascript';
		script5.src = 'js/actions.js';
		
		var script6 =  document.createElement('script6');
		script6.type = 'text/javascript';
		script6.src = 'js/demo_dashboard.js';
		
		head.appendChild(script4);
		head.appendChild(script5);
		head.appendChild(script6);
	}
	load_js();
	*/
</script>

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
					<li class="active">Student Logbook</li>
				</ul>
				<!-- END BREADCRUMB -->   
				
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                
                    <div class="row">
                        <div class="col-md-12">
                            
                            <!-- START DATATABLE EXPORT -->
                            <div class="panel panel-default">
                                <div class="panel-heading"> 
                                    <h3 class="panel-title" id="studentname"></h3>
                                    <div class="" style="float:center; text-align:center;padding-left:500px">                                        
                                        <div class="col-md-6">                                        
											
											<a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle">Click to Choose Student <span class="caret"></span></a>
											<ul class="dropdown-menu pull-right" role="menu">
												<li role="presentation" class="dropdown-header">Student Names</li>
												                                               
											
                                            <!--<select class="form-control select" id="namesection" onchange="myFunction()">-->
                                                
												<?php
													include('dbconfig.php');
													$sql = "SELECT * FROM student WHERE f_supervisor_id = '".$id."'";
													$result = mysqli_query($conn, $sql);
													
													$name ="";
													$student_id ="";
													$num = 0; 
													
													while($row = mysqli_fetch_array($result)){
														$num++;
														$idzz = $num."";
														$name = "".$row['fname']." ".$row['lname'];
														$student_id = $row['student_id'];
														//echo "<option value=\"".$name."\">".$name."</option>";
														echo "<li><a class=\"overme\" studentlinkid=\"".$student_id."\" onclick=\"myFunction('".$name."')\" href=\"#\">".$name."</a></li>";
													}
												?>
												</ul>
                                            <!--</select>-->
                                        </div>
										
									</div>
                                    <div class="btn-group pull-right">
                                        <button class="btn btn-info dropdown-toggle"  onclick="myFunction()"><i class="fa fa-bars"></i> Enter Weekly Comment</button>
                                       
                                    </div>                                    
                                    
                                </div>
									<div class="panel-body" id="logbookdiv">	        
										<!-- START JUSTIFIED TABS 
										<div class="panel panel-default tabs">
											<ul class="nav nav-tabs nav-justified">
												
												<?php
													include('dbconfig.php');
													$sql = "SELECT * FROM student WHERE f_supervisor_id = '".$id."'";
													$result = mysqli_query($conn, $sql);
													
													$name ="";
													$student_id ="";
													
													while($row = mysqli_fetch_array($result)){
														$name = "".$row['fname']." ".$row['lname'];
														$student_id = $row['student_id'];
														
														echo	"<li class=\"\"><a href=\"#".$student_id."\" data-toggle=\"tab\">".$name."</a></li>";
													}
												?>
											</ul>
											<div class="panel-body tab-content">
													<?php
														
															include('dbconfig.php');
															
															$sql = "SELECT `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id` = '".$student_id."' GROUP BY `dateofactivity`;";
															$result = mysqli_query($conn, $sql);
															
															
															echo	"<div class=\"tab-pane active\" id=\"".$student_id."\">";
															echo	"<table id=\"customers2\" class=\"table datatable\">";
														
															echo	" <thead>";
															echo	"     <tr>";
															echo	"      <th>Week Number</th>";
															echo	"        <th>Date</th>";
															echo	"       <th>Activity</th>";
															echo	"    </tr>";
															echo	" </thead>";
															echo	" <tbody>";										
															
															while($row = mysqli_fetch_array($result)){
																$dateofactivity = $row['dateofactivity'];
																$weeknumber = $row['weeknumber'];
																$activity = $row['activities'];
																
																echo	"<tr>";
																echo	"	<td style=\"width:100px\">".$weeknumber."</td>";
																echo	"	<td style=\"width:150px\">".$dateofactivity."</td>";
																echo	"	<td>".$activity."</td>";
																echo	"</tr>";
															}	
														echo	"	</tbody>";
														echo	"</table>  ";
														
														echo	"</div>";
													?>
													
												<div class="tab-pane" id="tab9">
													<p>Donec tristique eu sem et aliquam. Proin sodales elementum urna et euismod. Quisque nisl nisl, venenatis eget dignissim et, adipiscing eu tellus. Sed nulla massa, luctus id orci sed, elementum consequat est. Proin dictum odio quis diam gravida facilisis. Sed pharetra dolor a tempor tristique. Sed semper sed urna ac dignissim. Aenean fermentum leo at posuere mattis. Etiam vitae quam in magna viverra dictum. Curabitur feugiat ligula in dui luctus, sed aliquet neque posuere.</p>
												</div>
												<div class="tab-pane" id="tab10">
													<p>Vestibulum cursus augue sed leo tempor, at aliquam orci dictum. Sed mattis metus id velit aliquet, et interdum nulla porta. Etiam euismod pellentesque purus, in fermentum eros venenatis ut. Praesent vitae nibh ac augue gravida lacinia non a ipsum. Aenean vestibulum eu turpis eu posuere. Sed eget lacus lacinia, mollis urna et, interdum dui. Donec sed diam ut metus imperdiet malesuada. Maecenas tincidunt ultricies ipsum, lobortis pretium dolor sodales ut. Donec nec fringilla nulla. In mattis sapien lorem, nec tincidunt elit scelerisque tempus.</p>
												</div>                        
											</div>
										</div>                                         
										<!-- END JUSTIFIED TABS -->                      
											<?php
											/*
												include('dbconfig.php');
												
												$sql = "SELECT `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id` = '".$id."' GROUP BY `dateofactivity`;";
												$result = mysqli_query($conn, $sql);
												
												echo	"<table id=\"customers2\" class=\"table datatable\">";
											
												echo	" <thead>";
												echo	"     <tr>";
												echo	"      <th>Week Number</th>";
												echo	"        <th>Date</th>";
												echo	"       <th>Activity</th>";
												echo	"    </tr>";
												echo	" </thead>";
												echo	" <tbody>";										
												
												while($row = mysqli_fetch_array($result)){
													$dateofactivity = $row['dateofactivity'];
													$weeknumber = $row['weeknumber'];
													$activity = $row['activities'];
													
													echo	"<tr>";
													echo	"	<td style=\"width:100px\">".$weeknumber."</td>";
													echo	"	<td style=\"width:150px\">".$dateofactivity."</td>";
													echo	"	<td>".$activity."</td>";
													echo	"</tr>";
												}	
											echo	"	</tbody>";
											echo	"</table>  ";
											*/
										?>
                                    
                                </div>
                            </div>
                            <!-- END DATATABLE EXPORT -->                            
                            

                        </div>
                    </div>

                </div>         
                <!-- END PAGE CONTENT WRAPPER -->


</div>

<?php //include "constants/page-scripts.php"; ?>

		
     <!--   <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>-->
	 <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>
		
		
        <!-- START THIS PAGE PLUGINS-->        
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>        
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        <script type="text/javascript" src="js/plugins/scrolltotop/scrolltopcontrol.js"></script>
        
        <script type="text/javascript" src="js/plugins/morris/raphael-min.js"></script>
        <script type="text/javascript" src="js/plugins/morris/morris.min.js"></script>       
        <script type="text/javascript" src="js/plugins/rickshaw/d3.v3.js"></script>
        <script type="text/javascript" src="js/plugins/rickshaw/rickshaw.min.js"></script>
        <script type='text/javascript' src='js/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js'></script>
        <script type='text/javascript' src='js/plugins/jvectormap/jquery-jvectormap-world-mill-en.js'></script>                
        <script type='text/javascript' src='js/plugins/bootstrap/bootstrap-datepicker.js'></script>                
        <script type="text/javascript" src="js/plugins/owl/owl.carousel.min.js"></script>                 
        
        <script type="text/javascript" src="js/plugins/moment.min.js"></script>
        <script type="text/javascript" src="js/plugins/daterangepicker/daterangepicker.js"></script>
        <!-- END THIS PAGE PLUGINS-->        
		
		
        <script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>
		
		
        <!-- START THIS PAGE PLUGINS-->        

</body>


</html>