<!DOCTYPE html>
<html lang="en">
    <head>     
	<title>Change Password</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <!-- META SECTION -->
        <?php 
			include 'constants/head.php'; 
			include 'dbconfig.php'; 
			$id = $_GET['id'];
			$_SESSION["id"] = $id;	
			$oldpassword = "";
			
			$sql = "SELECT `user_id`,  `password`  FROM `user` WHERE `user_id` = '".$id."'";
			$results = mysqli_query($conn,$sql);
			
			while($row = mysqli_fetch_array($results)){
				$oldpassword = $row['password'];
				break;
			}
			
		?>             
		<script>
			var newPassValue = "";
			function checkOldPassword(){
				
				$('#oldpass').keyup(function(e) {
					$oldpass = $(this).val();
					//alert($oldpass);
					
					if($oldpass == <?php echo $oldpassword?>){
						enableOthers();
					}
					else disableOthers();
				});
			}
			
			function checkConfirmPassword(){
				$('#confirmnewpwdfield').keyup(function(e) {
					$confirmPass = $(this).val();
					getNewPassValue();
					//alert(newPassValue);
					if($confirmPass == newPassValue){
						enableSubmit();
					}
					else if($confirmPass != newPassValue){
						disableSubmit();
					}
				});
				$('#newpwdfield').keyup(function(e) {
					$confirmPass = $(this).val();
					getNewPassValue();
					//alert(newPassValue);
					if($confirmPass != newPassValue){
						enableSubmit();
					}
					else if($confirmPass == newPassValue){
						disableSubmit();
					}
				});
			}
			function getNewPassValue(){
				newPassValue = document.getElementById('newpwdfield').value;
				
			}
			function enableSubmit(){
				document.getElementById("submitButton").disabled = false;
				
			}
			function disableSubmit(){
				document.getElementById("submitButton").disabled = true;
			}
			function enableOthers(){
				document.getElementById("newpwdfield").disabled = false;
				document.getElementById("confirmnewpwdfield").disabled = false;
			}
			function disableOthers(){
				document.getElementById("newpwdfield").disabled = true;
				document.getElementById("confirmnewpwdfield").disabled = true;
				document.getElementById("submitButton").disabled = true;
			}
			window.onload = function() {
			  document.getElementById("oldpass").focus();
			  checkOldPassword();
			  checkConfirmPassword();
			};
		</script>
    </head>
    <body>
        <!-- START PAGE CONTAINER -->
        <div class="page-container">
            
            <!-- START PAGE SIDEBAR -->
            <div class="page-sidebar">
                
				<?php include 'constants/sidebar.php'; ?>
				
            </div>
            <!-- END PAGE SIDEBAR -->
            
            <!-- PAGE CONTENT -->
            <div class="page-content">
				<?php include "constants/topbar.php"; ?>
			<!-- START BREADCRUMB -->
				<?php include('constants/studentbreadscrumb.php');?>
			<!-- END BREADCRUMB -->                                               
                
                <div class="page-content-wrap">
					 
                     <div class="row">
                        <div class="col-md-12">
												
							<form class="form-horizontal" method="POST" action="changeprofileprocess.php?id=<?php echo $id;?>">
									<div class="panel panel-default">
										
										 <div class="panel-body">                                                                        
											
											<div class="row">
										
												<h3> <strong>  change password </strong> </h3>
												
												<div class="col-md-6">
												
													<div class="form-group">
														<label class="col-md-3 control-label">Old password:</label>
														<div class="col-md-9">                                            
															<div class="input-group">
																<span class="input-group-addon"><span class="fa fa-lock"></span></span>
																<input type="password" class="form-control " onchange="checkOldPassword()" id="oldpass" name="oldpwd"required="" />
															</div>                                            
															<span class="help-block"></span>
														</div>
													</div>
													<div class="form-group">
														<label class="col-md-3 control-label">New password: </label>
														<div class="col-md-9">                                            
															<div class="input-group">
																<span class="input-group-addon"><span class="fa fa-lock"></span></span>
																<input type="password" class="form-control "  onchange="checkConfirmPassword()" name="newpwd"required="" id="newpwdfield" disabled="true"/>
															</div>                                            
															<span class="help-block"></span>
														</div>
													</div>
													<div class="form-group">
														<label class="col-md-3 control-label">Confirm Password: </label>
														<div class="col-md-9">                                            
															<div class="input-group">
																<span class="input-group-addon"><span class="fa fa-lock"></span></span>
																<input type="password" class="form-control" onchange="checkConfirmPassword()" name="confirmpwd"required="" id="confirmnewpwdfield" disabled="true"/>
															</div>                                            
															<span class="help-block"></span>
														</div>
														<div>
														</div>
														<div>
														</div>
														<div>
														<br>
														</div>
														<button class="btn btn-primary pull-right" id="submitButton" disabled="true">Submit</button>
														
													</div>
												

																
												   
													
												</div>
												
											</div>

										</div>
									  
										</div>
									
							
							</form>
                    
                    <div class="row">
				
			<?php
							//include('dbconfig.php');
							
							//$sql = "SELECT * FROM student WHERE f_supervisor_id = '".$id."'";
							//$result = mysqli_query($conn, $sql);
							
							//while($row = mysqli_fetch_array($result)){
								//$name = $row['lname']." ".$row['fname'];
								//$position = "Student";
								//$course = $row['course'];
								//$tel = $row['tel'];
								//$email = $row['email'];
									
								//echo	"	<div class=\"col-md-3\">";
								//echo	"	<!-- CONTACT ITEM -->";
								//echo	"	<div class=\"panel panel-default\">";
								//echo	"		<div class=\"panel-body profile\">";
								//echo	"			<div class=\"profile-data\">";
								//echo	"				<div class=\"profile-data-name\">".$name."</div>";
								//echo	"				<div class=\"profile-data-title\">".$position."</div>";
								//echo	"			</div>";
								//echo	"		</div> ";
								//echo	"		<div class=\"panel-body list-group list-group-contacts\">";                          
								//echo	"			<a class=\"list-group-item\"> ";                            
								//echo	"				<div class=\"list-group-status status-online\"></div>";
								//echo	"				<span class=\"contacts-title\">Course | Program</span>";
								//echo	"				<p>".$course."</p>     ";                             
								//echo	"			</a>";
								//echo	"			<a class=\"list-group-item\"> ";                            
								//echo	"				<div class=\"list-group-status status-offline\"></div>";
								//echo	"				<span class=\"contacts-title\">Telephone | Mobile No</span>";
								//echo	"				<p>".$tel."</p>";                              
								//echo	"			</a>  ";                              
								//echo	"			<a class=\"list-group-item\">  ";                                  
								//echo	"				<div class=\"list-group-status status-away\"></div>";
								//echo	"				<span class=\"contacts-title \">E-mail Address</span>";
								//echo	"				<p>".$email."</p>";   
						
								//echo	"			</a>      "; 
								
								//echo	"		</div>	";	
								//echo	"	</div>";
								//echo	"	<!-- END CONTACT ITEM -->";
								//echo	"	</div>";
							//}						
						?>
                        
                        
					</div>
                </div>
                <!-- END PAGE CONTENT WRAPPER -->                                                
            </div>            
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->
        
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
                            <a href="pages-login.html" class="btn btn-success btn-lg">Yes</a>
                            <button class="btn btn-default btn-lg mb-control-close">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MESSAGE BOX-->
          
        
    <!-- START SCRIPTS -->
        <!-- START PLUGINS -->
        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->                   
    </body>

    <audio id="audio-alert" src="audio/alert.mp3" preload="auto"></audio>
    <audio id="audio-fail" src="audio/fail.mp3" preload="auto"></audio>
    <!-- END PRELOADS -->                       
    
<!-- START SCRIPTS -->
    <!-- START PLUGINS -->
    <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
    <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
    <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>        
    <!-- END PLUGINS -->                

    <!-- THIS PAGE PLUGINS -->
    <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>
    <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
    
    <script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>    
    <!-- END PAGE PLUGINS -->

    <!-- START TEMPLATE -->
    
    <script type="text/javascript" src="js/plugins.js"></script>        
    <script type="text/javascript" src="js/actions.js"></script>        
</html>






