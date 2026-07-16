<?php
require_once('constants/session-init.php');
if (!isset($_SESSION["id"])) {
    header('Location:index.php');
    exit;
}
$id = isset($_GET['id']) ? trim($_GET['id']) : trim($_SESSION["id"]);
$_SESSION["id"] = $id;
if ($id === '') {
    header('Location:index.php');
    exit;
}
?>
			<!DOCTYPE html>
			<html lang="en">
			   <head>       
				  <!-- META SECTION -->
				  <title>Registration</title>            
				  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
				  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
				  <meta name="viewport" content="width=device-width, initial-scale=1" />

				    <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
				  <!-- END META SECTION -->

				  <!-- CSS INCLUDE -->        
					  <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>
					  <link rel="stylesheet" type="text/css" href="css/dashboard-modern.css?v=20260515a"/>
					  <style>
					    .registration-ui .registration-panel {
					      border-radius: 12px;
					      border: 1px solid #dbe2ea;
					      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
					    }
					    .registration-ui .nav-tabs > li > a {
					      font-size: 22px;
					      font-weight: 600;
					      color: #27496b;
					      padding-top: 14px;
					      padding-bottom: 14px;
					    }
					    .registration-ui .tab-pane h4 {
					      font-size: 26px;
					      font-weight: 600;
					      color: #1f3a5a;
					      margin-bottom: 16px;
					    }
					    .registration-ui .form-group {
					      margin-bottom: 14px;
					    }
					    .registration-ui .control-label {
					      color: #314a67;
					      font-weight: 600;
					    }
					    .registration-ui .form-control {
					      height: 44px;
					      border-radius: 8px;
					    }
					    .registration-ui .help-block {
					      font-size: 13px;
					      color: #73879b;
					    }
					    .registration-ui .panel-footer {
					      background: transparent;
					      border-top: 1px solid #e4ecf3;
					      padding: 16px 0 0;
					      margin-top: 8px;
					    }
					    .registration-ui .btn {
					      border-radius: 8px;
					      padding: 10px 18px;
					    }
					    .registration-ui .import-box {
					      border: 1px solid #dbe2ea;
					      border-radius: 10px;
					      background: #f9fbfd;
					    }
					    .registration-ui .import-box h3 {
					      color: #1f3a5a;
					      font-weight: 600;
					      margin-top: 4px;
					    }
					    @media (max-width: 991px) {
					      .registration-ui .form-horizontal .control-label {
					        text-align: left;
					      }
					      .registration-ui .panel-footer .btn-group {
					        float: none !important;
					        display: inline-block;
					        margin-top: 8px;
					      }
					    }
					  </style>
					  <!-- EOF CSS INCLUDE -->        
					<script>
				  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
				  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
				  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
				  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

				  ga('create', 'UA-60962033-1', 'auto');
				  ga('send', 'pageview');

				</script>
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
								<div class="page-content-wrap registration-ui">
								<div class="row">
									<!-- START TABS -->                                
										<div class="panel panel-default tabs registration-panel" style="background-color: rgba(255, 255, 255, 0.67);">                            
										<ul class="nav nav-tabs pull-right nav-justified" role="tablist">
											<li class="active"><a href="#tab-first" role="tab" data-toggle="tab">Student</a></li>
												<li><a href="#tab-second" role="tab" data-toggle="tab">University Supervisor</a></li>
											<!--<li><a href="#tab-third" role="tab" data-toggle="tab">Field Supervisor</a></li>-->
										</ul>                            
										<div class="panel-body tab-content">
											
											<div class="tab-pane active" id="tab-first"> <!-- student -->
												<!-- START VALIDATIONENGINE PLUGIN -->
												<div class="block col-md-8">
													<h4>Student Details</h4>                                
													<form id="validate" role="form" class="form-horizontal" action="addstudentatsignup.php?id=<?php echo $id;?>" method="POST">    
														<div class="">
														<div class="col-md-6">
															<div class="form-group">
																<label class="col-md-3 control-label">Surname:</label>
																<div class="col-md-9">
																	<input class="validate[required,maxSize[8]] form-control" type="text" required name="lastname">
																	<span class="help-block">e.g. Kakeeto</span>
																</div>
															</div>
															
															<div class="form-group">
																<label class="col-md-3 control-label">First Name:</label>
																<div class="col-md-9">
																	<input class="validate[required,maxSize[8]] form-control" type="text" name="firstname" required>
																	<span class="help-block">e.g. Marion</span>
																</div>
															</div>
															
															<div class="form-group">
																<label class="col-md-3 control-label">Registration No.:</label>
																<div class="col-md-9">
																	<input class="validate[required,maxSize[8]] form-control" type="text" name="regno" required>
																	<span class="help-block">e.g. 2018-B13-20001</span>
																</div>
															</div>
														</div>
														
														<div class="col-md-6">									
															
															<div class="form-group">                                        
																<label class="col-md-3 control-label">Course or Program:</label>
																<div class="col-md-9">
																	<input class="validate[required,maxSize[8]] form-control" type="text" name="course" required>
																	<span class="help-block">e.g. BSIT</span>
																</div>
															</div>
															<div class="form-group">                                        
																<label class="col-md-3 control-label">Telephone No.:</label>
																<div class="col-md-9">
																	<input class="validate[required,maxSize[8]] form-control" type="text" name="phonenumber" required>
																	<span class="help-block">e.g. +256 777 000 000</span>
																</div>
															</div>
															<div class="form-group">                                        
																<label class="col-md-3 control-label">Campus.:</label>
																<div class="col-md-9">
																	 <select name= "campus" class="form-control select">
                                    <option class="form-control select">Select Campus
										
									</option>
									 <option value="masaka" class="form-control select">Masaka
										
									</option>
									 <option value="lubaga" class="form-control select">Lubaga
										
									</option>
									 <option value="main" class="form-control select">Main-Nkozi
										
									</option>
									<option value="main" class="form-control select">Mbale
										
									</option>
									<option value="main" class="form-control select">Ngetta
										
									</option>
                                </select>
													</div>
															</div>
															
															<div class="form-group">                                        
																<label class="col-md-3 control-label">E-mail Address:</label>
																<div class="col-md-9">
																	<input class="validate[required,maxSize[8]] form-control" type="text" name="emailaddress" required>
																	<span class="help-block">e.g.mark.kakeeto@stud.umu.ac.ug</span>
																</div>
															</div>	
														</div>                                                                
														
														<div class="panel-footer">
															<div class="btn-group  pull-right" style="padding-left:10px;">
																<button class="btn btn-primary" type="submit">Register</button>
															</div> 
															<div class="btn-group  pull-right">
																<button class="btn btn-error" type="reset" >Clear</button>
																
															</div> 
														
														</div>
														</div>
													</form>
												</div>
												<div class="block col-md-4">
													<div >
														<div class="panel panel-default import-box">
															<div class="panel-body">
																	<h3><span class="fa fa-download"></span> Import From Excel File</h3>                                    
																	<p>File content should follow the order:  <code>Registration Number</code> , 
																																<code>First Name</code>, 
																																<code>Last Name</code>, 
																																<code>Course or Program</code>, 
																																<code>Telephone Number</code> and 
																																<code>Email Address</code> </p>
																	<form action="imports/studentadd.php?id=<?php echo $id;?>" name="import" method="post"  enctype="multipart/form-data" class="form-horizontal">             
																		<div class="form-group">
																			<div class="col-md-6 pull-left">
																				<label>Click to Choose File</label><br/>
																				<input class="btn-info" type="file" multiple id="file-simple-student" name="file"></input>
																			</div>  
																			<div class="col-md-6">
																				<label></label>
																				<input class="btn btn-info" type="submit" name="submit" value="submit" ></input>
																			</div>                                            
																		</div>
																	</form>
															</div>
														</div>

													</div>
												</div>                                               
												<!-- END VALIDATIONENGINE PLUGIN -->

											</div>
											<div class="tab-pane" id="tab-second"> <!-- university supervisor -->
												<!-- START VALIDATIONENGINE PLUGIN -->
													<div class="block col-md-8">
														<h4>University Details</h4>                                
														<form id="validate" role="form" class="form-horizontal" action="adduniversitysupervisoratsignup.php?id=<?php print $id;?>" method="POST">    
															<div class="">
															<div class="col-md-6">
																<div class="form-group">
																	<label class="col-md-3 control-label">Last Name:</label>
																	<div class="col-md-9">
																		<input class="validate[required,maxSize[8]] form-control" type="text" name="lastname">
																		<span class="help-block">e.g. Basuuta</span>
																	</div>
																</div>
																
																<div class="form-group">
																	<label class="col-md-3 control-label">First Name:</label>
																	<div class="col-md-9">
																		<input class="validate[required,maxSize[8]] form-control" type="text" name="firstname">
																		<span class="help-block">e.g. Marion</span>
																	</div>
																</div>
															
															</div>
															
															<div class="col-md-6">									
														
																<div class="form-group">                                        
																	<label class="col-md-3 control-label">Telephone No:</label>
																	<div class="col-md-9">
																		<input class="validate[required,maxSize[8]] form-control" type="text" name="phonenumber">
																		<span class="help-block">e.g. +256 777 000 000</span>
																	</div>
																</div>
																
																<div class="form-group">                                        
																	<label class="col-md-3 control-label">E-mail Address:</label>
																	<div class="col-md-9">
																		<input class="validate[required,maxSize[8]] form-control" type="text" name="emailaddress">
																		<span class="help-block">e.g. bst@example.com</span>
																	</div>
																</div>	
															</div>                                                                
															
															<div class="panel-footer">
																<div class="btn-group  pull-right" style="padding-left:10px;">
																	<button class="btn btn-primary" type="submit">Register</button>
																</div> 
																<div class="btn-group  pull-right">
																	<button class="btn btn-error" type="reset" >Clear</button>
																	
																</div> 
															
															</div>
															</div>
														</form>
													</div>
													<div class="block col-md-4">
															<div class="panel panel-default import-box">
																<div class="panel-body">
																		<h3><span class="fa fa-download"></span> Import From Excel File</h3>                                    
																			<p>File columns should be of the order:  <code>First Name</code>, <code>Last Name</code>, 
																																	<code>Telephone Number</code> and 
																																	<code>Email Address</code> </p>
																					  
																	<form action="imports/universitysupervisor.php" name="import" method="post"  enctype="multipart/form-data" class="form-horizontal">                                        
																		
																			<div class="form-group">
																			<div class="col-md-6 pull-left">
																				<label>Click to Choose File</label><br/>
																				<input class="btn-info" type="file" multiple id="file-simple-supervisor" name="file"></input>
																			</div>  
																			<div class="col-md-6">
																			<label></label><br/>
																				<input class="btn btn-info" type="submit" name="submit" value="submit" ></input>
																			</div>                                            
																		</div>
																	</form>
																</div>
															</div>
															
														</div>                                        
													<!-- END VALIDATIONENGINE PLUGIN -->

											</div>
										
										</div>                                                   
									</div>                                                   
									<!-- END TABS -->  
									
								</div>
								
							</div>
							<!-- END PAGE CONTENT WRAPPER -->                                                
					</div>            
					<!-- END PAGE CONTENT -->
				</div>
				<!-- END PAGE CONTAINER -->

			</body>	
   <!-- START SCRIPTS -->
   <!-- START PLUGINS -->
   <script type="text/javascript" src="html/js/plugins/jquery/jquery.min.js"></script>
   <script type="text/javascript" src="html/js/plugins/jquery/jquery-ui.min.js"></script>
   <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap.min.js"></script>                
   <!-- END PLUGINS -->

   <!-- THIS PAGE PLUGINS -->
   <script type='text/javascript' src='html/js/plugins/icheck/icheck.min.js'></script>
   <script type="text/javascript" src="html/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
   
	<script type="text/javascript" src="html/js/plugins/dropzone/dropzone.min.js"></script>
	<script type="text/javascript" src="html/js/plugins/fileinput/fileinput.min.js"></script>        
	<script type="text/javascript" src="html/js/plugins/filetree/jqueryFileTree.js"></script>

   <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-datepicker.js"></script>                
   <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-file-input.js"></script>
   <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
   <script type="text/javascript" src="html/js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
   <!-- END THIS PAGE PLUGINS -->       

   <!-- START TEMPLATE -->
   <!--   <script type="text/javascript" src="html/js/settings.js"></script>-->

   <script type="text/javascript" src="html/js/plugins.js"></script>        
   <script type="text/javascript" src="html/js/actions.js"></script>        
   <!-- END TEMPLATE -->
   <!-- END SCRIPTS -->
	<script>
		   $(function(){
				$("#file-simple-student,#file-simple-supervisor").fileinput({
						showUpload: false,
						showCaption: false,
						browseClass: "btn btn-danger",
						fileType: "any"
				});            
			$("#filetree").fileTree({
				root: '/',
				script: 'assets/filetree/jqueryFileTree.php',
				expandSpeed: 100,
				collapseSpeed: 100,
				multiFolder: false                    
			}, function(file) {
				alert(file);
			}, function(dir){
				setTimeout(function(){
					page_content_onresize();
				},200);                    
			});                
		});            
    </script>
	
</html>








