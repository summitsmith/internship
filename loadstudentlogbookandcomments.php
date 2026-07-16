<html>
<head>

		<script>
			function load_js(){
				var head = document.getElementsByTagName('head')[0];
				var script =  document.createElement('script');
				script.type = 'text/javascript';
				script.src = 'js/plugins/jquery/jquery.min.js';
				
				var script2 =  document.createElement('script2');
				script2.type = 'text/javascript';
				script2.src = 'js/plugins/jquery/jquery-ui.min.js';
			
				var script3 =  document.createElement('script3');
				script3.type = 'text/javascript';
				script3.src = 'js/plugins/bootstrap/bootstrap.min.js';
				
				var script4 =  document.createElement('script4');
				script4.type = 'text/javascript';
				script4.src = 'js/plugins.js';
				
				var script5 =  document.createElement('script5');
				script5.type = 'text/javascript';
				script5.src = 'js/actions.js';
				
				var script6 =  document.createElement('script6');
				script6.type = 'text/javascript';
				script6.src = 'js/demo_dashboard.js';
				
				var script7 =  document.createElement('script7');
				script7.type = 'text/javascript';
				script7.src = 'js/plugins/datatables/jquery.dataTables.min.js';
				
				head.appendChild(script);
				head.appendChild(script2);
				head.appendChild(script3);
				head.appendChild(script4);
				head.appendChild(script5);
				head.appendChild(script6);
				head.appendChild(script7);
			}
			load_js();
		</script>
</head>
<body>
	<?php
	
		include('dbconfig.php');
		$id = $_GET['id'];
	//	echo $id;
//		$mystatement = "SELECT `dateofactivity`, `student_id`, `activities`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id` = '".$id."' GROUP BY `dateofactivity`;";
		$mystatement = "SELECT `dateofactivity`, `student_id`, `activities`, `attachment_path`, `attachment_name`, `weeknumber`, `dateofentry` FROM `logbook` WHERE `student_id`='".$id."' GROUP BY `dateofactivity`;";
		$myresult = mysqli_query($conn, $mystatement);
//	echo $mystatement;
		if(mysqli_num_rows($myresult)>0){	
			//	echo $mystatement;
			echo	"<div class=\"col-md-7\">";
			echo	"<table id=\"customers2\" class=\"table datatable\">";
		
			echo	" <thead>";
			echo	"     <tr>";
			echo	"      <th>Week Number</th>";
			echo	"        <th>Date</th>";
			echo	"       <th>Activity</th>";
			echo	"       <th>Attachment</th>";
			echo	"    </tr>";
			echo	" </thead>";
			echo	" <tbody>";										
			
				while($myrow = mysqli_fetch_array($myresult)){
					$dateofactivity = $myrow['dateofactivity'];
					$weeknumber = $myrow['weeknumber'];
					$activity = $myrow['activities'];
					$attachmentPath = isset($myrow['attachment_path']) ? trim((string)$myrow['attachment_path']) : '';
					$attachmentName = isset($myrow['attachment_name']) ? trim((string)$myrow['attachment_name']) : '';
					if ($attachmentName === '' && $attachmentPath !== '') {
						$attachmentName = basename($attachmentPath);
					}
					
					echo	"<tr>";
					echo	"	<td style=\"width:100px\">".$weeknumber."</td>";
					echo	"	<td style=\"width:150px\">".$dateofactivity."</td>";
					echo	"	<td>".$activity."</td>";
					if ($attachmentPath !== '') {
						echo	"	<td><a target=\"_blank\" rel=\"noopener\" href=\"".htmlspecialchars(str_replace('\\\\', '/', $attachmentPath), ENT_QUOTES, 'UTF-8')."\">".htmlspecialchars($attachmentName, ENT_QUOTES, 'UTF-8')."</a></td>";
					} else {
						echo	"	<td>-</td>";
					}
					echo	"</tr>";
				}	
				
			echo	"	</tbody>";
			echo	"</table>  ";
			echo	"</div>  ";
		}
		else if(mysqli_num_rows($myresult)<1){
		
				echo	"<h4>	No Available Activity</h4>";
		}	

		$sql = "SELECT `id`, `dateofentry`, `weeknumber`, `weekcomment`, `studentid`, `supervisorid` FROM `logbookcoments` WHERE `studentid` = '".$id."'";
		$result = mysqli_query($conn, $sql);

		echo	"	<div class=\"col-md-5\">";
		while($row = mysqli_fetch_array($result)){
			$weeknumber = $row['weeknumber'];
			$comment = $row['weekcomment'];
			$date = $row['dateofentry'];
			
			echo	"	<div class=\"row scRow\">";
			echo	"		<div class=\"col-md-12 scCol\">";

			echo	"			<div class=\"panel panel-info\" id=\"grid_block_5\">";
			echo	"				<div class=\"panel-heading\"> ";                                 
			echo	"					<h3 class=\"panel-title\">".$weeknumber."</h3>";
			echo	"					<h5 class=\"panel-title pull-right\"><span>Comment Made on: </span>".$date."</h5>";
			echo	"				</div>";
			echo	"				<div class=\"panel-body\">";
			echo	"					".$comment."";
			echo	"				</div>";
			echo	"			</div>";               

			echo	"		</div>";
			echo	"	</div>";			
		}
		echo	"	</div>";
?>
        <script type="text/javascript" src="js/plugins.js"></script>        
        <script type="text/javascript" src="js/actions.js"></script>
		
        <script type="text/javascript" src="js/demo_dashboard.js"></script>
		
        <script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>

<?php // include "constants/page-scripts.php"; ?><!--
        <script type="text/javascript" src="js/plugins/datatables/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="js/plugins/tableexport/tableExport.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jquery.base64.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/html2canvas.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/sprintf.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/jspdf.js"></script>
		<script type="text/javascript" src="js/plugins/tableexport/jspdf/libs/base64.js"></script>    -->
		
</body>
</html>