<html>
<head>

</head>
<body>

<?php 
	include('dbconfig.php');
	require_once('constants/system-popup-response.php');
	require_once('constants/email-template.php');
	require_once('constants/mail-config.php');

	function redirectProfile($id, $message) {
		umuRenderSystemPopupResponse($message, 'viewprofilestd.php?id='.rawurlencode((string) $id), 'Update Placement', 'Continue', 'info');
	}

	$id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
	if ($id === '') {
		redirectProfile('', 'Invalid request: missing student ID.');
	}

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirectProfile($id, 'Invalid request. Please submit placement details from the profile form.');
	}
	$placementid = "";
	$fieldsupervisorid = "";
	$oldfieldemail = "";
	$oldfieldfname = "";
	$oldfieldlname = "";

	$orgname = trim((string) ($_POST['orgname'] ?? ''));	
	$orgname = clean($orgname);	
	$orgtel = trim((string) ($_POST['orgtel'] ?? ''));	
	$orgtel = clean($orgtel);	
	$orgemail = trim((string) ($_POST['orgemail'] ?? ''));
	$orgemail = clean($orgemail);	
	$orgaddress = trim((string) ($_POST['orgaddress'] ?? ''));	
	$orgaddress = clean($orgaddress);

	$fieldfname = trim((string) ($_POST['fieldsupervisorfname'] ?? ''));	
	$fieldfname = clean($fieldfname);
	$fieldlname = trim((string) ($_POST['fieldsupervisorlname'] ?? ''));
	$fieldlname = clean($fieldlname);	
	$fieldtel = trim((string) ($_POST['fieldtel'] ?? ''));	
	$fieldtel = clean($fieldtel);
	$newfieldemail = trim((string) ($_POST['fieldemail'] ?? ''));
	$newfieldemail = clean($newfieldemail);	

	if ($orgname === '' || $orgtel === '' || $orgemail === '' || $orgaddress === '' || $fieldfname === '' || $fieldlname === '' || $fieldtel === '' || $newfieldemail === '') {
		redirectProfile($id, 'Please complete all placement and field supervisor fields.');
	}

	$idSafe = mysqli_real_escape_string($conn, $id);
	$orgnameSafe = mysqli_real_escape_string($conn, $orgname);
	$orgtelSafe = mysqli_real_escape_string($conn, $orgtel);
	$orgemailSafe = mysqli_real_escape_string($conn, $orgemail);
	$orgaddressSafe = mysqli_real_escape_string($conn, $orgaddress);
	$fieldfnameSafe = mysqli_real_escape_string($conn, $fieldfname);
	$fieldlnameSafe = mysqli_real_escape_string($conn, $fieldlname);
	$fieldtelSafe = mysqli_real_escape_string($conn, $fieldtel);
	$newfieldemailSafe = mysqli_real_escape_string($conn, $newfieldemail);

	$fusername = strtolower("".substr($fieldfname, 0,1)."".$fieldlname."");
	$fpass = "changeme".date('is');

	$studentName = "";
	$studentFirstName = "";

	$sql = "SELECT `student_id`, `fname`, `lname`, `univ_supervisor_id`, `f_supervisor_id`, `course`, `tel`, `email`, `placement_id` FROM `student` WHERE `student_id` = '".$idSafe."'";

	$result = mysqli_query($conn,$sql);
	while($row  = mysqli_fetch_array($result)){
		$studentName = $row['fname']." ".$row['lname'];
		$studentFirstName = $row['fname'];
		$placementid = $row['placement_id'];
		$fieldsupervisorid = $row['f_supervisor_id'];
	}

	if ($studentName === '') {
		redirectProfile($id, 'Student record was not found. Please sign in again.');
	}

	if (trim((string)$placementid) === '' || trim((string)$fieldsupervisorid) === '') {
		redirectProfile($id, 'Placement details are not linked to your profile yet. Use the Placement Details form first before editing.');
	}

	$placementidSafe = mysqli_real_escape_string($conn, $placementid);
	$fieldsupervisoridSafe = mysqli_real_escape_string($conn, $fieldsupervisorid);

	//read old supervisor details and send them an email
	$sql2 = "SELECT `f_supervisor_id`, `fname`, `lname`, `email` FROM `fieldsupervisor` WHERE `f_supervisor_id` = '".$fieldsupervisoridSafe."'";

	$result2  = mysqli_query($conn,$sql2);
	echo mysqli_error($conn);

	while($row = mysqli_fetch_array($result2)){
		$oldfieldemail = $row['email'];
		$oldfieldfname = $row['fname'];
		$oldfieldlname = $row['lname'];
	}
	
	//old supervisor message part

	$oldsubject = "Uganda Martyrs University - Online Internship Assessment Tool (Thank You)";
	$oldmessage = "Dear ".$oldfieldfname." ".$oldfieldlname.", <br><br>We are glad that you have been of great impact in supervising our student (".$studentName." - Registration Number: ".$id."). This email has been sent after ".$studentName." informed us about the change of his/her field supervisor details. <br><br> We are so greatful that you spared time in extending knowledge, skills to this student and also assess his/her abilities to work in the field. God richly bless you. <br><br>Best Regards, <br><br>Coordinator <br>Internship Program-Department of Computer Science and Information Systes <br>Uganda Martyrs University";

	//new supervisor message part
	$newsubject = "Uganda Martyrs University - Online Internship Assessment Tool (Your Login Details)";
	$loginUrl = umuAppBaseUrl().'/index.php';
	$newIntro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($fieldfname.' '.$fieldlname, ENT_QUOTES, 'UTF-8').'</strong>,</p>'
		.'<p style="margin:0;">Your supervision details have been updated for <strong>'.htmlspecialchars($studentName.' - '.$id, ENT_QUOTES, 'UTF-8').'</strong>. Please use the credentials below to access the portal and continue weekly assessments.</p>';
	$newmessage = umuBuildEmailTemplate(
		'Updated Field Supervisor Access Details',
		$newIntro,
		array(
			'Portal' => $loginUrl,
			'Student' => $studentName.' ('.$id.')',
			'Username' => $fusername,
			'Temporary Password' => $fpass
		),
		'Access Internship Portal',
		$loginUrl,
		'<p style="margin:0;">Coordinator<br>Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>'
	);

	$newmess = "hello";


	//update the placement table
	$sql3 = "UPDATE `internplacement` SET 
				`organisationname`='".$orgnameSafe."',
				`tel`='".$orgtelSafe."',
				`email`='".$orgemailSafe."',
				`location`='".$orgaddressSafe."' 
				WHERE `placement_id` = '".$placementidSafe."'";

	$result3 = mysqli_query($conn,$sql3);

	//update the field supervisor table
	$sql4 = "UPDATE `fieldsupervisor` SET 
									`fname`='".$fieldfnameSafe."',
									`lname`='".$fieldlnameSafe."',
									`organisation`='".$orgnameSafe."',
									`tel`='".$fieldtelSafe."',
									`email`='".$newfieldemailSafe."'
								WHERE `f_supervisor_id` = '".$fieldsupervisoridSafe."'";

	$result4 = mysqli_query($conn,$sql4);
	echo mysqli_error($conn);

	//update the users table for the new credentials
	$sql5 = "UPDATE `user` SET 
							`username`='".mysqli_real_escape_string($conn, $fusername)."',
							`password`='".mysqli_real_escape_string($conn, $fpass)."'
						WHERE `user_id` = '".$fieldsupervisoridSafe."'";

	$result5 = mysqli_query($conn,$sql5);

	if (!$result3 || !$result4 || !$result5) {
		redirectProfile($id, 'Profile update failed: '.mysqli_error($conn));
	}
	/*
     * SendPulse REST API Usage Example
     *
     * Documentation
     * https://login.sendpulse.com/manual/rest-api/
     * https://sendpulse.com/api
    */

   if (file_exists(__DIR__.'/vendor/autoload.php')) {
		require_once(__DIR__.'/vendor/autoload.php');
	}
	if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
		require_once(__DIR__.'/PHPMailer/src/Exception.php');
		require_once(__DIR__.'/PHPMailer/src/PHPMailer.php');
		require_once(__DIR__.'/PHPMailer/src/SMTP.php');
	}
	if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
		redirectProfile($id, 'Email library is not available. Placement details were saved, but email could not be sent.');
	}

				$mail = new \PHPMailer\PHPMailer\PHPMailer();
				configureSmtpMailer($mail);

			

				/* $mail->SetFrom('fost-internship@ucu.ac.ug','UCU Internship');
				$mail->AddAddress(" $oldfieldemail", "Internship@UCU");
				$mail->AddAddress("fostinterns2015@gmail.com"); 
				$mail->AddAddress("fost-internship@ucu.ac.ug"); 
				$mail->AddReplyTo("fost-internship@ucu.ac.ug", "fost-internship");

				$mail->WordWrap = 50;                                 // set word wrap to 50 characters
				$mail->AddAttachment("/var/tmp/file.tar.gz");         // add attachments
				$mail->AddAttachment("/tmp/image.jpg", "new.jpg");    // optional name
				$mail->IsHTML(true);                                  // set email format to HTML

				$mail->Subject = $oldsubject;
				$mail->Body    = $oldmessage;
				$mail->AltBody = "UCU Internship"; */

				$mail->AddAddress($newfieldemail, "Internship@UMU");
				$mail->AddAddress("briankasozi@gmail.com"); 
				$mail->AddAddress("dmusoke@umu.ac.ug"); 
				$mail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

				$mail->WordWrap = 50;                                 // set word wrap to 50 characters
				if (file_exists('/var/tmp/file.tar.gz')) {
					$mail->AddAttachment('/var/tmp/file.tar.gz');
				}
				if (file_exists('/tmp/image.jpg')) {
					$mail->AddAttachment('/tmp/image.jpg', 'new.jpg');
				}
				$mail->IsHTML(true);                                  // set email format to HTML

				$mail->Subject = $newsubject;
				$mail->Body    = $newmessage;
				$mail->AltBody = "Updated field supervisor access: ".$loginUrl." Username: ".$fusername." Password: ".$fpass;







				if ((string)SMTP_PASSWORD === '') {
					redirectProfile($id, 'Field supervisor details updated successfully. Email was skipped because SMTP password is not configured.');
				}

				if(!$mail->Send()) {
					redirectProfile($id, 'Field supervisor details updated successfully, but email could not be sent right now.');
				}

				redirectProfile($id, 'Your profile has been successfully updated and an email has been sent to your field supervisor.');

	function clean($string) {
	   $string = str_replace("'", "\\'", (string) $string); // Replaces all spaces with hyphens.
	   return $string;
	}
?>	
	</body>	
</html>