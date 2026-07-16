<html>
	<head>
		<?php
			$id = $_GET['id'];
			$_SESSION["id"] = $id;
		?>
	</head>
	<body><!--
		<script type="text/javascript">
			alert("Hello now");
		</script>-->
		<?php
			include('dbconfig.php'); //establish connection to db
			$sql = "update student set univ_supervisor_id = ''";

			$result = mysqli_query($conn, $sql);
			header("Location:assignsupervisors.php?id=".$id."");
		?>	
	</body>
	
	
</html>