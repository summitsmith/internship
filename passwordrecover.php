<?php


	require("dbconfig.php");
	require_once("constants/account-setup-email.php");

	//GET THE USERS details

	$id  = $_GET['id'];
	//$email = $_GET['email'];
	
	$recoverypassword = '';
	$error = '';
	if (umuCreatePasswordSetupToken($conn, $id, $recoverypassword, $error)) {
		echo $recoverypassword;
	} else {
		echo $error !== '' ? $error : 'Could not create password reset request.';
	}
?>
