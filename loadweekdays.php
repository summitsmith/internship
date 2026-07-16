
<?php
	include('inactivity.php');
	if (!isset($_SESSION['id'])) {
		header('Location:index.php');
		exit;
	}

	include("dbconfig.php");
	$weeknumber  = isset($_GET['weeknum']) ? trim((string)$_GET['weeknum']) : '';
	$id = trim((string)$_SESSION['id']);
	if ($id === '' || $weeknumber === '') {
		exit;
	}
	$idSafe = mysqli_real_escape_string($conn, $id);
	$weekSafe = mysqli_real_escape_string($conn, $weeknumber);
	
	$days = array('Day 1','Day 2','Day 3','Day 4','Day 5','Day 6');

	$sql = "SELECT * FROM `logbook` WHERE `weeknumber`= '$weekSafe' AND `student_id` = '".$idSafe."' ORDER BY  `dateofactivity` ASC";

	$result = mysqli_query($conn, $sql);
	echo mysqli_error($conn);

	$enteredDays = array();

	while($row = mysqli_fetch_array($result) ){
		$dateofactivity = $row['dateofactivity'];
		array_push($enteredDays, $dateofactivity);
	}

	$days  = array_diff($days, $enteredDays);
	
	for($i = 0 ; $i<=5; $i++){
		if(isset($days[$i])){
			//echo "<option>".$days[$i]."</option>";
			echo "<li><a class=\"overme\"  onclick=\"updateWeekDays2('".$days[$i]."')\" href=\"#\">".$days[$i]."</a></li>";
		}
	}	
	
?>
 