<?php 
	include('dbconfig.php');
	require_once('constants/system-popup-response.php');

	$id = $_GET['id'];

	$fname = $_POST['firstname'];
	$lname = $_POST['lastname'];
	$tel = $_POST['studentphonenumber'];
	$email = $_POST['studentemail'];
	$course = $_POST['courseprogram'];

	$sql4 = "UPDATE `student` SET 
						`fname`='".$fname."',
						`lname`='".$lname."',
						`course`='".$course."',
						`tel`='".$tel."',
						`email`='".$email."'
					WHERE `student_id` = '".$id."'";

	//$result4 = mysqli_query($conn,$sql4);

	echo "<script>";
	echo "	alert(\"Your Profile has been successfully Updated. Click ok to Continue.\");";
	echo "	document.location = \"viewprofilestd.php?id=".$id."\";";
	umuRenderSystemPopupResponse('Your Profile has been successfully Updated. Click ok to Continue.', 'viewprofilestd.php?id='.$id, 'Update Profile', 'Continue', 'success');