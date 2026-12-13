-- QueueFlow database schema + demo data
-- Target: MySQL 8.0+
-- Import this file in phpMyAdmin or run with the MySQL CLI.

CREATE DATABASE IF NOT EXISTS queueflow
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE queueflow;

-- Non-destructive starter schema: this script does not drop existing tables.
-- Import into a fresh QueueFlow database to avoid duplicate table/seed errors.

CREATE TABLE super_admins (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  username VARCHAR(100) DEFAULT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  mobile VARCHAR(25) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  avatar_path VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE companies (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_code VARCHAR(30) NOT NULL UNIQUE,
  company_name VARCHAR(180) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(25) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
  created_by BIGINT UNSIGNED DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME DEFAULT NULL,
  CONSTRAINT fk_companies_creator FOREIGN KEY (created_by) REFERENCES super_admins(id) ON DELETE SET NULL,
  INDEX idx_companies_status (status, deleted_at)
) ENGINE=InnoDB;

CREATE TABLE admins (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  mobile VARCHAR(25) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_admin_email (email),
  CONSTRAINT fk_admin_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  INDEX idx_admin_company (company_id)
) ENGINE=InnoDB;

CREATE TABLE departments (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL,
  department_name VARCHAR(120) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_department_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  UNIQUE KEY uq_department_company_name (company_id, department_name),
  INDEX idx_department_company_status (company_id, status)
) ENGINE=InnoDB;

CREATE TABLE counters (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL,
  department_id BIGINT UNSIGNED NOT NULL,
  counter_name VARCHAR(100) NOT NULL,
  counter_code VARCHAR(30) NOT NULL,
  status ENUM('active','inactive','closed') NOT NULL DEFAULT 'active',
  assignment_weight SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  last_assigned_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_counter_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  CONSTRAINT fk_counter_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
  UNIQUE KEY uq_counter_company_code (company_id, counter_code),
  INDEX idx_counter_assignment (company_id, department_id, status, last_assigned_at)
) ENGINE=InnoDB;

CREATE TABLE staff (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL,
  department_id BIGINT UNSIGNED DEFAULT NULL,
  counter_id BIGINT UNSIGNED DEFAULT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  mobile VARCHAR(25) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_staff_email (email),
  CONSTRAINT fk_staff_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  CONSTRAINT fk_staff_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
  CONSTRAINT fk_staff_counter FOREIGN KEY (counter_id) REFERENCES counters(id) ON DELETE SET NULL,
  INDEX idx_staff_company (company_id)
) ENGINE=InnoDB;

CREATE TABLE company_settings (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL UNIQUE,
  average_service_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 5,
  token_prefix VARCHAR(10) NOT NULL DEFAULT 'QF',
  allow_public_tokens TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_settings_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tokens (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL,
  department_id BIGINT UNSIGNED NOT NULL,
  counter_id BIGINT UNSIGNED DEFAULT NULL,
  token_number VARCHAR(40) NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_mobile VARCHAR(25) NOT NULL,
  customer_email VARCHAR(190) DEFAULT NULL,
  customer_message VARCHAR(500) DEFAULT NULL,
  status ENUM('pending','called','serving','completed','skipped','cancelled','no_show') NOT NULL DEFAULT 'pending',
  queue_priority INT NOT NULL DEFAULT 100,
  queue_sequence BIGINT UNSIGNED NOT NULL,
  estimated_wait_minutes SMALLINT UNSIGNED DEFAULT NULL,
  called_at DATETIME DEFAULT NULL,
  serving_at DATETIME DEFAULT NULL,
  completed_at DATETIME DEFAULT NULL,
  skipped_at DATETIME DEFAULT NULL,
  cancelled_at DATETIME DEFAULT NULL,
  no_show_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_token_company_number (company_id, token_number),
  UNIQUE KEY uq_token_company_sequence (company_id, department_id, queue_sequence),
  CONSTRAINT fk_token_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  CONSTRAINT fk_token_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
  CONSTRAINT fk_token_counter FOREIGN KEY (counter_id) REFERENCES counters(id) ON DELETE SET NULL,
  INDEX idx_token_live_queue (company_id, department_id, status, queue_priority, queue_sequence),
  INDEX idx_token_counter_queue (company_id, counter_id, status, queue_priority, queue_sequence),
  INDEX idx_token_customer_lookup (company_id, customer_mobile, created_at)
) ENGINE=InnoDB;

CREATE TABLE queue_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_id BIGINT UNSIGNED NOT NULL,
  token_id BIGINT UNSIGNED NOT NULL,
  actor_type ENUM('super_admin','admin','staff','customer','system') NOT NULL DEFAULT 'system',
  actor_id BIGINT UNSIGNED DEFAULT NULL,
  event_type ENUM('created','counter_assigned','called','serving','completed','skipped','cancelled','no_show','reordered') NOT NULL,
  old_status VARCHAR(30) DEFAULT NULL,
  new_status VARCHAR(30) DEFAULT NULL,
  notes VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_event_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  CONSTRAINT fk_event_token FOREIGN KEY (token_id) REFERENCES tokens(id) ON DELETE CASCADE,
  INDEX idx_event_token_time (token_id, created_at)
) ENGINE=InnoDB;


CREATE TABLE contact_messages (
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

CREATE TABLE notification_logs (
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

-- DEMO LOGIN ACCOUNTS
-- The demo accounts use the plaintext password QueueFlow@123.
INSERT INTO super_admins (id, full_name, username, email, mobile, password_hash, avatar_path, status) VALUES
(1, 'QueueFlow Super Admin', 'superadmin', 'superadmin@queueflow.test', NULL, '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', NULL, 'active');

INSERT INTO companies (id, company_code, company_name, email, phone, address, status, created_by) VALUES
(1, 'DEMO001', 'Demo Service Centre', 'contact@demoservice.test', '+91-9000000001', 'Demo Address, India', 'active', 1);

INSERT INTO admins (id, company_id, full_name, email, mobile, password_hash, status) VALUES
(1, 1, 'Demo Company Admin', 'admin@demoservice.test', '+91-9000000002', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active');

INSERT INTO departments (id, company_id, department_name, description, status) VALUES
(1, 1, 'General Service', 'General customer services', 'active'),
(2, 1, 'Document Verification', 'Document checking and verification', 'active');

INSERT INTO counters (id, company_id, department_id, counter_name, counter_code, status, assignment_weight) VALUES
(1, 1, 1, 'General Counter 1', 'GEN-01', 'active', 1),
(2, 1, 1, 'General Counter 2', 'GEN-02', 'active', 1),
(3, 1, 2, 'Verification Counter 1', 'DOC-01', 'active', 1);

INSERT INTO staff (id, company_id, department_id, counter_id, full_name, email, mobile, password_hash, status) VALUES
(1, 1, 1, 1, 'Demo Staff One', 'staff1@demoservice.test', '+91-9000000003', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active'),
(2, 1, 1, 2, 'Demo Staff Two', 'staff2@demoservice.test', '+91-9000000004', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active'),
(3, 1, 2, 3, 'Demo Verification Staff', 'staff3@demoservice.test', '+91-9000000005', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active');

INSERT INTO company_settings (company_id, average_service_minutes, token_prefix, allow_public_tokens) VALUES
(1, 5, 'QF', 1);

-- Sample queue data. These are demo-only records.
INSERT INTO tokens
(id, company_id, department_id, counter_id, token_number, customer_name, customer_mobile, customer_message, status, queue_priority, queue_sequence, estimated_wait_minutes, created_at)
VALUES
(1, 1, 1, 1, 'QF-100', 'Aarav Kumar', '+919111111100', 'Application status enquiry', 'completed', 100, 100, 0, NOW() - INTERVAL 55 MINUTE),
(2, 1, 1, 2, 'QF-101', 'Priya Singh', '+919111111101', 'Please verify my submitted documents', 'serving', 100, 101, 0, NOW() - INTERVAL 35 MINUTE),
(3, 1, 1, 1, 'QF-102', 'Rahul Verma', '+919111111102', 'New service request', 'pending', 100, 102, 10, NOW() - INTERVAL 20 MINUTE),
(4, 1, 1, 2, 'QF-103', 'Neha Sharma', '+919111111103', 'Need help with an application', 'pending', 100, 103, 15, NOW() - INTERVAL 15 MINUTE),
(5, 1, 1, 1, 'QF-104', 'Kabir Das', '+919111111104', 'Please call me again', 'skipped', 100, 104, NULL, NOW() - INTERVAL 10 MINUTE),
(6, 1, 2, 3, 'QF-201', 'Meera Patel', '+919222222201', 'Document verification', 'pending', 100, 201, 5, NOW() - INTERVAL 8 MINUTE);

INSERT INTO queue_events (company_id, token_id, actor_type, event_type, old_status, new_status, notes) VALUES
(1, 1, 'system', 'created', NULL, 'pending', 'Demo token created'),
(1, 1, 'staff', 'completed', 'serving', 'completed', 'Demo token completed'),
(1, 2, 'system', 'created', NULL, 'pending', 'Demo token created'),
(1, 2, 'staff', 'serving', 'called', 'serving', 'Demo token is being served'),
(1, 3, 'system', 'created', NULL, 'pending', 'Demo token created'),
(1, 4, 'system', 'created', NULL, 'pending', 'Demo token created'),
(1, 5, 'system', 'created', NULL, 'pending', 'Demo token created'),
(1, 5, 'staff', 'skipped', 'pending', 'skipped', 'Demo skipped token; active queue position should recalculate'),
(1, 6, 'system', 'created', NULL, 'pending', 'Demo token created');

-- Queue position must be calculated from ACTIVE statuses at read time.
-- Active waiting statuses: pending, called. Exclude skipped, cancelled, no_show, completed.
-- Example position query (adapt counter filter if the UI displays counter-specific position):
-- SELECT t.id, t.token_number,
--   1 + (SELECT COUNT(*) FROM tokens p
--        WHERE p.company_id=t.company_id
--          AND p.department_id=t.department_id
--          AND p.status IN ('pending','called')
--          AND (p.queue_priority < t.queue_priority OR
--               (p.queue_priority=t.queue_priority AND p.queue_sequence<t.queue_sequence))) AS queue_position
-- FROM tokens t
-- WHERE t.id = 3;

-- Demo account emails:
-- Super Admin: superadmin@queueflow.test
-- Company Admin: admin@demoservice.test
-- Staff: staff1@demoservice.test / staff2@demoservice.test / staff3@demoservice.test
-- Demo password: QueueFlow@123
