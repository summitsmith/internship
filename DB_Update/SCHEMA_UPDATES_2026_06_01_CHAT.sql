-- Chat messages schema update for in-app floating chat
-- Safe to run multiple times.

START TRANSACTION;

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

COMMIT;
