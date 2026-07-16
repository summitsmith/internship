			<!DOCTYPE html>
			<html lang="en">
			   <head>       
					<?php 
						include "constants/head.php"; 
						$id = $_GET['id'];
				
						$_SESSION["id"] = $id;
					?>
				  <!-- META SECTION -->
				  <title>Atlant - Responsive Bootstrap Admin Template</title>            
				  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
				  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
				  <meta name="viewport" content="width=device-width, initial-scale=1" />

				  <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
				  <!-- END META SECTION -->

				  <!-- CSS INCLUDE -->        
				  <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
				  <!-- EOF CSS INCLUDE -->        
			

			   </head>
			<body>
											  <!-- START PAGE CONTAINER -->
																				<div class="page-container">

												 <!-- START PAGE SIDEBAR -->
												 <div class="page-sidebar">
													<!-- START X-NAVIGATION -->
													<?php include'constants/admin.php'; ?>
													<!-- END X-NAVIGATION -->
												 </div>
												 <!-- END PAGE SIDEBAR -->

												 <!-- PAGE CONTENT -->
												 <div class="page-content">

													<!-- START X-NAVIGATION VERTICAL -->
													<?php include 'constants/topbar.php' ?>
													<!-- END X-NAVIGATION VERTICAL -->                   

													<!-- START BREADCRUMB -->
													<ul class="breadcrumb">

													</ul>
													<!-- END BREADCRUMB -->

													<!-- PAGE CONTENT WRAPPER -->
													<div class="page-content-wrap">
																	    <div class="row">
                        <div class="col-md-12">
                            <div class="panel panel-default">

                                <div class="panel-heading">
                                    <h3 class="panel-title">Assign University Supervisors</h3>
                                </div>

                                <div class="panel-body panel-body-table">

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped table-actions">
                                            <thead>
                                                <tr>
                                                    <th width="50">select</th>
                                                    <th>student name</th>
                                                    <th >Assign</th>
											
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>                                            
                                                 <tr id="trow_1">
                                                    <td class="text-center"> <label class="check"><input type="checkbox" class="icheckbox" checked="checked"/> </label></td>
                                                    <td><strong>Katoto Rahim</strong></td>
                                                   
                                                </tr>
                                                <tr id="trow_2">
                                                    <td class="text-center"><label class="check"><input type="checkbox" class="icheckbox" checked="checked"/> </label></td>
                                                    <td><strong>Katooko Pauline</strong></td>
                                                  <td>
													  
													  						
                                <div class="panel-heading"> 
                                    <h3 class="panel-title" id="studentnamehere"></h3>
									<input class="hidden" id="namefield" name="studentnamehere"></input>
                                    <div class="" style="float:center; text-align:center;padding-left:500px">                                        
                                        <div class="btn-group pull-right">                                        
											
											<a href="#" data-toggle="dropdown" class="btn btn-info dropdown-toggle">Click to Choose Student <span class="caret"></span></a>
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
														echo "<li><a class=\"overme\" studentlinkid=\"".$student_id."\" onclick=\"myFunction('".$name."','".$student_id."')\" href=\"#\">".$name."</a></li>";
													}
												?>
												</ul>
                                            <!--</select>-->
                                        </div>
										
									</div>
                                </div>
													  </td>
                                                   
                                                </tr>
                                                <tr id="trow_3">
                                                    <td class="text-center"><label ><input type="checkbox" class="icheckbox" checked="checked"/> </label></td>
                                                    <td><strong>Kugonza Marion</strong></td>
                                                  
                                                
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>                                

                                </div>
                            </div>                                                

                        </div>
                    </div>
                    <!-- END RESPONSIV
													
													   <div class="col-offset-md-2 col-md-6">

														 
													   </div>
													</div>
													<!-- END PAGE CONTENT WRAPPER -->                                                
												 </div>            
												 <!-- END PAGE CONTENT -->
											  </div>
											  <!-- END PAGE CONTAINER -->

											  <!-- MESSAGE BOX-->

      <!-- END MESSAGE BOX-->


			</body>	
   <!-- START SCRIPTS -->
   <!-- START PLUGINS -->
   <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
   <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>                
   <!-- END PLUGINS -->

   <!-- THIS PAGE PLUGINS -->
   <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
   <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
   
	<script type="text/javascript" src="js/plugins/dropzone/dropzone.min.js"></script>
	<script type="text/javascript" src="js/plugins/fileinput/fileinput.min.js"></script>        
	<script type="text/javascript" src="js/plugins/filetree/jqueryFileTree.js"></script>

   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-datepicker.js"></script>                
   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-file-input.js"></script>
   <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-select.js"></script>
   <script type="text/javascript" src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
   <!-- END THIS PAGE PLUGINS -->       

   <!-- START TEMPLATE -->
   <!--   <script type="text/javascript" src="js/settings.js"></script>-->

   <script type="text/javascript" src="js/plugins.js"></script>        
   <script type="text/javascript" src="js/actions.js"></script>        
   <!-- END TEMPLATE -->
   <!-- END SCRIPTS -->
	
	
</html>






