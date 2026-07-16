<?php

if (!defined('UMU_GOOGLE_CLIENT_ID')) {
    define('UMU_GOOGLE_CLIENT_ID', '528922993517-s8dmhn8404g1slp700m6tu2hceq5ihfi.apps.googleusercontent.com');
}

if (!function_exists('umuGoogleClientId')) {
    function umuGoogleClientId() {
        $envClientId = getenv('GOOGLE_CLIENT_ID');
        if (is_string($envClientId) && trim($envClientId) !== '') {
            return trim($envClientId);
        }

        if (defined('UMU_GOOGLE_CLIENT_ID') && trim((string)UMU_GOOGLE_CLIENT_ID) !== '') {
            return trim((string)UMU_GOOGLE_CLIENT_ID);
        }

        return '';
    }
}

if (!function_exists('umuIsAllowedGoogleEmail')) {
    function umuIsAllowedGoogleEmail($email) {
        $email = trim((string)$email);
        return (bool)preg_match('/^[^@\s]+@(umu\.ac\.ug|stud\.umu\.ac\.ug)$/i', $email);
    }
}

if (!function_exists('umuVerifyGoogleIdToken')) {
    function umuVerifyGoogleIdToken($idToken, &$errorOut) {
        $errorOut = '';
        $idToken = trim((string)$idToken);

        if ($idToken === '') {
            $errorOut = 'Missing Google credential token.';
            return false;
        }

        $clientId = umuGoogleClientId();
        if ($clientId === '') {
            $errorOut = 'Google login is not configured.';
            return false;
        }

        $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($idToken);
        $context = stream_context_create(array(
            'http' => array(
                'timeout' => 8,
                'ignore_errors' => true,
            ),
        ));

        $raw = @file_get_contents($url, false, $context);
        if ($raw === false || trim($raw) === '') {
            $errorOut = 'Could not verify Google token right now.';
            return false;
        }

        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            $errorOut = 'Invalid Google token response.';
            return false;
        }

        if (isset($payload['error_description'])) {
            $errorOut = 'Google token validation failed.';
            return false;
        }

        $aud = isset($payload['aud']) ? trim((string)$payload['aud']) : '';
        if ($aud === '' || $aud !== $clientId) {
            $errorOut = 'Google token audience mismatch.';
            return false;
        }

        $email = isset($payload['email']) ? trim((string)$payload['email']) : '';
        $emailVerified = isset($payload['email_verified']) ? (string)$payload['email_verified'] : 'false';
        $sub = isset($payload['sub']) ? trim((string)$payload['sub']) : '';

        if ($email === '' || $sub === '') {
            $errorOut = 'Google account data is incomplete.';
            return false;
        }

        if (strtolower($emailVerified) !== 'true') {
            $errorOut = 'Google email is not verified.';
            return false;
        }

        if (!umuIsAllowedGoogleEmail($email)) {
            $errorOut = 'Only @umu.ac.ug or @stud.umu.ac.ug accounts are allowed.';
            return false;
        }

        return array(
            'sub' => $sub,
            'email' => $email,
            'name' => isset($payload['name']) ? (string)$payload['name'] : '',
        );
    }
}

if (!function_exists('umuEnsureGoogleAuthColumns')) {
    function umuEnsureGoogleAuthColumns($conn, &$errorOut) {
        $errorOut = '';
        if (!$conn) {
            $errorOut = 'Database connection unavailable.';
            return false;
        }

        $checks = array(
            array('auth_email', "ALTER TABLE `user` ADD COLUMN `auth_email` VARCHAR(230) DEFAULT NULL AFTER `designation`"),
                array('google_enabled', "ALTER TABLE `user` ADD COLUMN `google_enabled` TINYINT(1) NOT NULL DEFAULT 1 AFTER `auth_email`"),
            array('google_sub', "ALTER TABLE `user` ADD COLUMN `google_sub` VARCHAR(64) DEFAULT NULL AFTER `google_enabled`"),
        );

        $googleEnabledColRes = mysqli_query($conn, "SHOW COLUMNS FROM `user` LIKE 'google_enabled'");
        if ($googleEnabledColRes && ($googleEnabledCol = mysqli_fetch_assoc($googleEnabledColRes))) {
            $currentDefault = isset($googleEnabledCol['Default']) ? (string)$googleEnabledCol['Default'] : '';
            if ($currentDefault !== '1') {
                if (!mysqli_query($conn, "ALTER TABLE `user` MODIFY COLUMN `google_enabled` TINYINT(1) NOT NULL DEFAULT 1")) {
                    $errorOut = 'Failed to update Google login defaults.';
                    return false;
                }
            }
        }

        foreach ($checks as $check) {
            $col = $check[0];
            $existsSql = "SHOW COLUMNS FROM `user` LIKE '" . mysqli_real_escape_string($conn, $col) . "'";
            $existsRes = mysqli_query($conn, $existsSql);
            $exists = $existsRes && mysqli_num_rows($existsRes) > 0;
            if (!$exists) {
                if (!mysqli_query($conn, $check[1])) {
                    $errorOut = 'Failed to prepare Google auth columns.';
                    return false;
                }
            }
        }

        $indexSql = "SHOW INDEX FROM `user` WHERE Key_name='idx_user_auth_email'";
        $indexRes = mysqli_query($conn, $indexSql);
        $hasIndex = $indexRes && mysqli_num_rows($indexRes) > 0;
        if (!$hasIndex) {
            if (!mysqli_query($conn, "CREATE INDEX `idx_user_auth_email` ON `user` (`auth_email`(191))")) {
                $errorOut = 'Failed to prepare Google auth index.';
                return false;
            }
        }

        mysqli_query($conn, "UPDATE `user` SET `google_enabled` = 1 WHERE `google_enabled` IS NULL OR `google_enabled` <> 1");
        mysqli_query($conn, "UPDATE `user` SET `auth_email`=`username` WHERE (`auth_email` IS NULL OR `auth_email`='') AND `username` <> ''");

        return true;
    }
}
