<?php 
/*	include('dbconfig.php');
	$weeknumber = new SplFixedArray(12);
	
	$supervisor_id = $_GET['suid'];
	$student_id = $_GET['id'];
	
	
		echo "<script>";
		echo "	alert(\"Student id is = ".$student_id."\");";
	//	echo "	alert(\"Comment is = ".$comment."\");";
		echo "	alert(\"Supervisor id is = ".$supervisor_id."\");";
//		echo "	alert(\"weeknumber is = ".$weeknumber."\");";
		echo "</script>"; 
	
	$sql = "SELECT * FROM logbookcoments WHERE supervisorid = '".$supervisor_id."' AND studentid = '".$student_id."';";
	$result = mysqli_query($conn, $sql);
	
	while($row = mysqli_fetch_array($result)){
		array_push($weeknumber, $row['weeknumber']);
	}
	//print_r($weeknumber);
	for($i = 0; $i<12; $i++){
		if($weeknumber[$i] != ""){
			echo $weeknumber[$i];
			echo "<br>";
		}
	}*/
?>