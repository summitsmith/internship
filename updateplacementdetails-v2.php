<html>
<head>

</head>
<body>

<?php 
	include('dbconfig.php');
	require_once('constants/email-template.php');
	require_once('constants/mail-config.php');
	require_once('constants/system-popup-response.php');
	require_once('constants/account-setup-email.php');

	function redirectProfile($id, $message) {
		umuRenderSystemPopupResponse($message, 'viewprofilestd.php?id='.rawurlencode((string) $id), 'Update Placement', 'Continue', 'info');
	}

	function normalizeCoordinate($value, $min, $max) {
		$value = trim((string)$value);
		if ($value === '' || !is_numeric($value)) {
			return null;
		}
		$number = (float)$value;
		if ($number < $min || $number > $max) {
			return null;
		}
		return $number;
	}

	function ensurePlacementGeoTable($conn) {
		$sql = "CREATE TABLE IF NOT EXISTS `placement_geolocation` (
					`id` INT(11) NOT NULL AUTO_INCREMENT,
					`placement_id` VARCHAR(30) NOT NULL,
					`latitude` DECIMAL(10,7) NOT NULL,
					`longitude` DECIMAL(10,7) NOT NULL,
					`picked_address` VARCHAR(500) DEFAULT NULL,
					`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
					`updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
					PRIMARY KEY (`id`),
					UNIQUE KEY `uniq_placement_geolocation_placement` (`placement_id`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

		return mysqli_query($conn, $sql);
	}

	function ensureFieldSupervisorSchema($conn) {
		$ok = true;

		$ok = $ok && mysqli_query($conn, "ALTER TABLE `fieldsupervisor` MODIFY `organisation` VARCHAR(120) NOT NULL");
		$ok = $ok && mysqli_query($conn, "ALTER TABLE `fieldsupervisor` MODIFY `tel` VARCHAR(50) NOT NULL");
		$ok = $ok && mysqli_query($conn, "ALTER TABLE `fieldsupervisor` MODIFY `email` VARCHAR(230) NOT NULL");

		return $ok;
	}

	function ensureInternPlacementColumns($conn) {
		$columns = array(
			'placement_end_date' => "ALTER TABLE `internplacement` ADD `placement_end_date` DATE NULL AFTER `location`",
			'attachment_letter_path' => "ALTER TABLE `internplacement` ADD `attachment_letter_path` VARCHAR(255) NULL AFTER `placement_end_date`",
			'attachment_letter_name' => "ALTER TABLE `internplacement` ADD `attachment_letter_name` VARCHAR(255) NULL AFTER `attachment_letter_path`"
		);

		foreach ($columns as $columnName => $alterSql) {
			$checkSql = "SHOW COLUMNS FROM `internplacement` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
			$checkResult = mysqli_query($conn, $checkSql);
			if (!$checkResult) {
				return false;
			}
			if (mysqli_num_rows($checkResult) === 0) {
				if (!mysqli_query($conn, $alterSql)) {
					return false;
				}
			}
		}

		return true;
	}

	function ensureStudentPlacementLetterColumns($conn) {
		$columns = array(
			'placement_letter_path' => "ALTER TABLE `student` ADD `placement_letter_path` VARCHAR(255) NULL AFTER `placement_id`",
			'placement_letter_name' => "ALTER TABLE `student` ADD `placement_letter_name` VARCHAR(255) NULL AFTER `placement_letter_path`"
		);

		foreach ($columns as $columnName => $alterSql) {
			$checkSql = "SHOW COLUMNS FROM `student` LIKE '".mysqli_real_escape_string($conn, $columnName)."'";
			$checkResult = mysqli_query($conn, $checkSql);
			if (!$checkResult) {
				return false;
			}
			if (mysqli_num_rows($checkResult) === 0) {
				if (!mysqli_query($conn, $alterSql)) {
					return false;
				}
			}
		}

		return true;
	}

	$id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
	if ($id === '') {
		redirectProfile('', 'Invalid request: missing student ID.');
	}

	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		redirectProfile($id, 'Invalid request. Please submit placement details from the profile form.');
	}

	if (!ensureFieldSupervisorSchema($conn)) {
		redirectProfile($id, 'Could not prepare field supervisor table for updates: '.mysqli_error($conn));
	}

	if (!ensureInternPlacementColumns($conn)) {
		redirectProfile($id, 'Could not prepare placement table for end-date/letter updates: '.mysqli_error($conn));
	}

	if (!ensureStudentPlacementLetterColumns($conn)) {
		redirectProfile($id, 'Could not prepare student table for unique placement letters: '.mysqli_error($conn));
	}
	$placementid = "";
	$fieldsupervisorid = "";
	$createdFieldUser = false;
	$oldfieldemail = "";
	$oldfieldfname = "";
	$oldfieldlname = "";

	$orgname = trim((string) ($_POST['orgname'] ?? ''));	
	$orgname = clean($orgname);	
	$orgtel = trim((string) ($_POST['orgtel'] ?? ''));	
	$orgtel = clean($orgtel);	
	$orgemail = trim((string) ($_POST['orgemail'] ?? ''));
	$orgemail = clean($orgemail);	
	$orgaddress = trim((string) ($_POST['orgaddress'] ?? ''));	
	$orgaddress = clean($orgaddress);

	$fieldfname = trim((string) ($_POST['fieldsupervisorfname'] ?? ''));	
	$fieldfname = clean($fieldfname);
	$fieldlname = trim((string) ($_POST['fieldsupervisorlname'] ?? ''));
	$fieldlname = clean($fieldlname);	
	$fieldtel = trim((string) ($_POST['fieldtel'] ?? ''));	
	$fieldtel = clean($fieldtel);
	$newfieldemail = trim((string) ($_POST['fieldemail'] ?? ''));
	$newfieldemail = clean($newfieldemail);	
	$mapLatitude = normalizeCoordinate($_POST['map_latitude'] ?? '', -90, 90);
	$mapLongitude = normalizeCoordinate($_POST['map_longitude'] ?? '', -180, 180);
	$mapLocationLabel = trim((string) ($_POST['map_location_label'] ?? ''));
	$placementEndDate = trim((string) ($_POST['placement_end_date'] ?? ''));

	$placementEndDateObj = DateTime::createFromFormat('Y-m-d', $placementEndDate);
	if ($placementEndDate === '' || !($placementEndDateObj instanceof DateTime) || $placementEndDateObj->format('Y-m-d') !== $placementEndDate) {
		redirectProfile($id, 'Please provide a valid placement end date.');
	}

	if ($orgname === '' || $orgtel === '' || $orgemail === '' || $orgaddress === '' || $fieldfname === '' || $fieldlname === '' || $fieldtel === '' || $newfieldemail === '') {
		redirectProfile($id, 'Please complete all placement and field supervisor fields.');
	}

	if ($mapLatitude === null || $mapLongitude === null) {
		redirectProfile($id, 'Please pick a valid placement point on the map before saving.');
	}

	$idSafe = mysqli_real_escape_string($conn, $id);
	$orgnameSafe = mysqli_real_escape_string($conn, $orgname);
	$orgtelSafe = mysqli_real_escape_string($conn, $orgtel);
	$orgemailSafe = mysqli_real_escape_string($conn, $orgemail);
	$orgaddressSafe = mysqli_real_escape_string($conn, $orgaddress);
	$fieldfnameSafe = mysqli_real_escape_string($conn, $fieldfname);
	$fieldlnameSafe = mysqli_real_escape_string($conn, $fieldlname);
	$fieldtelSafe = mysqli_real_escape_string($conn, $fieldtel);
	$newfieldemailSafe = mysqli_real_escape_string($conn, $newfieldemail);
	$placementEndDateSafe = mysqli_real_escape_string($conn, $placementEndDate);

	$newAttachmentLetterPath = '';
	$newAttachmentLetterName = '';
	$hasNewAttachmentLetter = false;
	$uploadedLetterDestination = '';
	if (isset($_FILES['placement_attachment_letter']) && is_array($_FILES['placement_attachment_letter']) && (int)$_FILES['placement_attachment_letter']['error'] !== UPLOAD_ERR_NO_FILE) {
		$upload = $_FILES['placement_attachment_letter'];
		$uploadError = isset($upload['error']) ? (int)$upload['error'] : UPLOAD_ERR_NO_FILE;
		if ($uploadError !== UPLOAD_ERR_OK) {
			redirectProfile($id, 'Attachment letter upload failed. Please try again.');
		}

		$originalName = isset($upload['name']) ? trim((string)$upload['name']) : '';
		$tmpPath = isset($upload['tmp_name']) ? (string)$upload['tmp_name'] : '';
		$fileSize = isset($upload['size']) ? (int)$upload['size'] : 0;
		$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
		$allowedExtensions = array('pdf', 'jpg', 'jpeg', 'png');

		if ($originalName === '' || !in_array($extension, $allowedExtensions, true)) {
			redirectProfile($id, 'Invalid attachment letter type. Allowed: .pdf, .jpg, .jpeg, .png');
		}
		if ($fileSize <= 0 || $fileSize > (10 * 1024 * 1024)) {
			redirectProfile($id, 'Attachment letter must be between 1 byte and 10MB.');
		}

		$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'Uploads';
		if (!is_dir($uploadDirectory)) {
			redirectProfile($id, 'Upload folder is missing. Please create the existing Uploads folder in the Intern directory.');
		}
		if (!is_writable($uploadDirectory)) {
			redirectProfile($id, 'Uploads folder is not writable for placement letters.');
		}

		$token = '';
		try {
			$token = bin2hex(random_bytes(4));
		} catch (Exception $e) {
			$token = substr(md5(uniqid('', true)), 0, 8);
		}

		$storedName = 'placement_letter_' . preg_replace('/[^a-zA-Z0-9]/', '', $id) . '_' . date('YmdHis') . '_' . $token . '.' . $extension;
		$uploadedLetterDestination = $uploadDirectory . DIRECTORY_SEPARATOR . $storedName;
		if (!is_uploaded_file($tmpPath) || !move_uploaded_file($tmpPath, $uploadedLetterDestination)) {
			redirectProfile($id, 'Attachment letter upload failed while saving the file.');
		}

		$newAttachmentLetterPath = 'Uploads/' . $storedName;
		$newAttachmentLetterName = basename($originalName);
		$hasNewAttachmentLetter = true;
	}

	// Keep supervisor login aligned to entered email for consistency across flows.
	$fusername = $newfieldemail;
	$fpass = "changeme".date('is');

	$studentName = "";
	$studentFirstName = "";
	$studentEmail = "";

	$sql = "SELECT `student_id`, `fname`, `lname`, `univ_supervisor_id`, `f_supervisor_id`, `course`, `tel`, `email`, `placement_id` FROM `student` WHERE `student_id` = '".$idSafe."'";

	$result = mysqli_query($conn,$sql);
	while($row  = mysqli_fetch_array($result)){
		$studentName = $row['fname']." ".$row['lname'];
		$studentFirstName = $row['fname'];
		$studentEmail = isset($row['email']) ? trim((string)$row['email']) : '';
		$placementid = $row['placement_id'];
		$fieldsupervisorid = $row['f_supervisor_id'];
	}

	if ($studentName === '') {
		redirectProfile($id, 'Student record was not found. Please sign in again.');
	}

	// Backfill legacy/missing placement linkage so students can still edit details.
	if (trim((string)$placementid) === '') {
		$findPlacementSql = "SELECT `placement_id` FROM `internplacement` WHERE `email`='".$orgemailSafe."' ORDER BY `placement_id` DESC LIMIT 1";
		$findPlacementRes = mysqli_query($conn, $findPlacementSql);
		if ($findPlacementRes && ($foundPlacement = mysqli_fetch_assoc($findPlacementRes))) {
			$placementid = trim((string)$foundPlacement['placement_id']);
		}

		if ($placementid === '') {
			$nextPlacement = 1;
			$maxPlacementRes = mysqli_query($conn, "SELECT `placement_id` FROM `internplacement` ORDER BY `placement_id` DESC LIMIT 1");
			if ($maxPlacementRes && ($maxPlacementRow = mysqli_fetch_assoc($maxPlacementRes)) && !empty($maxPlacementRow['placement_id'])) {
				$nextPlacement = (int) preg_replace('/\D/', '', (string)$maxPlacementRow['placement_id']) + 1;
			}
			$placementid = 'P'.str_pad((string)$nextPlacement, 4, '0', STR_PAD_LEFT);
			$newPlacementIdSafe = mysqli_real_escape_string($conn, $placementid);
			$createPlacementSql = "INSERT INTO `internplacement`(`placement_id`,`organisationname`,`tel`,`email`,`location`) VALUES ('".$newPlacementIdSafe."','".$orgnameSafe."','".$orgtelSafe."','".$orgemailSafe."','".$orgaddressSafe."')";
			if (!mysqli_query($conn, $createPlacementSql)) {
				redirectProfile($id, 'Could not create missing placement link: '.mysqli_error($conn));
			}
		}
	}

	// Backfill legacy/missing field supervisor linkage so students can still edit details.
	if (trim((string)$fieldsupervisorid) === '') {
		$findSupervisorSql = "SELECT `f_supervisor_id` FROM `fieldsupervisor` WHERE `email`='".$newfieldemailSafe."' ORDER BY `f_supervisor_id` DESC LIMIT 1";
		$findSupervisorRes = mysqli_query($conn, $findSupervisorSql);
		if ($findSupervisorRes && ($foundSupervisor = mysqli_fetch_assoc($findSupervisorRes))) {
			$fieldsupervisorid = trim((string)$foundSupervisor['f_supervisor_id']);
		}

		if ($fieldsupervisorid === '') {
			$existingFsUserId = '';
			$existingFsUserRes = mysqli_query($conn, "SELECT `user_id` FROM `user` WHERE `designation`='fieldsupervisor' AND `username`='".$newfieldemailSafe."' LIMIT 1");
			if ($existingFsUserRes && ($existingFsUserRow = mysqli_fetch_assoc($existingFsUserRes))) {
				$existingFsUserId = trim((string)$existingFsUserRow['user_id']);
			}

			if ($existingFsUserId !== '') {
				$fieldsupervisorid = $existingFsUserId;
			} else {
				$maxFromField = 0;
				$maxFromUser = 0;

				$maxSupervisorRes = mysqli_query($conn, "SELECT `f_supervisor_id` FROM `fieldsupervisor` ORDER BY `f_supervisor_id` DESC LIMIT 1");
				if ($maxSupervisorRes && ($maxSupervisorRow = mysqli_fetch_assoc($maxSupervisorRes)) && !empty($maxSupervisorRow['f_supervisor_id'])) {
					$maxFromField = (int) preg_replace('/\D/', '', (string)$maxSupervisorRow['f_supervisor_id']);
				}

				$maxUserRes = mysqli_query($conn, "SELECT `user_id` FROM `user` WHERE `user_id` LIKE 'F%' ORDER BY `user_id` DESC LIMIT 1");
				if ($maxUserRes && ($maxUserRow = mysqli_fetch_assoc($maxUserRes)) && !empty($maxUserRow['user_id'])) {
					$maxFromUser = (int) preg_replace('/\D/', '', (string)$maxUserRow['user_id']);
				}

				$nextSupervisor = max($maxFromField, $maxFromUser) + 1;
				while (true) {
					$candidateId = 'F'.str_pad((string)$nextSupervisor, 4, '0', STR_PAD_LEFT);
					$candidateIdSafe = mysqli_real_escape_string($conn, $candidateId);
					$collisionRes = mysqli_query($conn, "SELECT 1 FROM `user` WHERE `user_id`='".$candidateIdSafe."' LIMIT 1");
					if (!$collisionRes || mysqli_num_rows($collisionRes) === 0) {
						$fieldsupervisorid = $candidateId;
						break;
					}
					$nextSupervisor++;
				}

				$fieldsupervisoridInsertSafe = mysqli_real_escape_string($conn, $fieldsupervisorid);
				$fusernameSafe = mysqli_real_escape_string($conn, $fusername);
				$fpassSafe = mysqli_real_escape_string($conn, $fpass);
				$createFsUserSql = "INSERT INTO `user`(`user_id`,`username`,`password`,`designation`) VALUES ('".$fieldsupervisoridInsertSafe."','".$fusernameSafe."','".$fpassSafe."','fieldsupervisor')";
				if (!mysqli_query($conn, $createFsUserSql)) {
					redirectProfile($id, 'Could not create missing field supervisor login: '.mysqli_error($conn));
				}
				$createdFieldUser = true;
			}

			$fieldsupervisoridInsertSafe = mysqli_real_escape_string($conn, $fieldsupervisorid);
			$placementidForSupervisorSafe = mysqli_real_escape_string($conn, $placementid);
			$createSupervisorSql = "INSERT INTO `fieldsupervisor`(`f_supervisor_id`,`fname`,`lname`,`organisation`,`tel`,`email`,`status`,`placement_id`) VALUES ('".$fieldsupervisoridInsertSafe."','".$fieldfnameSafe."','".$fieldlnameSafe."','".$orgnameSafe."','".$fieldtelSafe."','".$newfieldemailSafe."','pending','".$placementidForSupervisorSafe."')";
			if (!mysqli_query($conn, $createSupervisorSql)) {
				redirectProfile($id, 'Could not create missing field supervisor record: '.mysqli_error($conn));
			}
		}
	}

	$placementidSafe = mysqli_real_escape_string($conn, $placementid);
	$fieldsupervisoridSafe = mysqli_real_escape_string($conn, $fieldsupervisorid);

	//read old supervisor details and send them an email
	$sql2 = "SELECT `f_supervisor_id`, `fname`, `lname`, `email` FROM `fieldsupervisor` WHERE `f_supervisor_id` = '".$fieldsupervisoridSafe."'";

	$result2  = mysqli_query($conn,$sql2);

	while($row = mysqli_fetch_array($result2)){
		$oldfieldemail = $row['email'];
		$oldfieldfname = $row['fname'];
		$oldfieldlname = $row['lname'];
	}
	
	//old supervisor message part

	$oldsubject = "Uganda Martyrs University - Online Internship Assessment Tool (Thank You)";
	$oldmessage = "Dear ".$oldfieldfname." ".$oldfieldlname.", <br><br>We are glad that you have been of great impact in supervising our student (".$studentName." - Registration Number: ".$id."). This email has been sent after ".$studentName." informed us about the change of his/her field supervisor details. <br><br> We are so greatful that you spared time in extending knowledge, skills to this student and also assess his/her abilities to work in the field. God richly bless you. <br><br>Best Regards, <br><br>Coordinator <br>Internship Program-Department of Computer Science and Information Systes <br>Uganda Martyrs University";

	//new supervisor message part
	$newsubject = "Uganda Martyrs University - Online Internship Assessment Tool (Profile Update)";
	$loginUrl = umuAppBaseUrl().'/index.php';
	$newIntro = '<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($fieldfname.' '.$fieldlname, ENT_QUOTES, 'UTF-8').'</strong>,</p>'
		.'<p style="margin:0;">Your supervision details have been updated for <strong>'.htmlspecialchars($studentName.' - '.$id, ENT_QUOTES, 'UTF-8').'</strong>. Please use the credentials below to access the portal and continue weekly assessments.</p>';
	$newmessage = umuBuildEmailTemplate(
		'Updated Field Supervisor Details',
		$newIntro,
		array(
			'Portal' => $loginUrl,
			'Student' => $studentName.' ('.$id.')',
			'Username' => $fusername
		),
		'Access Internship Portal',
		$loginUrl,
		'<p style="margin:0;">Coordinator<br>Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>'
	);

	$newmess = "hello";


	// Placement letter is student-specific (not shared per placement)
	$existingLetterPath = '';
	$existingLetterName = '';
	$existingLetterSql = "SELECT `placement_letter_path`, `placement_letter_name` FROM `student` WHERE `student_id`='".$idSafe."' LIMIT 1";
	$existingLetterRes = mysqli_query($conn, $existingLetterSql);
	if ($existingLetterRes && ($existingLetterRow = mysqli_fetch_assoc($existingLetterRes))) {
		$existingLetterPath = isset($existingLetterRow['placement_letter_path']) ? trim((string)$existingLetterRow['placement_letter_path']) : '';
		$existingLetterName = isset($existingLetterRow['placement_letter_name']) ? trim((string)$existingLetterRow['placement_letter_name']) : '';
	}
	if ($existingLetterPath === '') {
		$legacyLetterSql = "SELECT `attachment_letter_path`, `attachment_letter_name` FROM `internplacement` WHERE `placement_id`='".$placementidSafe."' LIMIT 1";
		$legacyLetterRes = mysqli_query($conn, $legacyLetterSql);
		if ($legacyLetterRes && ($legacyLetterRow = mysqli_fetch_assoc($legacyLetterRes))) {
			$existingLetterPath = isset($legacyLetterRow['attachment_letter_path']) ? trim((string)$legacyLetterRow['attachment_letter_path']) : '';
			$existingLetterName = isset($legacyLetterRow['attachment_letter_name']) ? trim((string)$legacyLetterRow['attachment_letter_name']) : '';
		}
	}

	$finalLetterPath = $hasNewAttachmentLetter ? $newAttachmentLetterPath : $existingLetterPath;
	$finalLetterName = $hasNewAttachmentLetter ? $newAttachmentLetterName : $existingLetterName;
	$finalLetterPathSafe = mysqli_real_escape_string($conn, $finalLetterPath);
	$finalLetterNameSafe = mysqli_real_escape_string($conn, $finalLetterName);

	$sql3 = "UPDATE `internplacement` SET 
				`organisationname`='".$orgnameSafe."',
				`tel`='".$orgtelSafe."',
				`email`='".$orgemailSafe."',
				`location`='".$orgaddressSafe."',
				`placement_end_date`='".$placementEndDateSafe."' 
				WHERE `placement_id` = '".$placementidSafe."'";

	$result3 = mysqli_query($conn,$sql3);
	if ($result3 && mysqli_affected_rows($conn) === 0) {
		$existsPlacementRes = mysqli_query($conn, "SELECT 1 FROM `internplacement` WHERE `placement_id`='".$placementidSafe."' LIMIT 1");
		$placementExists = $existsPlacementRes && mysqli_num_rows($existsPlacementRes) > 0;
		if (!$placementExists) {
			$createPlacementSql = "INSERT INTO `internplacement`(`placement_id`,`organisationname`,`tel`,`email`,`location`,`placement_end_date`) VALUES ('".$placementidSafe."','".$orgnameSafe."','".$orgtelSafe."','".$orgemailSafe."','".$orgaddressSafe."','".$placementEndDateSafe."')";
			$result3 = mysqli_query($conn, $createPlacementSql);
		}
	}

	//update the field supervisor table
	$sql4 = "UPDATE `fieldsupervisor` SET 
									`fname`='".$fieldfnameSafe."',
									`lname`='".$fieldlnameSafe."',
									`organisation`='".$orgnameSafe."',
									`tel`='".$fieldtelSafe."',
									`email`='".$newfieldemailSafe."',
									`placement_id`='".$placementidSafe."'
								WHERE `f_supervisor_id` = '".$fieldsupervisoridSafe."'";

	$result4 = mysqli_query($conn,$sql4);
	if ($result4 && mysqli_affected_rows($conn) === 0) {
		$existsSupervisorRes = mysqli_query($conn, "SELECT 1 FROM `fieldsupervisor` WHERE `f_supervisor_id`='".$fieldsupervisoridSafe."' LIMIT 1");
		$supervisorExists = $existsSupervisorRes && mysqli_num_rows($existsSupervisorRes) > 0;
		if (!$supervisorExists) {
			$createSupervisorSql = "INSERT INTO `fieldsupervisor`(`f_supervisor_id`,`fname`,`lname`,`organisation`,`tel`,`email`,`status`,`placement_id`) VALUES ('".$fieldsupervisoridSafe."','".$fieldfnameSafe."','".$fieldlnameSafe."','".$orgnameSafe."','".$fieldtelSafe."','".$newfieldemailSafe."','pending','".$placementidSafe."')";
			$result4 = mysqli_query($conn, $createSupervisorSql);
		}
	}
	//update the users table for the new credentials
	$sql5 = "UPDATE `user` SET 
							`username`='".mysqli_real_escape_string($conn, $fusername)."'
						WHERE `user_id` = '".$fieldsupervisoridSafe."'";

	$result5 = mysqli_query($conn,$sql5);
	if ($result5 && mysqli_affected_rows($conn) === 0) {
		$existsUserRes = mysqli_query($conn, "SELECT 1 FROM `user` WHERE `user_id`='".$fieldsupervisoridSafe."' LIMIT 1");
		$userExists = $existsUserRes && mysqli_num_rows($existsUserRes) > 0;
		if (!$userExists) {
			$createUserSql = "INSERT INTO `user`(`user_id`,`username`,`password`,`designation`) VALUES ('".$fieldsupervisoridSafe."','".mysqli_real_escape_string($conn, $fusername)."','".mysqli_real_escape_string($conn, $fpass)."','fieldsupervisor')";
			$result5 = mysqli_query($conn, $createUserSql);
			if ($result5) {
				$createdFieldUser = true;
			}
		}
	}

	$sqlStudentLink = "UPDATE `student` SET `placement_id`='".$placementidSafe."', `f_supervisor_id`='".$fieldsupervisoridSafe."', `placement_letter_path`='".$finalLetterPathSafe."', `placement_letter_name`='".$finalLetterNameSafe."' WHERE `student_id`='".$idSafe."'";
	$resultStudentLink = mysqli_query($conn, $sqlStudentLink);

	if (!$result3 || !$result4 || !$result5 || !$resultStudentLink) {
		if ($hasNewAttachmentLetter && $uploadedLetterDestination !== '' && is_file($uploadedLetterDestination)) {
			@unlink($uploadedLetterDestination);
		}
		redirectProfile($id, 'Profile update failed: '.mysqli_error($conn));
	}

	if (!ensurePlacementGeoTable($conn)) {
		redirectProfile($id, 'Placement details were saved, but map coordinates table could not be prepared. '.mysqli_error($conn));
	}

	$mapLabelSafe = mysqli_real_escape_string($conn, $mapLocationLabel !== '' ? $mapLocationLabel : $orgaddress);
	$geoUpsertSql = "INSERT INTO `placement_geolocation` (`placement_id`, `latitude`, `longitude`, `picked_address`)
					 VALUES ('".$placementidSafe."', '".number_format((float)$mapLatitude, 7, '.', '')."', '".number_format((float)$mapLongitude, 7, '.', '')."', '".$mapLabelSafe."')
					 ON DUPLICATE KEY UPDATE
						`latitude`=VALUES(`latitude`),
						`longitude`=VALUES(`longitude`),
						`picked_address`=VALUES(`picked_address`)";

	if (!mysqli_query($conn, $geoUpsertSql)) {
		redirectProfile($id, 'Placement details were saved, but map coordinates could not be stored. '.mysqli_error($conn));
	}
	

   if (file_exists(__DIR__.'/vendor/autoload.php')) {
		require_once(__DIR__.'/vendor/autoload.php');
	}
	if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
		require_once(__DIR__.'/PHPMailer/src/Exception.php');
		require_once(__DIR__.'/PHPMailer/src/PHPMailer.php');
		require_once(__DIR__.'/PHPMailer/src/SMTP.php');
	}
	if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
		redirectProfile($id, 'Email library is not available. Placement details were saved, but email could not be sent.');
	}

				$mail = new \PHPMailer\PHPMailer\PHPMailer();
				configureSmtpMailer($mail);

							$mail->AddAddress($newfieldemail, "Internship@UMU");
				$mail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

				$mail->WordWrap = 50;                                 // set word wrap to 50 characters
				if (file_exists('/var/tmp/file.tar.gz')) {
					$mail->AddAttachment('/var/tmp/file.tar.gz');
				}
				if (file_exists('/tmp/image.jpg')) {
					$mail->AddAttachment('/tmp/image.jpg', 'new.jpg');
				}
				$mail->IsHTML(true);                                  // set email format to HTML

				$mail->Subject = $newsubject;
				$mail->Body    = $newmessage;
				$mail->AltBody = "Field supervisor details updated. Portal: ".$loginUrl." Username: ".$fusername;







				if ((string)SMTP_PASSWORD === '') {
					redirectProfile($id, 'Field supervisor details updated successfully. Email was skipped because SMTP password is not configured.');
				}

				if(!$mail->Send()) {
					redirectProfile($id, 'Field supervisor details updated successfully, but email could not be sent right now. '.(string)$mail->ErrorInfo);
				}

				if ($createdFieldUser) {
					$setupError = '';
					if (!umuSendAccountSetupEmail($conn, $fieldsupervisorid, $newfieldemail, $fieldfname.' '.$fieldlname, 'Field Supervisor', $setupError)) {
						redirectProfile($id, 'Field supervisor account was created, but password setup email could not be sent right now.');
					}
				}

				if ($studentEmail !== '') {
					$studentMail = new \PHPMailer\PHPMailer\PHPMailer();
					configureSmtpMailer($studentMail);
					$studentMail->AddAddress($studentEmail, $studentName !== '' ? $studentName : 'Student');
					$studentMail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
					$studentMail->WordWrap = 50;
					$studentMail->IsHTML(true);
					$studentMail->Subject = "Placement Update Confirmation";
					$studentMail->Body = umuBuildEmailTemplate(
						'Placement Details Updated',
						'<p style="margin:0 0 10px;">Dear <strong>'.htmlspecialchars($studentFirstName !== '' ? $studentFirstName : $studentName, ENT_QUOTES, 'UTF-8').'</strong>,</p><p style="margin:0;">Your placement profile was updated successfully and your field supervisor has been notified.</p>',
						array(
							'Field Supervisor' => $fieldfname.' '.$fieldlname,
							'Supervisor Email' => $newfieldemail,
							'Organisation' => $orgname,
							'Portal' => $loginUrl
						),
						'Open Internship Portal',
						$loginUrl,
						'<p style="margin:0;">Coordinator<br>Internship Program - Department of Computer Science and Information Systems<br>Uganda Martyrs University</p>'
					);
					$studentMail->AltBody = "Placement details updated and field supervisor notified.";
					$studentMail->Send();
				}

				if ($createdFieldUser) {
					redirectProfile($id, 'Your profile was updated and a password setup email has been sent to your new field supervisor.');
				}

				redirectProfile($id, 'Your profile has been successfully updated and an email has been sent to your field supervisor.');

	function clean($string) {
	   $string = str_replace("'", "\\'", (string) $string); // Replaces all spaces with hyphens.
	   return $string;
	}
?>	
	</body>	
</html>
