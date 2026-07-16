<html>
<head>

	<?php
		$id = $_GET['id'];
		$_SESSION["id"] = $id;
	?>
</head>
	<body>
		<script type="text/javascript">
		//	alert("Hello now");
		</script>
	<?php
			include('dbconfig.php'); //establish connection to db
			require_once('constants/account-setup-email.php');
			require_once('constants/system-popup-response.php');
			
			//$firstname = $_POST['firstname']; //lastname is an id in the html file
		//	$date = $_POST['date'];
			$comment = $_POST['commentarea'];			
			$weeknumber = $_POST['weeknumber'];
			$student_id = $_POST['studentidhere2'];
			$supervisor_id = $_GET['id'];
			
			/*
				echo "<script>";
				echo "	alert(\"Student id is = ".$student_id."\");";
				echo "	alert(\"Comment is = ".$comment."\");";
				echo "	alert(\"Supervisor id is = ".$supervisor_id."\");";
				echo "	alert(\"weeknumber is = ".$weeknumber."\");";
				echo "</script>"; */				
				
				//insert into the users table
			//	INSERT INTO `logbookcoments`(`id`, `dateofentry`, `weeknumber`, `weekcomment`, `studentid`, `supervisorid`)
				$sql = "INSERT INTO `logbookcoments`(`dateofentry`, `weeknumber`, `weekcomment`, `studentid`, `supervisorid`) 
				VALUES 
				(CURRENT_DATE, '$weeknumber', '$comment ','$student_id','$supervisor_id')";
							
				//inert into the fieldsupervisor table
				$result = mysqli_query($conn, $sql); //runs the sql statement				
				echo mysqli_error($conn);

				$emailNotice = 'Notification email status: not sent (student email missing/invalid).';
				if ($result) {
					$studentSafe = mysqli_real_escape_string($conn, (string)$student_id);
					$supervisorSafe = mysqli_real_escape_string($conn, (string)$supervisor_id);
					$notifySql = "SELECT s.fname AS student_fname, s.lname AS student_lname, s.email AS student_email, f.fname AS supervisor_fname, f.lname AS supervisor_lname FROM student s LEFT JOIN fieldsupervisor f ON f.f_supervisor_id = '".$supervisorSafe."' WHERE s.student_id = '".$studentSafe."' LIMIT 1";
					$notifyRes = mysqli_query($conn, $notifySql);
					if ($notifyRes && mysqli_num_rows($notifyRes) > 0) {
						$notifyRow = mysqli_fetch_assoc($notifyRes);
						$studentEmail = isset($notifyRow['student_email']) ? trim((string)$notifyRow['student_email']) : '';
						$studentName = trim(((string)(isset($notifyRow['student_fname']) ? $notifyRow['student_fname'] : '')).' '.((string)(isset($notifyRow['student_lname']) ? $notifyRow['student_lname'] : '')));
						$supervisorName = trim(((string)(isset($notifyRow['supervisor_fname']) ? $notifyRow['supervisor_fname'] : '')).' '.((string)(isset($notifyRow['supervisor_lname']) ? $notifyRow['supervisor_lname'] : '')));

						if ($studentEmail !== '' && filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
							$actionUrl = umuAppBaseUrl().'/viewcomments.php?id='.urlencode((string)$student_id);
							$intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentName !== '' ? $studentName : 'Student', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
								.'<p style="margin:0;">Your field supervisor has added a new logbook comment.</p>';
							$mailError = '';
							if (umuSendSystemNotificationEmail(
								$studentEmail,
								$studentName,
								'New Supervisor Comment - Internship System',
								'New Field Supervisor Comment',
								$intro,
								array(
									'Week' => (string)$weeknumber,
									'Supervisor' => ($supervisorName !== '' ? $supervisorName : $supervisor_id),
									'Comment' => (string)$comment
								),
								'View Comments',
								$actionUrl,
								'A new supervisor comment was added for '.$weeknumber.'.',
								$mailError
							)) {
								$emailNotice = 'Notification email status: sent to student.';
							} else {
								$emailNotice = 'Notification email status: failed to send to student.';
							}
						}
					}
				}
				
				//reload the sign up page of success page
				umuRenderSystemPopupResponse('Hello you have successfully added a Comment. Click ok to Continue' . "\n" . $emailNotice, 'viewcommentsfieldsupervisor.php?id='.$id, 'Add Comment', 'Continue', 'success');
			
		?>	
	</body>
	
	
</html>