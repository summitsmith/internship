<?php
	include('dbconfig.php');
	require_once('constants/system-popup-response.php');

	$id = $_GET['id'];
	$username = $_POST['username'];
	$password = $_POST['newpasswordconf'];

	$newusername = "";

	$sql = "UPDATE `user` SET `username`='".$username."',`password`='".$password."' WHERE `user_id` = '".$id."'";

	$result = mysqli_query($conn,$sql);
	echo mysqli_error($conn);

	echo "<script>";
	echo "	alert(\"Your Profile has been successfully Updated. Click ok to Continue.\");";
	echo "	document.location = \"index.php\";";
	umuRenderSystemPopupResponse('Your Profile has been successfully Updated. Click ok to Continue.', 'index.php', 'Update Login Details', 'Continue', 'success');