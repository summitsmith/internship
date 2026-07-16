<?php
	//session_start();
	$id = isset($_GET['id']) ? trim((string) $_GET['id']) : (isset($_SESSION['id']) ? trim((string) $_SESSION['id']) : '');
	if ($id === '') {
		header("Location:index.php");
		exit;
	}
	$_SESSION["id"] =$id;	
?>

<!-- START X-NAVIGATION -->
                <ul class="x-navigation">
                    <li class="xn-logo">
                        <a href="#">USER PORTAL</a>
                        <a href="#" class="x-navigation-control"></a>
                    </li>
                    <li class="xn-profile">
                        <a href="#" class="profile-mini">
                            <img src="assets/images/users/avatar.jpg" alt="John Doe"/>
                        </a>
                        <div class="profile">
                            <?php
								include('dbconfig.php');
							
								$id = isset($_GET['id']) ? trim((string) $_GET['id']) : (isset($_SESSION['id']) ? trim((string) $_SESSION['id']) : '');
								$_SESSION["id"] =$id;
								
								
								$sql = "SELECT  * FROM user WHERE user_id = '".$id."';";
								$result = mysqli_query($conn, $sql);
								
								$designation ="";
								$name = "";
								while($row = mysqli_fetch_array($result)){
									$designation = $row['designation'];
									break;
								}
									/*
									echo "<script>";
									echo "	alert(\"id is = ".$designation."\");";
									echo "</script>"; 
									*/
								if($designation == 'student'){
									include('dbconfig.php');
									$sql1 = "SELECT  * FROM student WHERE student_id = '".$id."';";
									$result1 = mysqli_query($conn, $sql1);
									
									while($row = mysqli_fetch_array($result1)){
									
										$name = "".$row['fname']."  ".$row['lname'];
										$id = $row['student_id'];	

										echo	"<div class=\"profile-data\">";
										echo	"	<div class=\"profile-data-name\">".$name."</div>";
										echo	"	<div class=\"profile-data-title\">".$id."</div>";
										echo	"</div>";	
										
										break;
									}									
								}
								else if($designation == 'fieldsupervisor'){									
									$sql2 = "SELECT  * FROM fieldsupervisor WHERE f_supervisor_id = '".$id."';";
									$result2 = mysqli_query($conn, $sql2);
															
									
									while($row = mysqli_fetch_array($result2)){
										$name = "".$row['fname']."  ".$row['lname'];
										$id = $row['f_supervisor_id'];
										
										echo	"<div class=\"profile-data\">";
										echo	"	<div class=\"profile-data-name\">".$name."</div>";
										echo	"	<div class=\"profile-data-title\">Field Supervisor</div>";
										echo	"</div>";
										break;
									}
								}
								else if($designation == "universitysupervisor"){									
									$sql3 = "SELECT  * FROM universitysupervisor WHERE univ_supervisor_id = '".$id."';";
									$result3 = mysqli_query($conn, $sql3);
									while($row = mysqli_fetch_array($result3)){
										$name = "".$row['fname']."  ".$row['lname'];
										$id = $row['univ_supervisor_id'];
										
										echo	"<div class=\"profile-data\">";
										echo	"	<div class=\"profile-data-name\">".$name."</div>";
										echo	"	<div class=\"profile-data-title\">University Supervisor</div>";
										echo	"</div>";		
										
										break;
									}
								}
								else if($designation == 'coordinator') {
										echo "<div class=\"profile-data\">";
										echo	"	<div class=\"profile-data-name\">Name Here</div>";
										echo	"	<div class=\"profile-data-title\">User ID Here</div>";
										echo	"</div>";
								}
							?>
                           
                        </div>                                                                        
                    </li>
					<?php
					//load menu items depending on which designation is signed in
						if($designation == 'student'){
							include('studentmenu.php');
						}
						else if($designation == 'fieldsupervisor'){
							include('fieldsupervisormenu.php');
						}
						else if($designation == 'universitysupervisor'){
							include('universitysupervisormenu.php');
						}
					?>                    
                </ul>