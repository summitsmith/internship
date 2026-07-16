<?php
	include('inactivity.php');
	if (!isset($_SESSION['id'])) {
		header('Location:index.php');
		exit;
	}

	include('dbconfig.php'); //establish connection to db
	require_once('constants/system-popup-response.php');
		
	$newactivity = isset($_POST['newactivity']) ? (string)$_POST['newactivity'] : '';
	$activityid = isset($_GET['activityid']) ? trim((string)$_GET['activityid']) : '';
	$id = trim((string)$_SESSION['id']);

	if ($id === '' || $activityid === '') {
		header('Location:index.php');
		exit;
	}

	$newactivity = clean($newactivity);
	$newactivitySafe = mysqli_real_escape_string($conn, $newactivity);
	$activityidSafe = mysqli_real_escape_string($conn, $activityid);
	$idSafe = mysqli_real_escape_string($conn, $id);

	$sql = "UPDATE `logbook`
			SET  `activities`  = '$newactivitySafe'
			WHERE id = '$activityidSafe' AND `student_id` = '$idSafe'";

	$result = mysqli_query($conn, $sql);
	echo mysqli_error($conn);

	if (mysqli_affected_rows($conn) < 1) {
		umuRenderSystemPopupResponse('Activity update failed or you are not allowed to edit this activity.', 'viewentry.php?id='.$id, 'Update Activity', 'Back', 'warning');
	}

	umuRenderSystemPopupResponse('Your Activity Has Been Updated. Click ok to Continue', 'viewentry.php?id='.$id, 'Update Activity', 'Continue', 'success');

	function clean($string) {
	   $string = str_replace("'", "\'", $string);
	   return $string;
	}
?>

	