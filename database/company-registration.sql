-- QueueFlow multi-company registration
-- Import after selecting the queueflow database, or run the complete queueflow.sql.

USE queueflow;

CREATE TABLE IF NOT EXISTS companies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_code VARCHAR(32) NOT NULL UNIQUE,
    company_name VARCHAR(160) NOT NULL,
    owner_name VARCHAR(120) NOT NULL,
    mobile VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    business_type VARCHAR(100) NOT NULL,
    address VARCHAR(500) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('active','suspended','pending') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
