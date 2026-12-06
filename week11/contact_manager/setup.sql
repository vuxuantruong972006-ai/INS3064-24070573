-- Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
-- Create the database without deleting existing contacts.
CREATE DATABASE IF NOT EXISTS contact_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager;
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE,
    phone VARCHAR(20),
    group_name VARCHAR(50) DEFAULT 'General',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Sample contacts. Existing email addresses are left unchanged on reruns.
INSERT INTO contacts (name,email,phone,group_name,notes) VALUES ('Nguyen Minh Anh','minhanh@example.com','0901000001','Friends','Classmate') ON DUPLICATE KEY UPDATE id=id;
INSERT INTO contacts (name,email,phone,group_name,notes) VALUES ('Tran Hoang Nam','hoangnam@example.com','0901000002','Work','Project partner') ON DUPLICATE KEY UPDATE id=id;
INSERT INTO contacts (name,email,phone,group_name,notes) VALUES ('Le Thu Ha','thuha@example.com','0901000003','Family','Family contact') ON DUPLICATE KEY UPDATE id=id;
INSERT INTO contacts (name,email,phone,group_name,notes) VALUES ('Pham Duc Long','duclong@example.com','0901000004','General','University contact') ON DUPLICATE KEY UPDATE id=id;
INSERT INTO contacts (name,email,phone,group_name,notes) VALUES ('Vo Ngoc Linh','ngoclinh@example.com','0901000005','Other','Study group') ON DUPLICATE KEY UPDATE id=id;
