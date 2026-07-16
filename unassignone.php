<html>
	<head>
		<?php
			$id = $_GET['id'];
			$_SESSION["id"] = $id;
		?>
	</head>
	<body>
		<?php
			include('dbconfig.php'); //establish connection to db

			$regno = $_GET['reg'];
			$sql = "update student set univ_supervisor_id = '' where student_id = '".$regno."'";

			$result = mysqli_query($conn, $sql);
			header("Location:assignsupervisors.php?id=".$id."");
		?>	
	</body>
	
	
</html>