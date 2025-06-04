/* 
 * ======================================================
 *                    DATABASE YARATISH                  
 * ======================================================
 */

-- 1. Avvalgi mavjud database bo‘lsa, uni o‘chirish
DROP DATABASE IF EXISTS task_manager_db;

-- 2. Yangi database yaratish
CREATE DATABASE task_manager_db;

-- 3. Yaratilgan database'ni aktivlashtirish
USE task_manager_db;

-- Foydalanuvchilar jadvali: foydalanuvchi ma'lumotlari saqlanadi
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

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

INSERT INTO users (name, username, password)
VALUES 
('Iqbolshoh Ilhomjonov', 'iqbolshoh', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW'),
('Sindor Ostonov', 'sindor', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW'),
('Doston Davlatov', 'doston', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW'),
('Elnazar Sharopov', 'elnazar', '$2y$10$gIKUrsLRB.U7ee9Fv9nib.di2NgMYvAeqqWGoB5aFXpHoxIv/igkW');

INSERT INTO tasks (user_id, title, description, deadline)
VALUES 
(1, 'Laravel loyihasini yakunlash', 'Admin panel va front interfeys tugallansin', '2025-06-10 18:00:00'),
(1, 'GitHub portfolio tozalash', 'Keraksiz repolarni o‘chirish, yangi readme yozish', '2025-06-07 23:59:59'),
(2, 'O‘quvchilarga dars tayyorlash', 'C++ array va string bo‘yicha misollar', '2025-06-08 10:00:00'),
(2, 'Frontend loyihani review qilish', 'Bootstrap layout to‘g‘riligini tekshirish', '2025-06-09 14:00:00'),
(3, 'Telegram botni sozlash', 'Webhooklar va inline keyboard tekshirish', '2025-06-11 20:00:00'),
(4, 'Marketing reja tayyorlash', 'Instagram reklama strategiyasi yozish', '2025-06-07 12:00:00'),
(4, 'Blog yozuvi tayyorlash', 'Laravel 12 ning yangi xususiyatlari haqida', '2025-06-10 17:00:00');
