-- QueueFlow upgrade: Super Admin profile fields and contact management
-- Run once against the existing queueflow database.
-- Existing records are preserved.
USE queueflow;

ALTER TABLE super_admins
  ADD COLUMN username VARCHAR(100) DEFAULT NULL AFTER full_name,
  ADD COLUMN mobile VARCHAR(25) DEFAULT NULL AFTER email,
  ADD COLUMN avatar_path VARCHAR(255) DEFAULT NULL AFTER password_hash;

UPDATE super_admins
SET username = CASE
  WHEN username IS NULL OR username = '' THEN LOWER(SUBSTRING_INDEX(email, '@', 1))
  ELSE username
END;

CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  subject VARCHAR(180) DEFAULT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contact_status_created (status, created_at)
) ENGINE=InnoDB;
