<html>
<head>
</head>
	<body><!--
		<script type="text/javascript">
			alert("Hello now");
		</script>-->
	<?php
			include('dbconfig.php'); //establish connection to db
			require_once('constants/account-setup-email.php');
			require_once('constants/system-popup-response.php');
			
			//$firstname = $_POST['firstname']; //lastname is an id in the html file
			$fname = $_POST['firstname'];
			$lname = $_POST['lastname'];
			$organisationname = $_POST['organisationname'];
			$tel = $_POST['tel'];
			$email = $_POST['email'];
			$username = $_POST['username'];
			$password = $_POST['password'];
			$designation = "fieldsupervisor";
			$supervisorid="";
			$username = $email;
		
			//generate f_supervisor_id
			$sqlid = "SELECT `f_supervisor_id` AS max FROM `fieldsupervisor` ORDER BY `f_supervisor_id` DESC";
			$resultmax = mysqli_query($conn, $sqlid); 
			while($row = mysqli_fetch_array($resultmax)){
				$id = $row['max']; 
				$supervisorid = substr($id, 2)+1;
				
				if($supervisorid<10){
					$supervisorid = 'F000'.$supervisorid;
				}
				else if($supervisorid<100){
					$supervisorid = 'F00'.$supervisorid;
				}
				else if($supervisorid<1000){
					$supervisorid = 'F0'.$supervisorid;
				}
				else if($supervisorid>1000){
					$supervisorid = 'F'.$supervisorid;
				}
				break;
			}
			/*
			echo "<script type=\"text/javascript\">";
			echo	"	alert(\"".$supervisorid."\");";
			echo	"</script>";
			*/
			if(strlen($fname) > 0 && 
				strlen($lname) > 0 && 
				strlen($organisationname) > 0 && strlen($tel) > 0 && strlen($email) > 0 && strlen($password) > 0 && strlen($designation) > 0 ){
				if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
					umuRenderSystemPopupResponse('Error! Please enter a valid email address. Click ok to Continue', 'signup_new.php', 'Add Field Supervisor', 'Continue', 'warning');
				}
				if (umuIsStudentEmailAddress($email)) {
					umuRenderSystemPopupResponse('Student emails cannot be used for field supervisors. Click ok to Continue', 'signup_new.php', 'Add Field Supervisor', 'Continue', 'danger');
				}
				$duplicateError = '';
				if (!umuEnsureUniqueUserEmail($conn, $email, $duplicateError)) {
					umuRenderSystemPopupResponse($duplicateError, 'signup_new.php', 'Add Field Supervisor', 'Continue', 'danger');
				}
				$username = $email;
				//insert into the users table
				$sql = "INSERT INTO user (user_id, username, password, designation) 
							VALUES 
							('$supervisorid','$username','$password','$designation')";
							
				//inert into the fieldsupervisor table
				$sql2 = "INSERT INTO fieldsupervisor(f_supervisor_id, fname, lname, organisation, tel, email)
							VALUES
							('$supervisorid','$fname','$lname','$organisationname','$tel','$email')";
				
				$result = mysqli_query($conn, $sql); //runs the sql statement				
				echo mysqli_error($conn);
				
				
				$result2 = mysqli_query($conn, $sql2);
				echo mysqli_error($conn);
				$setupError = '';
				$setupSent = umuSendAccountSetupEmail($conn, $supervisorid, $email, $fname.' '.$lname, 'Field Supervisor', $setupError);
				//reload the sign up page of success page
				
				
				echo 	"<script type=\"text/javascript\">";
				if($setupSent){
					umuRenderSystemPopupResponse('Hello '.$fname.' '.$lname.' your account was created and a password setup email has been sent. Click ok to Continue', 'index.php', 'Field Supervisor Added', 'Continue', 'success');
				}else{
					umuRenderSystemPopupResponse('Hello '.$fname.' '.$lname.' your account was created, but the password setup email could not be sent now. Click ok to Continue', 'index.php', 'Field Supervisor Added', 'Continue', 'warning');
				}
				echo		"	document.location = \"index.php\";";
				echo		"</script>";
			}
			else{
				umuRenderSystemPopupResponse('Error! Please fill all the fields. Click ok to Continue', 'signup_new.php', 'Add Field Supervisor', 'Continue', 'warning');
				echo		"	document.location = \"signup_new.php\";";
				echo		"</script>";
			}
			
		?>	
	</body>
	
	
</html>