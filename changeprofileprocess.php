

<html>
	<head>
	  <link rel="icon" href="assets/images/logo.png" type="image/x-icon" />
		</head>
	<body>
				<?php 
					$id = $_GET['id'];
					$_SESSION["id"] = $id;	
				?>  
				<?php	
					include "dbconfig.php";
					
							$user = $_GET['id'];
							$oldpwd = $_POST['oldpwd'];
							$newpwd = $_POST['newpwd'];
							$confirmpwd = $_POST['confirmpwd'];
		
						
							$sql = "UPDATE user SET password='$newpwd' WHERE user_id = '".$user."';";
						  //echo "<p>PASSWORD FOR $user SUCCESSFULLY CHANGED</p>";
						  //echo "<a href='viewprofile.php'>Go back</a>";
						  
							//	$result = mysqli_query($conn, $sql); //runs the sql statement
							//	echo mysqli_error($conn);
						
								echo "<script>";
								echo	"	alert(\"Sorry Please failed to update. Click Ok to continue\");";
								echo	"	document.location='viewprofile.php?id=".$id."';";
								echo	"</script>";
							
							
					
							//echo "it works";
		
	
				/* echo "<script>";
				echo	"	alert(\"Sorry Please failed to update. Click Ok to continue\");";
				echo	"	document.location\'viewprofile.php'?id=".$id."\";";
				echo	"</script>";
						} */
						
					          
			
			
	
	
	
	
				?>

	</body>
</html>
