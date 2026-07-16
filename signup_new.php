<!DOCTYPE html>
<html lang="en">
    <head>        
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
            
            
            <!-- PAGE CONTENT -->
            <div class="">
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">                
					
					<!-- START BREADCRUMB -->
					<ul class="breadcrumb">
						
					</ul>
					<!-- END BREADCRUMB -->
                    <div class="row">
                        <div class="col-md-12">
                            
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><strong>Registration</strong> Supervisor Details</h3>
                                    
                                </div>
                                <div class="panel-body">
                                    <p>Please fill this Form</p>
                                </div>
                                <div class="panel-body">                                                                        
                                    
                                    <div class="row">																				
									
									<!--<form id="validate" role="form" class="form-horizontal" action="addsupervisor.php" method="POST">-->
									<form class="form-horizontal" action="addsupervisor.php" method="POST"> 
										<div class="col-md-6">  
											<div class="form-group">
												<label class="col-md-3 control-label">First Name</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="firstname" class="form-control" type="text"></input>
													</div>                                            
													<span class="help-block">e.g. Marion, John, ...</span>
												</div>  
											</div>  
											<div class="form-group">
												<label class="col-md-3 control-label">Last Name</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="lastname" class="form-control" type="text"></input>
													</div>                                            
													<span class="help-block">e.g. Basuuta, Ssempa, ...</span>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label">Organisation Name</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="organisationname" class="form-control" type="text"></input>
													</div>                                            
													<span class="help-block">e.g. UCU, AirtelUg, ...</span>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label">Tel.No</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="tel" class="form-control" type="text"></input>
													</div>                                            
													<span class="help-block">e.g. 0772300308 ...</span>
												</div>
											</div>
										</div>
										<div class="col-md-6"> 
											<div class="form-group">
												<label class="col-md-3 control-label">Email</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="email" class="form-control" type="text"></input>
													</div>                                            
													<span class="help-block">e.g. tupuu@hotmail.com, ...</span>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label">Username</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="username" class="form-control" type="text"></input>
													</div>                                            
													<span class="help-block">e.g. kugonza12,marion ...</span>
												</div>
											</div>
											<div class="form-group">
												<label class="col-md-3 control-label">password</label>
												<div class="col-md-6">                                            
													<div class="input-group">
														<span class="input-group-addon"><span class="fa fa-pencil"></span></span>
														<input name="password" class="form-control" type="password"></input>
													</div>                                            
													<span class="help-block"></span>
												</div>
											</div>

											<div class="panel-footer">
												<button class="btn btn-default" type="reset">Clear Form</button>                                    
												<button class="btn btn-primary pull-right" type="submit">Submit</button>
											</div>
										</div>
											
									</form>
									
                                        <?php
											/*$status="firsttimeload";
											
												if($status=="firsttimeload"){
													include('signupfieldsupervisor.php');
												}
												else if ($status=="alreadyregistered"){
													//load another page
												}
												else{
													echo "not found";
												}
												*/
										?>
                                        
                                    </div>

                                </div>
                            </div>
                            
                        </div>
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
        <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>                
        <!-- END PLUGINS -->
        
        <!-- THIS PAGE PLUGINS -->
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-datepicker.js"></script>                
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-file-input.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap-select.js"></script>
        <script type="text/javascript" src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
        <!-- END THIS PAGE PLUGINS -->       
        
        <!-- START TEMPLATE -->
        
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->      
</html>






