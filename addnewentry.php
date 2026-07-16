<html>
<head>
</head>
	<body>
		<?php
			include('inactivity.php');
			include('dbconfig.php'); //establish connection to db
			require_once('constants/account-setup-email.php');
			require_once('constants/system-popup-response.php');

			if (!isset($_SESSION['id'])) {
				echo "<script>window.location='index.php';</script>";
				exit;
			}

			$sessionStudentId = trim((string)$_SESSION['id']);
			if ($sessionStudentId === '') {
				echo "<script>window.location='index.php';</script>";
				exit;
			}

			$date = isset($_POST['date']) ? trim((string)$_POST['date']) : '';
			$activity = isset($_POST['activity']) ? trim((string)$_POST['activity']) : '';
			$weeknumber = isset($_POST['weeknumber']) ? trim((string)$_POST['weeknumber']) : '';
			$id = $sessionStudentId;

			$activity = clean($activity);

			if (strlen($date) > 0 && strlen($activity) > 0 && strlen($weeknumber) > 0 && strlen($id) > 0) {
				if (!ensureLogbookAttachmentColumns($conn)) {
					umuRenderSystemPopupResponse('Logbook attachment fields could not be prepared. Please contact admin.', 'viewentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'danger');
				}

				$idSafe = mysqli_real_escape_string($conn, $id);
				$dateSafe = mysqli_real_escape_string($conn, $date);
				$activitySafe = mysqli_real_escape_string($conn, $activity);
				$weekSafe = mysqli_real_escape_string($conn, $weeknumber);

				$attachmentRelativePath = '';
				$attachmentOriginalName = '';
				if (isset($_FILES['uploadedFile']) && is_array($_FILES['uploadedFile']) && (int)$_FILES['uploadedFile']['error'] !== UPLOAD_ERR_NO_FILE) {
					$fileError = (int)$_FILES['uploadedFile']['error'];
					if ($fileError !== UPLOAD_ERR_OK) {
						umuRenderSystemPopupResponse('Attachment upload failed. Please try again.', 'newentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'warning');
					}

					$originalName = isset($_FILES['uploadedFile']['name']) ? trim((string)$_FILES['uploadedFile']['name']) : '';
					$tmpPath = isset($_FILES['uploadedFile']['tmp_name']) ? (string)$_FILES['uploadedFile']['tmp_name'] : '';
					$fileSize = isset($_FILES['uploadedFile']['size']) ? (int)$_FILES['uploadedFile']['size'] : 0;

					$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
					$allowedExtensions = array('jpg', 'jpeg', 'png', 'bmp', 'pdf', 'doc', 'docx', 'xls', 'xlsx');
					if ($extension === '' || !in_array($extension, $allowedExtensions, true)) {
						umuRenderSystemPopupResponse('Invalid attachment type. Allowed: .jpg, .jpeg, .png, .bmp, .pdf, .doc, .docx, .xls, .xlsx', 'newentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'warning');
					}

					$maxSize = 10 * 1024 * 1024;
					if ($fileSize <= 0 || $fileSize > $maxSize) {
						umuRenderSystemPopupResponse('Attachment must be between 1 byte and 10MB.', 'newentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'warning');
					}

					$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'Uploads' . DIRECTORY_SEPARATOR . 'logbook';
					if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true)) {
						umuRenderSystemPopupResponse('Could not create upload directory for attachments.', 'newentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'danger');
					}

					$safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '', $id);
					if ($safeBase === '') {
						$safeBase = 'student';
					}

					$storedName = 'logbook_' . $safeBase . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
					$destination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedName;

					if (!is_uploaded_file($tmpPath) || !move_uploaded_file($tmpPath, $destination)) {
						umuRenderSystemPopupResponse('Attachment upload failed while saving the file.', 'newentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'danger');
					}

					$attachmentRelativePath = 'Uploads/logbook/' . $storedName;
					$attachmentOriginalName = basename($originalName);
				}

				$attachmentPathSql = $attachmentRelativePath === '' ? 'NULL' : "'" . mysqli_real_escape_string($conn, $attachmentRelativePath) . "'";
				$attachmentNameSql = $attachmentOriginalName === '' ? 'NULL' : "'" . mysqli_real_escape_string($conn, $attachmentOriginalName) . "'";

				$sql = "INSERT INTO `logbook`(`dateofactivity`, `student_id`, `activities`, `attachment_path`, `attachment_name`, `weeknumber`, `dateofentry`) VALUES ('".$dateSafe."','".$idSafe."','".$activitySafe."',".$attachmentPathSql.",".$attachmentNameSql.",'".$weekSafe."', NOW())";

				$result = mysqli_query($conn, $sql);

				if (!$result) {
					umuRenderSystemPopupResponse('Failed to save activity. ' . mysqli_error($conn), 'viewentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'danger');
				}

				$emailNotice = 'Notification email status: not sent (no assigned field supervisor email).';
				$notifySql = "SELECT s.fname AS student_fname, s.lname AS student_lname, fs.f_supervisor_id, fs.fname AS supervisor_fname, fs.lname AS supervisor_lname, fs.email AS supervisor_email FROM student s LEFT JOIN fieldsupervisor fs ON fs.f_supervisor_id = s.f_supervisor_id WHERE s.student_id = '".$idSafe."' LIMIT 1";
				$notifyRes = mysqli_query($conn, $notifySql);

				if ($notifyRes && mysqli_num_rows($notifyRes) > 0) {
					$notifyRow = mysqli_fetch_assoc($notifyRes);
					$supervisorEmail = isset($notifyRow['supervisor_email']) ? trim((string)$notifyRow['supervisor_email']) : '';
					$supervisorName = trim(((string)(isset($notifyRow['supervisor_fname']) ? $notifyRow['supervisor_fname'] : '')).' '.((string)(isset($notifyRow['supervisor_lname']) ? $notifyRow['supervisor_lname'] : '')));
					$studentName = trim(((string)(isset($notifyRow['student_fname']) ? $notifyRow['student_fname'] : '')).' '.((string)(isset($notifyRow['student_lname']) ? $notifyRow['student_lname'] : '')));

					if ($supervisorEmail !== '' && filter_var($supervisorEmail, FILTER_VALIDATE_EMAIL)) {
						$actionUrl = umuAppBaseUrl().'/fieldsupervisor_dashbord.php?id='.urlencode((string)(isset($notifyRow['f_supervisor_id']) ? $notifyRow['f_supervisor_id'] : ''));
						$intro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($supervisorName !== '' ? $supervisorName : 'Supervisor', ENT_QUOTES, 'UTF-8').'</strong>,</p>'
							.'<p style="margin:0;">A student under your supervision has submitted a new logbook activity.</p>';

						$mailError = '';
						if (umuSendSystemNotificationEmail(
							$supervisorEmail,
							$supervisorName,
							'Student Activity Update - Internship System',
							'New Student Activity Submitted',
							$intro,
							array(
								'Student' => ($studentName !== '' ? $studentName : $id),
								'Student ID' => (string)$id,
								'Week' => (string)$weeknumber,
								'Day' => (string)$date,
								'Activity' => (string)$activity
							),
							'Open Dashboard',
							$actionUrl,
							'Student '.$id.' submitted a new activity for '.$weeknumber.' ('.$date.').',
							$mailError
						)) {
							$emailNotice = 'Notification email status: sent to field supervisor.';
						} else {
							$emailNotice = 'Notification email status: failed to send to field supervisor.';
						}
					}
				}

				umuRenderSystemPopupResponse('Hello you have successfully added a newentry. Click ok to Continue' . "\n" . $emailNotice, 'viewentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Continue', 'success');
			}

			umuRenderSystemPopupResponse('Sorry! Blank activities can not be submitted.', 'viewentry.php?id=' . rawurlencode($id), 'Add New Entry', 'Back', 'warning');

			function clean($string) {
				$string = str_replace("'", "\\'", (string)$string);
				return $string;
			}

			function ensureLogbookAttachmentColumns($conn) {
				$requiredColumns = array(
					'attachment_path' => "ALTER TABLE `logbook` ADD `attachment_path` VARCHAR(255) NULL AFTER `activities`",
					'attachment_name' => "ALTER TABLE `logbook` ADD `attachment_name` VARCHAR(255) NULL AFTER `attachment_path`"
				);

				foreach ($requiredColumns as $column => $alterSql) {
					$checkSql = "SHOW COLUMNS FROM `logbook` LIKE '" . mysqli_real_escape_string($conn, $column) . "'";
					$checkRes = mysqli_query($conn, $checkSql);
					if (!$checkRes) {
						return false;
					}
					if (mysqli_num_rows($checkRes) < 1) {
						if (!mysqli_query($conn, $alterSql)) {
							return false;
						}
					}
				}

				return true;
			}
		?>
	</body>
</html>