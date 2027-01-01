/* 
 * ======================================================
 *                   DATABASE SETUP
 * ======================================================
 */

-- 1. Create the database if it does not exist yet
CREATE DATABASE IF NOT EXISTS task_manager_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 2. Switch to the database
USE task_manager_db;

-- Users table: account details
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tasks table: every task belongs to one user
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    deadline DATETIME,
    is_completed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO users (name, username, password)
VALUES 
('Iqbolshoh Ilhomjonov', 'iqbolshoh', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW'),
('Sindor Ostonov', 'sindor', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW'),
('Doston Davlatov', 'doston', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW'),
('Elnazar Sharopov', 'elnazar', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW');

INSERT INTO tasks (user_id, title, description, deadline)
VALUES 
(1, 'Laravel loyihasini yakunlaş', 'Admin panel va front interfeys tugallansin', '2025-06-10 18:00:00'),
(1, 'GitHub portfolio tozalaş', 'Keraksiz repolarni öçiriş, yangi readme yoziş', '2025-06-07 23:59:59'),
(2, 'Öquvçilarga dars tayyorlaş', 'C++ array va string böyiça misollar', '2025-06-08 10:00:00'),
(2, 'Frontend loyihani review qiliş', 'Bootstrap layout töğriligini tekşiriş', '2025-06-09 14:00:00'),
(3, 'Telegram botni sozlaş', 'Webhooklar va inline keyboard tekşiriş', '2025-06-11 20:00:00'),
(4, 'Marketing reja tayyorlaş', 'Instagram reklama strategiyasi yoziş', '2025-06-07 12:00:00'),
(4, 'Blog yozuvi tayyorlaş', 'Laravel 12 ning yangi xususiyatlari haqida', '2025-06-10 17:00:00');
