<html>

<head>
<title>NEWENTRY</title>         

<?php include "constants/head.php"; 
	
	$id = $_GET['id'];
	$_SESSION["id"] = $id;
	
?>

<script>
	function myFunction(name, studentid, supervisorid){	
		//var x = "";
		$(document).ready(function(){
			$(".overmecomments").click(function(e){
				var x = $(this).attr("studentlinkid2");
				//alert("hey");
				
		//	$("#testingdiv").load('loadlogbookweeks.php?id='+x+'&suid='+supervisorid);
			});
		});
		
		if(name.length > 0){
			document.getElementById("namehere").innerHTML = ""+name;
			document.getElementById("studentidhere").value = ""+studentid;
		}
	}
	window.onload = myFunction;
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
			<li class="active">Weekly Comment</li>
		</ul>
		<!-- END BREADCRUMB -->   

<div class="page-content-wrap">

						<div class="row">
						
						<div class="col-md-3"></div>

						<div class="col-md-6">
							<form class="form-horizontal" action="addnewcomment.php?id=<?php echo $id;?>" method="POST">
								<div class="panel panel-default">
									<div class="panel-heading">
										<h3 class="panel-title"><strong><align="center">Weekly Comment</strong></center> </h3>
									</div>
									<div class="col-md-12">
										<div class="col-md-12 row" style="padding-top:10px;">
										</div>
										<div class="row">	
											<div class="form-group">                                        
												<label class="col-md-3 control-label">Student Name</label>
												<div class="col-md-9">
													<div class="input-group">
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
																			echo "<li><a class=\"overmecomments\" studentlinkid2=\"".$student_id."\" onclick=\"myFunction('".$name."','".$student_id."','".$id."')\" href=\"#\">".$name."</a></li>";
																		}
																	?>
																</ul>                                           
													</div>
													<span class="help-block" id="namehere" >Name Here</span>
													<!--<span class="help-block" id="studentidhere" >ID Here</span>-->
													<input id="studentidhere" name="studentidhere2"class="hidden form-control"></input>	
												</div>
											</div>														
									  
											<div class="form-group">
												<label class="col-md-3 control-label">Week Number</label>
												<div class="col-md-9">                                                                                
													<select name="weeknumber" class="form-control select" data-live-search="true" id="weeks" required="" >
														
													
														<option>Week 1</option>
														<option>Week 2</option>
														<option>Week 3</option>
														<option>Week 4</option>
														<option>Week 5</option>
														<option>Week 6</option>
														<option>Week 7</option>
														<option>Week 8</option>
														<option>Week 9</option>
														<option>Week 10</option>
														<option>Week 11</option>
														<option>Week 12</option>
													</select>
													<span class="help-block">Select the Week Number</span>
												</div>
											</div>
											
											<div class="form-group">
												<label class="col-md-3 control-label">Comment</label>
												<div class="col-md-9">            
													<textarea name="commentarea"class="form-control" rows="5" required="" ></textarea>																		
													<span class="help-block">Enter Your Comment Here</span>
												</div>
											</div>																		
										</div>	
									</div> 
									<div class="row panel-footer">																			 
										<div class="col-md-12">
											<div id="testingdiv" class="btn-group pull-right" style="text-align:center; float:center;">
													
												<button class="btn btn-primary" type="submit">Submit</button>
											</div> 
										</div>
									</div> 																
														   
								</div>
								
							</form>
						</div>
					<div class="col-md-3"></div>
					
					</div>

</div>


<?php //include "constants/page-scripts.php"; ?>


<!-- END MESSAGE BOX-->
<!--   <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>-->
<script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
<script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>


<!-- THIS PAGE PLUGINS -->
<script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
<script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>

<script type="text/javascript" src="js/plugins/bootstrap/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="js/plugins/bootstrap/bootstrap-timepicker.min.js"></script>
<script type="text/javascript" src="js/plugins/bootstrap/bootstrap-colorpicker.js"></script>
<script type="text/javascript" src="js/plugins/bootstrap/bootstrap-file-input.js"></script>
<script type="text/javascript" src="js/plugins/bootstrap/bootstrap-select.js"></script>
<script type="text/javascript" src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
<!-- END THIS PAGE PLUGINS -->       


<script type="text/javascript" src="js/plugins.js"></script>        
<script type="text/javascript" src="js/actions.js"></script>        
<!-- END TEMPLATE -->
<!-- END SCRIPTS -->                   

</body>



</html>