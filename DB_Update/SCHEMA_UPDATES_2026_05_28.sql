-- Schema updates for placement end date, placement letters, and internship report submissions
-- Date: 2026-05-28
-- Safe to run multiple times.

START TRANSACTION;

-- Keep geolocation table available (used by map-based placement screens and dashboard)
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

DELIMITER $$

DROP PROCEDURE IF EXISTS `apply_schema_updates_20260528`$$
CREATE PROCEDURE `apply_schema_updates_20260528`()
BEGIN
  DECLARE v_count INT DEFAULT 0;

  -- internplacement.placement_end_date
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'internplacement'
    AND COLUMN_NAME = 'placement_end_date';

  IF v_count = 0 THEN
    ALTER TABLE `internplacement`
      ADD COLUMN `placement_end_date` DATE NULL AFTER `location`;
  END IF;

  -- internplacement.attachment_letter_path
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'internplacement'
    AND COLUMN_NAME = 'attachment_letter_path';

  IF v_count = 0 THEN
    ALTER TABLE `internplacement`
      ADD COLUMN `attachment_letter_path` VARCHAR(255) NULL AFTER `placement_end_date`;
  END IF;

  -- internplacement.attachment_letter_name
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'internplacement'
    AND COLUMN_NAME = 'attachment_letter_name';

  IF v_count = 0 THEN
    ALTER TABLE `internplacement`
      ADD COLUMN `attachment_letter_name` VARCHAR(255) NULL AFTER `attachment_letter_path`;
  END IF;

  -- student.internship_report_path
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'internship_report_path';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `internship_report_path` VARCHAR(255) NULL AFTER `placement_id`;
  END IF;

  -- student.internship_report_name
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'internship_report_name';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `internship_report_name` VARCHAR(255) NULL AFTER `internship_report_path`;
  END IF;

  -- student.internship_report_submitted_at
  SELECT COUNT(*) INTO v_count
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND COLUMN_NAME = 'internship_report_submitted_at';

  IF v_count = 0 THEN
    ALTER TABLE `student`
      ADD COLUMN `internship_report_submitted_at` DATETIME NULL AFTER `internship_report_name`;
  END IF;

  -- Helpful index for admin/reporting filters by submission date
  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'student'
    AND INDEX_NAME = 'idx_student_report_submitted_at';

  IF v_count = 0 THEN
    CREATE INDEX `idx_student_report_submitted_at` ON `student` (`internship_report_submitted_at`);
  END IF;

  -- Helpful index for filtering placements by end date
  SELECT COUNT(*) INTO v_count
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'internplacement'
    AND INDEX_NAME = 'idx_internplacement_end_date';

  IF v_count = 0 THEN
    CREATE INDEX `idx_internplacement_end_date` ON `internplacement` (`placement_end_date`);
  END IF;

END$$
DELIMITER ;

CALL `apply_schema_updates_20260528`();
DROP PROCEDURE IF EXISTS `apply_schema_updates_20260528`;

COMMIT;
