				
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
            <div class="page-content-wrap">
	
	
													<!-- START VALIDATIONENGINE PLUGIN -->
								<div class="block col-md-8">
									<h4>University Details</h4>                                
									<form id="validate" role="form" class="form-horizontal" action="addstudentatsignup.php" method="POST">    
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
									<div >
   
										<form name="import" method="post" enctype="multipart/form-data">
											<input type="file" name="file" /><br />
											<input type="submit" name="submit" value="Submit" />
										</form>
										<?php
											include ("dbconfig.php");
											
											if(isset($_POST["submit"]))
											{
												$file = $_FILES['file']['tmp_name'];
												$handle = fopen($file, "r");
												$c = 0;
												$sql = "";
												$sql2 = "";
												
												//if($row == 1){ $row++; continue; }
												//$num = count($filesop);
												//$row = 1;
												while(($filesop = fgetcsv($handle, 1000, ",")) !== false)
												
												 //before while loop
																						{
													$univ_supervisor_id = $filesop[0];
													$fname = $filesop[1];
													$lname = $filesop[2];
													$designation = isset($filesop[3]) ? trim((string)$filesop[3]) : '';
													if($designation === ''){
														$designation = 'universitysupervisor';
													}
													$tel = $filesop[4];
													$email = $filesop[5];
													$username = $filesop[6];
													$password = $filesop[7];
													$username = $email;
													if (!filter_var($email, FILTER_VALIDATE_EMAIL) || umuIsStudentEmailAddress($email)) {
														echo "Email invalid for supervisor import <br>";
														continue;
													}
													$duplicateError = '';
													if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
														echo htmlspecialchars($duplicateError)." <br>";
														continue;
													}
													
														$sql = "INSERT INTO user (user_id, username, password, designation) 
																VALUES 
																('$univ_supervisor_id','$username','$password','$designation')";
														$sql2 = "INSERT INTO universitysupervisor(univ_supervisor_id,fname,lname, email , tel) 
																VALUES 
																('$univ_supervisor_id','$fname','$lname','$email','$tel')";
														
														$result = mysqli_query($conn, $sql);
														$result2 = mysqli_query($conn, $sql2); //runs the sql statement		
														echo mysqli_error($conn);
														echo "hello here now <br>";
													
													$c++;
												}
												
													if($sql){
														echo "Your database has imported successfully. You have inserted ". $c ." records";
													}else{
														echo "Sorry! There is some problem.";
													}
												
													
													if($sql2){
														echo "Your database has imported successfully. You have inserted ". $c ." records";
													}else{
														echo "Sorry! There is some problem.";
													}

											}
										?>

									</div>
								</div>                                               
								<!-- END VALIDATIONENGINE PLUGIN -->
