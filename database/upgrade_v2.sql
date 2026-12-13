-- QueueFlow upgrade v2: run once on an existing QueueFlow database.
USE queueflow;
ALTER TABLE companies ADD COLUMN deleted_at DATETIME DEFAULT NULL AFTER updated_at;
ALTER TABLE companies ADD INDEX idx_companies_status_deleted (status, deleted_at);
ALTER TABLE tokens ADD COLUMN customer_message VARCHAR(500) DEFAULT NULL AFTER customer_email;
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
CREATE TABLE IF NOT EXISTS notification_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  channel ENUM('whatsapp','sms','email') NOT NULL,
  recipient VARCHAR(30) NOT NULL,
  event_type VARCHAR(60) NOT NULL,
  payload TEXT NOT NULL,
  delivery_status ENUM('queued','sent','failed','skipped') NOT NULL DEFAULT 'queued',
  provider_response TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notification_status (delivery_status, created_at)
) ENGINE=InnoDB;
