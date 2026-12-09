CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;
CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS site_settings (
 setting_key VARCHAR(80) PRIMARY KEY,
 setting_value TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS projects (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 category VARCHAR(120) NOT NULL,
 description TEXT NOT NULL,
 tech_stack VARCHAR(500) NOT NULL DEFAULT '',
 status VARCHAR(80) NOT NULL DEFAULT 'In Development',
 project_url VARCHAR(500) DEFAULT NULL,
 visual_class VARCHAR(60) NOT NULL DEFAULT 'art-smartincome',
 sort_order INT NOT NULL DEFAULT 0,
 is_published TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS contact_messages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 subject VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_contact_status_created(status,created_at)
) ENGINE=InnoDB;
INSERT IGNORE INTO site_settings(setting_key,setting_value) VALUES
('github_url','#'),('linkedin_url','#'),('email',''),('location','Bahir Dar, Ethiopia'),
('profile_name','Habtemaryam Abebaw'),('headline','Aspiring Software Developer');
INSERT INTO projects(title,category,description,tech_stack,status,project_url,visual_class,sort_order)
SELECT 'SmartIncome Pro','Finance Management · Mobile','A personal, family and business finance application concept for recording income, expenses, savings and financial reports, including income from electrical installation work.','React Native, Expo, TypeScript, SQLite, Supabase','In Development',NULL,'art-smartincome',1
WHERE NOT EXISTS(SELECT 1 FROM projects WHERE title='SmartIncome Pro');
INSERT INTO projects(title,category,description,tech_stack,status,project_url,visual_class,sort_order)
SELECT 'MiniBiz','Business Organization · Concept','A small-business management concept intended to help organize business activities, income, expenses and daily records in one place.','Business Management, Finance, Software Planning','Concept / Planning',NULL,'art-minibiz',2
WHERE NOT EXISTS(SELECT 1 FROM projects WHERE title='MiniBiz');
INSERT INTO projects(title,category,description,tech_stack,status,project_url,visual_class,sort_order)
SELECT 'FixMate','Repair Services · Mobile & Web','A repair service management platform designed to help customers submit repair requests and technicians manage service requests and repair progress.','Flutter, Dart, Firebase, Mobile, Web','In Development',NULL,'art-fixmate',3
WHERE NOT EXISTS(SELECT 1 FROM projects WHERE title='FixMate');
