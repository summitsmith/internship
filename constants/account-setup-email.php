<?php

require_once(__DIR__ . '/email-template.php');
require_once(__DIR__ . '/mail-config.php');

if (!function_exists('umuEnsurePasswordRecoveryUserColumn')) {
    function umuEnsurePasswordRecoveryUserColumn($conn, &$errorOut) {
        $errorOut = '';
        if (!$conn) {
            $errorOut = 'Database connection is unavailable.';
            return false;
        }

        $hasColumn = false;
        $checkSql = "SHOW COLUMNS FROM `password_recovery` LIKE 'user_id'";
        $checkRes = mysqli_query($conn, $checkSql);
        if ($checkRes && mysqli_num_rows($checkRes) > 0) {
            $hasColumn = true;
        }

        if ($hasColumn) {
            return true;
        }

        $alterSql = "ALTER TABLE `password_recovery` ADD COLUMN `user_id` varchar(50) NOT NULL DEFAULT '' AFTER `status`";
        if (!mysqli_query($conn, $alterSql)) {
            $errorOut = 'Password recovery table is missing required user linkage column.';
            return false;
        }

        return true;
    }
}

if (!function_exists('umuGetNextPasswordRecoveryId')) {
    function umuGetNextPasswordRecoveryId($conn, &$errorOut) {
        $errorOut = '';
        $nextId = 1;

        if (!$conn) {
            $errorOut = 'Database connection is unavailable.';
            return false;
        }

        $res = mysqli_query($conn, "SELECT MAX(`recovery_id`) AS max_id FROM `password_recovery`");
        if (!$res) {
            $errorOut = 'Could not prepare password setup request.';
            return false;
        }

        $row = mysqli_fetch_assoc($res);
        if ($row && isset($row['max_id']) && $row['max_id'] !== null) {
            $nextId = ((int)$row['max_id']) + 1;
        }

        return $nextId;
    }
}

if (!function_exists('umuEnsureMailerAvailable')) {
    function umuEnsureMailerAvailable() {
        $rootDir = dirname(__DIR__);

        if (file_exists($rootDir . '/vendor/autoload.php')) {
            require_once($rootDir . '/vendor/autoload.php');
        }
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            require_once($rootDir . '/PHPMailer/src/Exception.php');
            require_once($rootDir . '/PHPMailer/src/PHPMailer.php');
            require_once($rootDir . '/PHPMailer/src/SMTP.php');
        }

        return class_exists('PHPMailer\\PHPMailer\\PHPMailer');
    }
}

if (!function_exists('umuSendSystemNotificationEmail')) {
    function umuSendSystemNotificationEmail(
        $toEmail,
        $toName,
        $subject,
        $title,
        $introHtml,
        $detailRows,
        $actionText,
        $actionUrl,
        $altBody,
        &$errorOut
    ) {
        $errorOut = '';
        $toEmail = trim((string)$toEmail);
        $toName = trim((string)$toName);
        $subject = trim((string)$subject);
        $title = trim((string)$title);
        $introHtml = trim((string)$introHtml);
        $actionText = trim((string)$actionText);
        $actionUrl = trim((string)$actionUrl);
        $altBody = trim((string)$altBody);

        if ($toEmail === '' || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            $errorOut = 'Invalid recipient email.';
            return false;
        }
        if ($subject === '' || $title === '' || $introHtml === '') {
            $errorOut = 'Missing email content.';
            return false;
        }
        if (!is_array($detailRows)) {
            $detailRows = array();
        }

        if (!umuEnsureMailerAvailable()) {
            $errorOut = 'Email library is unavailable right now.';
            return false;
        }

        $message = umuBuildEmailTemplate(
            $title,
            $introHtml,
            $detailRows,
            $actionText,
            $actionUrl,
            '<p style="margin:0;">UMU Internship System<br>Uganda Martyrs University</p>'
        );

        $mail = new \PHPMailer\PHPMailer\PHPMailer();
        configureSmtpMailer($mail);
        $mail->AddAddress($toEmail, $toName !== '' ? $toName : 'User');
        $mail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->WordWrap = 50;
        $mail->IsHTML(true);
        $mail->Subject = umuEmailSubject($subject);
        $mail->Body = $message;
        $mail->AltBody = $altBody !== '' ? $altBody : strip_tags($title);

        if (!$mail->Send()) {
            $errorOut = 'Email could not be sent now.';
            return false;
        }

        return true;
    }
}

if (!function_exists('umuCreatePasswordSetupToken')) {
    function umuCreatePasswordSetupToken($conn, $userId, &$tokenOut, &$errorOut) {
        $tokenOut = '';
        $errorOut = '';

        if (!$conn || trim((string)$userId) === '') {
            $errorOut = 'Missing user details.';
            return false;
        }

        if (!umuEnsurePasswordRecoveryUserColumn($conn, $errorOut)) {
            return false;
        }

        $token = substr(md5(uniqid((string)mt_rand(), true)), 0, 8);
        $nextRecoveryId = umuGetNextPasswordRecoveryId($conn, $errorOut);
        if ($nextRecoveryId === false) {
            return false;
        }

        $userIdSafe = mysqli_real_escape_string($conn, (string)$userId);
        $tokenSafe = mysqli_real_escape_string($conn, $token);
        $statusSafe = mysqli_real_escape_string($conn, 'Pending');
        $nextRecoveryId = (int)$nextRecoveryId;

        $insertSql = "INSERT INTO `password_recovery` (`recovery_id`, `recovery_password`, `date`, `status`, `user_id`) VALUES ($nextRecoveryId, '$tokenSafe', NOW(), '$statusSafe', '$userIdSafe')";
        if (!mysqli_query($conn, $insertSql)) {
            $errorOut = 'Could not create password setup request.';
            return false;
        }

        $tokenOut = $token;
        return true;
    }
}

if (!function_exists('umuSendAccountSetupEmail')) {
    function umuSendAccountSetupEmail($conn, $userId, $email, $name, $roleLabel, &$errorOut) {
        $errorOut = '';
        $email = trim((string)$email);
        $name = trim((string)$name);
        $roleLabel = trim((string)$roleLabel);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorOut = 'Invalid recipient email.';
            return false;
        }

        $tempId = '';
        if (!umuCreatePasswordSetupToken($conn, $userId, $tempId, $errorOut)) {
            return false;
        }

        if (!umuEnsureMailerAvailable()) {
            $errorOut = 'Email library is unavailable right now.';
            return false;
        }

        $resetUrl = umuAppBaseUrl() . '/reset.php?id=' . urlencode((string)$userId);
        $safeName = $name !== '' ? $name : 'User';
        $title = $roleLabel !== '' ? $roleLabel . ' Account Created' : 'Account Created';

        $messageIntro = '<p style="margin:0 0 10px;">Dear <strong>' . htmlspecialchars($safeName, ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . '<p style="margin:0;">Your account has been created. Use the temporary ID below to set your password securely.</p>';

        $message = umuBuildEmailTemplate(
            $title,
            $messageIntro,
            array(
                'User ID' => (string)$userId,
                'Temporary ID' => $tempId,
                'Set Password Link' => $resetUrl,
                'Note' => 'For security, set your own password immediately after opening the link.'
            ),
            'Set Password',
            $resetUrl,
            '<p style="margin:0;">University Internship System<br>Uganda Martyrs University</p>'
        );
        $mail = new \PHPMailer\PHPMailer\PHPMailer();
        configureSmtpMailer($mail);
        $mail->AddAddress($email, $safeName);
        $mail->AddReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->WordWrap = 50;
        $mail->IsHTML(true);
        $mail->Subject = umuEmailSubject('Set Your Password');
        $mail->Body = $message;
        $mail->AltBody = 'Your account has been created. Temporary ID: ' . $tempId . '. Set your password here: ' . $resetUrl;

        if (!$mail->Send()) {
            $errorOut = 'Email could not be sent now.';
            return false;
        }

        return true;
    }
}

if (!function_exists('umuNormalizeEmailAddress')) {
    function umuNormalizeEmailAddress($email) {
        return trim((string)$email);
    }
}

if (!function_exists('umuIsStudentEmailAddress')) {
    function umuIsStudentEmailAddress($email) {
        $email = umuNormalizeEmailAddress($email);
        return (bool) preg_match('/@stud\.umu\.ac\.ug$/i', $email);
    }
}

if (!function_exists('umuIsSupervisorEmailAddress')) {
    function umuIsSupervisorEmailAddress($email) {
        $email = umuNormalizeEmailAddress($email);
        return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && !umuIsStudentEmailAddress($email);
    }
}

if (!function_exists('umuFindUserByEmail')) {
    function umuFindUserByEmail($conn, $email, $excludeUserId = '') {
        if (!$conn) {
            return null;
        }

        $email = umuNormalizeEmailAddress($email);
        if ($email === '') {
            return null;
        }

        $emailSafe = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT user_id, username, designation FROM `user` WHERE LOWER(`username`) = LOWER('$emailSafe') OR LOWER(IFNULL(`auth_email`, '')) = LOWER('$emailSafe')";

        $excludeUserId = umuNormalizeEmailAddress($excludeUserId);
        if ($excludeUserId !== '') {
            $excludeSafe = mysqli_real_escape_string($conn, $excludeUserId);
            $sql .= " AND `user_id` <> '$excludeSafe'";
        }

        $sql .= " LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if (!$result || mysqli_num_rows($result) === 0) {
            return null;
        }

        return mysqli_fetch_assoc($result);
    }
}

if (!function_exists('umuEnsureUniqueUserEmail')) {
    function umuEnsureUniqueUserEmail($conn, $email, &$errorOut, $excludeUserId = '') {
        $errorOut = '';
        $email = umuNormalizeEmailAddress($email);

        if ($email === '') {
            $errorOut = 'Email address is required.';
            return false;
        }

        $existingUser = umuFindUserByEmail($conn, $email, $excludeUserId);
        if (is_array($existingUser) && !empty($existingUser['user_id'])) {
            $errorOut = 'A user with this email already exists.';
            return false;
        }

        return true;
    }
}
