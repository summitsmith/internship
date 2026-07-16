<?php
session_start();
$stillLoggedIn = timeCheck();
echo $stillLoggedIn;

function timeCheck()
{
	$isAuthenticated = (!empty($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'])
		|| !empty($_SESSION['id'])
		|| !empty($_SESSION['userid'])
		|| !empty($_SESSION['user_id']);

	if(!$isAuthenticated)
	{
		session_unset();
		return true;
	}

	if(isset($_SESSION['loggedAt']) && isset($_SESSION['timeOut']))
	{
		require 'timeCheck.php';
		$hasSessionExpired = checkIfTimedOut();
		if($hasSessionExpired)
		{
			session_unset();
			return true;
		}
	}

	return false;
}
?>