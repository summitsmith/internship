-- Message log schema update for student <-> university supervisor email history
-- Safe to run multiple times.

START TRANSACTION;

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

COMMIT;
