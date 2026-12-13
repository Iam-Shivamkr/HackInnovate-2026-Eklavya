CREATE DATABASE IF NOT EXISTS queueflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE queueflow;

CREATE TABLE companies (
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

CREATE TABLE admins (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,mobile VARCHAR(20) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE categories (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL UNIQUE,is_active TINYINT(1) NOT NULL DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE departments (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,category_id BIGINT UNSIGNED NOT NULL,name VARCHAR(120) NOT NULL,is_active TINYINT(1) NOT NULL DEFAULT 1,UNIQUE KEY uq_department_category_name(category_id,name),CONSTRAINT fk_department_category FOREIGN KEY(category_id) REFERENCES categories(id)) ENGINE=InnoDB;
CREATE TABLE counters (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,department_id BIGINT UNSIGNED NOT NULL,name VARCHAR(80) NOT NULL,is_active TINYINT(1) NOT NULL DEFAULT 1,CONSTRAINT fk_counter_department FOREIGN KEY(department_id) REFERENCES departments(id)) ENGINE=InnoDB;
CREATE TABLE staff (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NULL UNIQUE,mobile VARCHAR(20) NOT NULL UNIQUE,password_hash VARCHAR(255) NOT NULL,department_id BIGINT UNSIGNED NULL,counter_id BIGINT UNSIGNED NULL,is_active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_staff_department FOREIGN KEY(department_id) REFERENCES departments(id) ON DELETE SET NULL,CONSTRAINT fk_staff_counter FOREIGN KEY(counter_id) REFERENCES counters(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE users (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,mobile VARCHAR(20) NOT NULL,email VARCHAR(190) NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_users_mobile(mobile)) ENGINE=InnoDB;
CREATE TABLE department_counters (department_id BIGINT UNSIGNED PRIMARY KEY,last_number INT UNSIGNED NOT NULL DEFAULT 0,CONSTRAINT fk_sequence_department FOREIGN KEY(department_id) REFERENCES departments(id)) ENGINE=InnoDB;
CREATE TABLE tokens (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,department_id BIGINT UNSIGNED NOT NULL,counter_id BIGINT UNSIGNED NULL,token_number VARCHAR(30) NOT NULL,status ENUM('waiting','serving','completed','skipped','cancelled') NOT NULL DEFAULT 'waiting',created_at DATETIME NOT NULL,called_at DATETIME NULL,completed_at DATETIME NULL,UNIQUE KEY uq_department_token(department_id,token_number),INDEX idx_queue_order(department_id,status,created_at),CONSTRAINT fk_token_user FOREIGN KEY(user_id) REFERENCES users(id),CONSTRAINT fk_token_department FOREIGN KEY(department_id) REFERENCES departments(id),CONSTRAINT fk_token_counter FOREIGN KEY(counter_id) REFERENCES counters(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE queue_history (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,token_id BIGINT UNSIGNED NOT NULL,staff_id BIGINT UNSIGNED NULL,action ENUM('created','called','recalled','completed','skipped','cancelled') NOT NULL,notes VARCHAR(255) NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_history_token FOREIGN KEY(token_id) REFERENCES tokens(id),CONSTRAINT fk_history_staff FOREIGN KEY(staff_id) REFERENCES staff(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE whatsapp_logs (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,token_id BIGINT UNSIGNED NOT NULL,mobile VARCHAR(20) NOT NULL,message TEXT NOT NULL,provider_message_id VARCHAR(190) NULL,status ENUM('pending','sent','failed') NOT NULL DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_whatsapp_token FOREIGN KEY(token_id) REFERENCES tokens(id)) ENGINE=InnoDB;
INSERT INTO categories(name) VALUES ('Healthcare'),('Banking'),('Education'),('Government');
INSERT INTO departments(category_id,name) SELECT c.id,d.name FROM categories c JOIN (SELECT 'Healthcare' category,'General' name UNION ALL SELECT 'Healthcare','Dental' UNION ALL SELECT 'Healthcare','Eye' UNION ALL SELECT 'Banking','Account' UNION ALL SELECT 'Banking','Cash' UNION ALL SELECT 'Banking','Loan' UNION ALL SELECT 'Education','Admission' UNION ALL SELECT 'Education','Accounts' UNION ALL SELECT 'Education','Examination' UNION ALL SELECT 'Government','Certificate' UNION ALL SELECT 'Government','Verification' UNION ALL SELECT 'Government','Enquiry') d ON d.category=c.name;
INSERT INTO department_counters(department_id,last_number) SELECT id,0 FROM departments;
-- Generate a password hash with PHP: php -r "echo password_hash('ChangeMe123!', PASSWORD_DEFAULT), PHP_EOL;"
-- Then insert the first admin with the generated hash:
-- INSERT INTO admins(name,email,mobile,password_hash) VALUES ('System Admin','admin@example.com','9999999999','PASTE_HASH_HERE');
