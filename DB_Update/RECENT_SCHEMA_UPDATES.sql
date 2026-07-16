-- Recent schema update scheme for internship database
-- Safe to run multiple times.

START TRANSACTION;

-- 1) New table used by placement mapping/dashboard features.
CREATE TABLE IF NOT EXISTS `placement_geolocation` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `placement_id` VARCHAR(30) NOT NULL,
  `latitude` DECIMAL(10,7) NOT NULL,
  `longitude` DECIMAL(10,7) NOT NULL,
  `picked_address` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_placement_geolocation_placement` (`placement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 1b) Message log table used by student <-> university supervisor email history.
CREATE TABLE IF NOT EXISTS `message_log` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `sender_id` VARCHAR(50) NOT NULL,
  `sender_role` VARCHAR(40) NOT NULL,
  `sender_name` VARCHAR(120) DEFAULT NULL,
  `sender_email` VARCHAR(160) DEFAULT NULL,
  `recipient_id` VARCHAR(50) DEFAULT NULL,
  `recipient_role` VARCHAR(40) DEFAULT NULL,
  `recipient_name` VARCHAR(120) DEFAULT NULL,
  `recipient_email` VARCHAR(160) DEFAULT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message_body` TEXT NOT NULL,
  `delivery_status` VARCHAR(20) NOT NULL DEFAULT 'failed',
  `error_message` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_message_log_sender` (`sender_id`),
  KEY `idx_message_log_recipient` (`recipient_id`),
  KEY `idx_message_log_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 1c) In-app chat messages table used by the floating chat drawer and admin audit.
CREATE TABLE IF NOT EXISTS `chat_messages` (
  `id` BIGINT(20) NOT NULL AUTO_INCREMENT,
  `sender_id` VARCHAR(50) NOT NULL,
  `recipient_id` VARCHAR(50) NOT NULL,
  `message_text` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_chat_sender` (`sender_id`),
  KEY `idx_chat_recipient` (`recipient_id`),
  KEY `idx_chat_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DELIMITER $$

DROP PROCEDURE IF EXISTS `apply_recent_schema_updates`$$
CREATE PROCEDURE `apply_recent_schema_updates`()
BEGIN
  DECLARE v_count INT DEFAULT 0;

  -- 2) fieldsupervisor.pic (used for profile photo support)
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'fieldsupervisor'
    AND COLUMN_NAME = 'pic';

  IF v_count = 0 THEN
    ALTER TABLE `fieldsupervisor`
      ADD COLUMN `pic` TEXT DEFAULT NULL AFTER `placement_id`;
  END IF;

  -- widen legacy fields that frequently break updates under strict SQL mode
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'fieldsupervisor'
    AND COLUMN_NAME = 'organisation'
    AND CHARACTER_MAXIMUM_LENGTH >= 120;

  IF v_count = 0 THEN
    ALTER TABLE `fieldsupervisor`
      MODIFY `organisation` VARCHAR(120) NOT NULL;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'fieldsupervisor'
    AND COLUMN_NAME = 'tel'
    AND CHARACTER_MAXIMUM_LENGTH >= 50;

  IF v_count = 0 THEN
    ALTER TABLE `fieldsupervisor`
      MODIFY `tel` VARCHAR(50) NOT NULL;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'fieldsupervisor'
    AND COLUMN_NAME = 'email'
    AND CHARACTER_MAXIMUM_LENGTH >= 230;

  IF v_count = 0 THEN
    ALTER TABLE `fieldsupervisor`
      MODIFY `email` VARCHAR(230) NOT NULL;
  END IF;

  -- 3) student schema updates
  --    - email length increased
  --    - campus and pic added
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'campus';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `campus` VARCHAR(30) DEFAULT NULL AFTER `placement_id`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'pic';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `pic` LONGTEXT DEFAULT NULL AFTER `campus`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'email'
    AND CHARACTER_MAXIMUM_LENGTH = 230;

  IF v_count = 0 THEN
    ALTER TABLE `student`
      MODIFY `email` VARCHAR(230) NOT NULL;
  END IF;

  -- 3b) student-unique placement attachment letter fields
  -- Keep placement letters per student to avoid overwrites when students share a placement/supervisor.
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'placement_letter_path';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `placement_letter_path` VARCHAR(255) DEFAULT NULL AFTER `placement_id`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'placement_letter_name';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `placement_letter_name` VARCHAR(255) DEFAULT NULL AFTER `placement_letter_path`;
  END IF;

  -- Backfill from legacy placement-level fields only for students with empty letter values.
  UPDATE `student` s
  LEFT JOIN `internplacement` p ON p.`placement_id` = s.`placement_id`
  SET
    s.`placement_letter_path` = COALESCE(NULLIF(s.`placement_letter_path`, ''), p.`attachment_letter_path`),
    s.`placement_letter_name` = COALESCE(NULLIF(s.`placement_letter_name`, ''), p.`attachment_letter_name`)
  WHERE (s.`placement_letter_path` IS NULL OR TRIM(s.`placement_letter_path`) = '')
    AND p.`attachment_letter_path` IS NOT NULL
    AND TRIM(p.`attachment_letter_path`) <> '';

  -- 4) password_recovery updates
  --    user_id is required by reset/account setup flows
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'password_recovery'
    AND COLUMN_NAME = 'user_id';

  IF v_count = 0 THEN
    ALTER TABLE `password_recovery`
      ADD COLUMN `user_id` VARCHAR(50) NOT NULL DEFAULT '' AFTER `status`;
  END IF;

  -- 4b) user auth extensions for Google + email-linked auth
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'auth_email';

  IF v_count = 0 THEN
    ALTER TABLE `user`
      ADD COLUMN `auth_email` VARCHAR(230) DEFAULT NULL AFTER `designation`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'google_enabled';

  IF v_count = 0 THEN
    ALTER TABLE `user`
      ADD COLUMN `google_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `auth_email`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'google_sub';

  IF v_count = 0 THEN
    ALTER TABLE `user`
      ADD COLUMN `google_sub` VARCHAR(64) DEFAULT NULL AFTER `google_enabled`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND INDEX_NAME = 'idx_user_auth_email';

  IF v_count = 0 THEN
    CREATE INDEX `idx_user_auth_email` ON `user` (`auth_email`);
  END IF;

  UPDATE `user`
  SET `auth_email` = `username`
  WHERE (`auth_email` IS NULL OR `auth_email` = '')
    AND `username` REGEXP '^[^@[:space:]]+@(umu\\.ac\\.ug|stud\\.umu\\.ac\\.ug)$';

  -- keep legacy user core attribute order intact:
  -- user_id, username, password, designation (Google fields follow after)
  SELECT COUNT(*) INTO @has_auth_email
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'auth_email';

  SELECT COUNT(*) INTO @has_google_enabled
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'google_enabled';

  SELECT COUNT(*) INTO @has_google_sub
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'google_sub';

  ALTER TABLE `user`
    MODIFY COLUMN `password` VARCHAR(50) NOT NULL AFTER `username`,
    MODIFY COLUMN `designation` VARCHAR(30) NOT NULL AFTER `password`;

  IF @has_auth_email = 1 THEN
    ALTER TABLE `user`
      MODIFY COLUMN `auth_email` VARCHAR(230) DEFAULT NULL AFTER `designation`;
  END IF;

  IF @has_google_enabled = 1 THEN
    ALTER TABLE `user`
      MODIFY COLUMN `google_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `auth_email`;
  END IF;

  IF @has_google_sub = 1 THEN
    ALTER TABLE `user`
      MODIFY COLUMN `google_sub` VARCHAR(64) DEFAULT NULL AFTER `google_enabled`;
  END IF;

  -- 4c) user account lifecycle status for activate/deactivate/delete controls
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND COLUMN_NAME = 'account_status';

  IF v_count = 0 THEN
    ALTER TABLE `user`
      ADD COLUMN `account_status` VARCHAR(20) NOT NULL DEFAULT 'active' AFTER `designation`;
  END IF;

  UPDATE `user`
  SET `account_status` = 'active'
  WHERE `account_status` IS NULL OR TRIM(`account_status`) = '';

  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'user'
    AND INDEX_NAME = 'idx_user_account_status';

  IF v_count = 0 THEN
    CREATE INDEX `idx_user_account_status` ON `user` (`account_status`);
  END IF;

  -- 4d) login audit logs for IP/location/activity tracking
  CREATE TABLE IF NOT EXISTS `login_audit_logs` (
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
    PRIMARY KEY (`id`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'login_audit_logs'
    AND INDEX_NAME = 'idx_login_audit_user';

  IF v_count = 0 THEN
    CREATE INDEX `idx_login_audit_user` ON `login_audit_logs` (`user_id`);
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'login_audit_logs'
    AND INDEX_NAME = 'idx_login_audit_username';

  IF v_count = 0 THEN
    CREATE INDEX `idx_login_audit_username` ON `login_audit_logs` (`username`);
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'login_audit_logs'
    AND INDEX_NAME = 'idx_login_audit_status_time';

  IF v_count = 0 THEN
    CREATE INDEX `idx_login_audit_status_time` ON `login_audit_logs` (`status`, `created_at`);
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'login_audit_logs'
    AND INDEX_NAME = 'idx_login_audit_time';

  IF v_count = 0 THEN
    CREATE INDEX `idx_login_audit_time` ON `login_audit_logs` (`created_at`);
  END IF;

  -- Ensure expected column type/shape for date field
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'password_recovery'
    AND COLUMN_NAME = 'date'
    AND DATA_TYPE = 'datetime';

  IF v_count = 0 THEN
    ALTER TABLE `password_recovery`
      MODIFY `date` DATETIME NOT NULL;
  END IF;

  -- Helpful index for reset lookups
  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'password_recovery'
    AND INDEX_NAME = 'idx_password_recovery_user_status';

  IF v_count = 0 THEN
    CREATE INDEX `idx_password_recovery_user_status`
      ON `password_recovery` (`user_id`, `status`);
  END IF;

  -- 5) mark table cleanup/compatibility for current evaluation/report flows
  -- Ensure one-row-per-student behavior
  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND INDEX_NAME = 'uniq_mark_student';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD UNIQUE KEY `uniq_mark_student` (`student_id`);
  END IF;

  -- Ensure univ_supervisor_id exists
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'univ_supervisor_id';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `univ_supervisor_id` VARCHAR(13) NOT NULL AFTER `student_id`;
  END IF;

  -- Migrate old `references` column name to `reference` if needed.
  SELECT COUNT(*) INTO @has_reference
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'reference';

  SELECT COUNT(*) INTO @has_references
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'references';

  IF @has_reference = 0 AND @has_references = 1 THEN
    ALTER TABLE `mark`
      CHANGE COLUMN `references` `reference` VARCHAR(200) NOT NULL;
  ELSEIF @has_reference = 0 AND @has_references = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `reference` VARCHAR(200) NOT NULL AFTER `chapter4`;
  END IF;

  -- Ensure chapter/report columns exist (used in report marks pages)
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'chapter1';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `chapter1` VARCHAR(200) NOT NULL AFTER `answer14`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'chapter2';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `chapter2` VARCHAR(200) NOT NULL AFTER `chapter1`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'chapter3';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `chapter3` VARCHAR(200) NOT NULL AFTER `chapter2`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'chapter4';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `chapter4` VARCHAR(200) NOT NULL AFTER `chapter3`;
  END IF;

  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'mark'
    AND COLUMN_NAME = 'others';

  IF v_count = 0 THEN
    ALTER TABLE `mark`
      ADD COLUMN `others` VARCHAR(200) NOT NULL AFTER `reference`;
  END IF;

END$$

CALL `apply_recent_schema_updates`()$$
DROP PROCEDURE `apply_recent_schema_updates`$$

DELIMITER ;

COMMIT;
