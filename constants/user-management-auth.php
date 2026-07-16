<?php

if (!function_exists('umuEnsureUserManagementSchema')) {
    function umuEnsureUserManagementSchema($conn, &$errorOut) {
        $errorOut = '';
        if (!$conn) {
            $errorOut = 'Database connection unavailable.';
            return false;
        }

        $colCheckSql = "SHOW COLUMNS FROM `user` LIKE 'account_status'";
        $colCheckRes = mysqli_query($conn, $colCheckSql);
        $hasStatusCol = $colCheckRes && mysqli_num_rows($colCheckRes) > 0;
        if (!$hasStatusCol) {
            $alter = "ALTER TABLE `user` ADD COLUMN `account_status` VARCHAR(20) NOT NULL DEFAULT 'active' AFTER `designation`";
            if (!mysqli_query($conn, $alter)) {
                $errorOut = 'Failed to prepare user account status column.';
                return false;
            }
        }

        mysqli_query($conn, "UPDATE `user` SET `account_status`='active' WHERE `account_status` IS NULL OR TRIM(`account_status`)='' ");

        $indexCheckSql = "SHOW INDEX FROM `user` WHERE Key_name='idx_user_account_status'";
        $indexCheckRes = mysqli_query($conn, $indexCheckSql);
        $hasStatusIndex = $indexCheckRes && mysqli_num_rows($indexCheckRes) > 0;
        if (!$hasStatusIndex) {
            if (!mysqli_query($conn, "CREATE INDEX `idx_user_account_status` ON `user` (`account_status`)") ) {
                $errorOut = 'Failed to prepare user account status index.';
                return false;
            }
        }

        $createLogs = "CREATE TABLE IF NOT EXISTS `login_audit_logs` (
            `id` BIGINT(20) NOT NULL AUTO_INCREMENT,
            `user_id` VARCHAR(50) DEFAULT NULL,
            `username` VARCHAR(230) DEFAULT NULL,
            `designation` VARCHAR(30) DEFAULT NULL,
            `auth_method` VARCHAR(20) NOT NULL,
            `status` VARCHAR(20) NOT NULL,
            `ip_address` VARCHAR(45) DEFAULT NULL,
            `location` VARCHAR(255) DEFAULT NULL,
            `user_agent` VARCHAR(500) DEFAULT NULL,
            `notes` VARCHAR(255) DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_login_audit_user` (`user_id`),
            KEY `idx_login_audit_username` (`username`(191)),
            KEY `idx_login_audit_status_time` (`status`, `created_at`),
            KEY `idx_login_audit_time` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        if (!mysqli_query($conn, $createLogs)) {
            $errorOut = 'Failed to prepare login audit table.';
            return false;
        }

        return true;
    }
}

if (!function_exists('umuGetClientIp')) {
    function umuGetClientIp() {
        $candidates = array(
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        );

        foreach ($candidates as $header) {
            if (!isset($_SERVER[$header])) {
                continue;
            }
            $raw = trim((string)$_SERVER[$header]);
            if ($raw === '') {
                continue;
            }

            if ($header === 'HTTP_X_FORWARDED_FOR') {
                $parts = explode(',', $raw);
                $raw = trim((string)$parts[0]);
            }

            if (filter_var($raw, FILTER_VALIDATE_IP)) {
                return $raw;
            }
        }

        return '';
    }
}

if (!function_exists('umuResolveIpLocation')) {
    function umuResolveIpLocation($ip) {
        $ip = trim((string)$ip);
        if ($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP)) {
            return '';
        }

        if ($ip === '127.0.0.1' || $ip === '::1' || preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $ip)) {
            return 'Local/Private Network';
        }

        $url = 'https://ipapi.co/' . rawurlencode($ip) . '/json/';
        $ctx = stream_context_create(array(
            'http' => array(
                'timeout' => 3,
                'ignore_errors' => true,
            ),
        ));
        $raw = @file_get_contents($url, false, $ctx);
        if ($raw === false || trim($raw) === '') {
            return '';
        }

        $json = json_decode($raw, true);
        if (!is_array($json)) {
            return '';
        }

        $parts = array();
        if (!empty($json['city'])) {
            $parts[] = trim((string)$json['city']);
        }
        if (!empty($json['region'])) {
            $parts[] = trim((string)$json['region']);
        }
        if (!empty($json['country_name'])) {
            $parts[] = trim((string)$json['country_name']);
        }

        return implode(', ', $parts);
    }
}

if (!function_exists('umuWriteLoginAudit')) {
    function umuWriteLoginAudit($conn, $userId, $username, $designation, $authMethod, $status, $notes) {
        if (!$conn) {
            return;
        }

        $tmpErr = '';
        if (!umuEnsureUserManagementSchema($conn, $tmpErr)) {
            return;
        }

        $ip = umuGetClientIp();
        $location = umuResolveIpLocation($ip);
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? trim((string)$_SERVER['HTTP_USER_AGENT']) : '';

        $userIdSafe = mysqli_real_escape_string($conn, trim((string)$userId));
        $usernameSafe = mysqli_real_escape_string($conn, trim((string)$username));
        $designationSafe = mysqli_real_escape_string($conn, trim((string)$designation));
        $methodSafe = mysqli_real_escape_string($conn, trim((string)$authMethod));
        $statusSafe = mysqli_real_escape_string($conn, trim((string)$status));
        $ipSafe = mysqli_real_escape_string($conn, trim((string)$ip));
        $locationSafe = mysqli_real_escape_string($conn, trim((string)$location));
        $uaSafe = mysqli_real_escape_string($conn, substr($ua, 0, 500));
        $notesSafe = mysqli_real_escape_string($conn, trim((string)$notes));

        $sql = "INSERT INTO `login_audit_logs`
                (`user_id`, `username`, `designation`, `auth_method`, `status`, `ip_address`, `location`, `user_agent`, `notes`)
                VALUES (
                    " . ($userIdSafe !== '' ? "'".$userIdSafe."'" : "NULL") . ",
                    " . ($usernameSafe !== '' ? "'".$usernameSafe."'" : "NULL") . ",
                    " . ($designationSafe !== '' ? "'".$designationSafe."'" : "NULL") . ",
                    '".$methodSafe."',
                    '".$statusSafe."',
                    " . ($ipSafe !== '' ? "'".$ipSafe."'" : "NULL") . ",
                    " . ($locationSafe !== '' ? "'".$locationSafe."'" : "NULL") . ",
                    " . ($uaSafe !== '' ? "'".$uaSafe."'" : "NULL") . ",
                    " . ($notesSafe !== '' ? "'".$notesSafe."'" : "NULL") . "
                )";
        mysqli_query($conn, $sql);
    }
}
