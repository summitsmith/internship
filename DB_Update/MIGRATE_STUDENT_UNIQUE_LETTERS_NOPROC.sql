-- Student-unique placement letter migration (NO stored procedures)
-- Safe to run multiple times on MariaDB/MySQL that support IF NOT EXISTS on ADD COLUMN.

USE `internship`;

START TRANSACTION;

-- Ensure student-level unique letter columns exist.
ALTER TABLE `student`
  ADD COLUMN IF NOT EXISTS `placement_letter_path` VARCHAR(255) NULL;

ALTER TABLE `student`
  ADD COLUMN IF NOT EXISTS `placement_letter_name` VARCHAR(255) NULL;

-- Optional: ensure legacy source columns exist so UPDATE below cannot fail.
ALTER TABLE `internplacement`
  ADD COLUMN IF NOT EXISTS `attachment_letter_path` VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS `attachment_letter_name` VARCHAR(255) NULL;

-- Backfill student-specific letter from legacy placement-level letter only when student value is empty.
UPDATE `student` s
LEFT JOIN `internplacement` p ON p.`placement_id` = s.`placement_id`
SET
  s.`placement_letter_path` = COALESCE(NULLIF(s.`placement_letter_path`, ''), p.`attachment_letter_path`),
  s.`placement_letter_name` = COALESCE(NULLIF(s.`placement_letter_name`, ''), p.`attachment_letter_name`)
WHERE (s.`placement_letter_path` IS NULL OR TRIM(s.`placement_letter_path`) = '')
  AND p.`attachment_letter_path` IS NOT NULL
  AND TRIM(p.`attachment_letter_path`) <> '';

-- Verification summary.
SELECT
  COUNT(*) AS total_students,
  SUM(CASE WHEN s.`placement_id` IS NOT NULL AND TRIM(s.`placement_id`) <> '' THEN 1 ELSE 0 END) AS students_with_placement,
  SUM(CASE WHEN s.`placement_letter_path` IS NOT NULL AND TRIM(s.`placement_letter_path`) <> '' THEN 1 ELSE 0 END) AS students_with_student_letter,
  SUM(CASE WHEN p.`attachment_letter_path` IS NOT NULL AND TRIM(p.`attachment_letter_path`) <> '' THEN 1 ELSE 0 END) AS students_with_legacy_placement_letter
FROM `student` s
LEFT JOIN `internplacement` p ON p.`placement_id` = s.`placement_id`;

COMMIT;
