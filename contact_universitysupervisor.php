<?php require_once 'constants/uni-session-init.php'; ?>
<!DOCTYPE html>
<html lang="en">
    <head>        
        <!-- META SECTION -->
        <?php include 'constants/head.php'; ?>             
		<link rel="stylesheet" href="css/university-layout-bridge.css?v=20260517b"/>
    </head>
    <body>
        <!-- START PAGE CONTAINER -->
        <div class="page-container">
            
            <!-- START PAGE SIDEBAR -->
            <div class="page-sidebar">
                
                <?php include 'constants/sidebar-modern.php'; ?>
				
            </div>
            <!-- END PAGE SIDEBAR -->
            
            <!-- PAGE CONTENT -->
            <div class="page-content">
                
			   <?php include 'constants/header-modern.php'; ?>      
				                
                <!-- START BREADCRUMB -->
                <?php include('constants/universitybreadscrumb.php');?>
                <!-- END BREADCRUMB -->                                                
                
                <div class="page-content-wrap">
					 
                    <div class="row">
                        <div class="col-md-12">     
							<!-- PAGE TITLE -->
							<!----------<div class="page-title pull-left col-md-6">                    
								<h2><span class="fa fa-users"></span> Address Book <small>Important Contacts</small></h2>						
							</div>------------->
							<!-- END PAGE TITLE  
							<div class="col-md-6 panel-default panel pull-right">
								<div class="panel-body">
									<p>Use search to find contacts. You can search by: name, address, phone. Or use the advanced search.</p>
								</div>
							</div>
                            -->  
                        </div>
                    </div>
                    
                    <div class="row">
				
			<?php
							include('dbconfig.php');
							
							$sql = "SELECT * FROM student WHERE univ_supervisor_id = '".$id."'";
							$result = mysqli_query($conn, $sql);
							
							while($row = mysqli_fetch_array($result)){
								$name = $row['lname']." ".$row['fname'];
								$position = "Student";
								$course = $row['course'];
								$tel = $row['tel'];
								$email = $row['email'];
								echo	"	<div class=\"col-md-3\">";
								echo	"	<!-- CONTACT ITEM -->";
								echo	"	<div class=\"panel panel-default\">";
								echo	"		<div class=\"panel-body profile\">";
								echo	"			<div class=\"profile-data\">";
								echo	"				<div class=\"profile-data-name\">".$name."</div>";
								echo	"				<div class=\"profile-data-title\">".$position."</div>";
								echo	"			</div>";
								echo	"		</div> ";
								echo	"		<div class=\"panel-body list-group list-group-contacts\">";                          
								echo	"			<a class=\"list-group-item\"> ";                            
								echo	"				<div class=\"list-group-status status-online\"></div>";
								echo	"				<span class=\"contacts-title\">Course | Program</span>";
								echo	"				<p>".$course."</p>     ";                             
								echo	"			</a>";
								echo	"			<a class=\"list-group-item\"> ";                            
								echo	"				<div class=\"list-group-status status-offline\"></div>";
								echo	"				<span class=\"contacts-title\">Telephone | Mobile No</span>";
								echo	"				<p>".$tel."</p>";                              
								echo	"			</a>  ";                              
								echo	"			<a class=\"list-group-item\">  ";                                  
								echo	"				<div class=\"list-group-status status-away\"></div>";
								echo	"				<span class=\"contacts-title \">E-mail Address</span>";
								echo	"				<p>".$email."</p>";   
						
								echo	"			</a>      "; 
								
								echo	"		</div>	";	
								echo	"	</div>";
								echo	"	<!-- END CONTACT ITEM -->";
								echo	"	</div>";
							}						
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
                            <a href="logout.php" class="btn btn-success btn-lg">Yes</a>
                            <button class="btn btn-default btn-lg mb-control-close">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MESSAGE BOX-->
          
        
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
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-file-input.js"></script>
        <script type="text/javascript" src="html/js/plugins/bootstrap/bootstrap-select.js"></script>
        <script type="text/javascript" src="html/js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
        <!-- END THIS PAGE PLUGINS -->       
        
        <!-- START TEMPLATE -->
       
        
        <script type="text/javascript" src="html/js/plugins.js"></script>        
        <script type="text/javascript" src="html/js/actions.js"></script>        
        <!-- END TEMPLATE -->
    <!-- END SCRIPTS -->                   
    </body>
</html>






