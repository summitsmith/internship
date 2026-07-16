<?php require_once 'constants/field-session-init.php'; ?>
							<html>

							<head>
							<title>Uganda Martyrs University</title>         
							<?php include "constants/head.php"; ?>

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
										<li class="active">Evaluation Form</li>
									</ul>
									<!-- END BREADCRUMB -->   

							<div class="page-content-wrap">

													<div class="row">
													
													<div class="col-md-3"></div>

													<div class="col-md-6">
														<form class="form-horizontal" action="addnewentry.php?id=<?php echo $id;?>" method="POST">
															<div class="panel panel-default">
																<div class="panel-heading">
																	<h3 class="panel-title"><strong><align="center">Log book</strong></center> </h3>
																   
																</div>
																<div class="col-md-12">
																<div class="col-md-12 row" style="padding-top:10px;">
																</div>
																<div class="row">	
																	<div class="form-group">                                        
																		<label class="col-md-3 control-label">Date</label>
																		<div class="col-md-9">
																			<div class="input-group">
																				<span class="input-group-addon"><span class="fa fa-calendar"></span></span>
																				<input name="date"  type="text" class="form-control datepicker" value="">
																				</input>                                            
																			</div>
																			<span class="help-block">Click on input field to get date</span>
																		</div>
																	</div>														
															  
																	<div class="form-group">
																		<label class="col-md-3 control-label">Week Number</label>
																		<div class="col-md-9">                                                                                
																			<select name="weeknumber" class="form-control select" data-live-search="true">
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
																		<label class="col-md-3 control-label">Activity</label>
																		<div class="col-md-9">            
																			<textarea name="activity"class="form-control" rows="5"></textarea>																		
																			<span class="help-block">Description of the activity</span>
																		</div>
																	</div>																		
																	</div>																		
																		
																	
																	 
																</div> 
																<div class="row panel-footer">																			 
																	<div class="col-md-12">
																		<div class="btn-group pull-right" style="text-align:center; float:center;">
																				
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


							<?php include "constants/page-scripts.php"; ?>
							
							
        <!-- END MESSAGE BOX-->

        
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