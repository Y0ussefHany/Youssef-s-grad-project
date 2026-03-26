-- ============================================================
-- Code Vortex Library System — Full Database Setup
-- Database: library_system
-- Run this file in phpMyAdmin or MySQL command line
-- ============================================================

CREATE DATABASE IF NOT EXISTS `library_system`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `library_system`;

-- Drop existing tables (in correct order for foreign keys)
DROP TABLE IF EXISTS `borrow_records`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
  `id`       INT(11)      NOT NULL AUTO_INCREMENT COMMENT 'رقم المستخدم',
  `name`     VARCHAR(50)  NOT NULL                COMMENT 'اسم المستخدم',
  `email`    VARCHAR(50)  NOT NULL                COMMENT 'البريد الإلكتروني',
  `password` VARCHAR(255) NOT NULL                COMMENT 'كلمة السر (مشفر)',
  `role`     ENUM('superadmin','admin','user') NOT NULL DEFAULT 'user' COMMENT 'الصلاحية',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name`  (`name`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample users
-- Passwords are hashed with password_hash('password123', PASSWORD_DEFAULT)
-- Change these passwords after first login!
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `role`) VALUES
('admin',     'admin@codevortex.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('youssef',   'youssef@codevortex.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
('ahmed',     'ahmed@example.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
-- All sample passwords = password
-- (login with username: admin / youssef / ahmed, password: password)

-- ============================================================
-- Table: books
-- ============================================================
CREATE TABLE IF NOT EXISTS `books` (
  `id`       INT(11)      NOT NULL AUTO_INCREMENT COMMENT 'رقم الكتاب',
  `title`    VARCHAR(100) NOT NULL                COMMENT 'اسم الكتاب',
  `author`   VARCHAR(50)  NOT NULL                COMMENT 'المؤلف',
  `category` VARCHAR(50)  NOT NULL                COMMENT 'التصنيف',
  `quantity` INT(11)      NOT NULL DEFAULT 1      COMMENT 'عدد النسخ المتاحة',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample books
INSERT IGNORE INTO `books` (`title`, `author`, `category`, `quantity`) VALUES
('تعلم البرمجة',          'أحمد علي',        'برمجة',       5),
('تصميم المواقع',          'محمود سعيد',      'تصميم',       3),
('أساسيات الشبكات',        'هشام عبد الله',   'شبكات',       4),
('هندسة البرمجيات',        'كريم يوسف',       'هندسة',       2),
('قواعد البيانات',          'وليد إبراهيم',    'قواعد بيانات',6),
('الذكاء الاصطناعي',       'سارة أحمد',       'ذكاء اصطناعي',3),
('أمن المعلومات',           'طارق حسن',        'أمن',         2),
('تطوير تطبيقات الجوال',   'منى رضا',         'تطوير',       4);

-- ============================================================
-- Table: borrow_records
-- ============================================================
CREATE TABLE IF NOT EXISTS `borrow_records` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT COMMENT 'رقم العملية',
  `user_id`     INT(11) NOT NULL               COMMENT 'رقم المستخدم',
  `book_id`     INT(11) NOT NULL               COMMENT 'رقم الكتاب',
  `borrow_date` DATE    NOT NULL               COMMENT 'تاريخ الاستعارة',
  `return_date` DATE    NOT NULL               COMMENT 'تاريخ الإرجاع المتوقع',
  `status`      ENUM('borrowed','returned') NOT NULL DEFAULT 'borrowed' COMMENT 'حالة الكتاب',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `fk_borrow_user` FOREIGN KEY (`user_id`) REFERENCES `users`  (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_borrow_book` FOREIGN KEY (`book_id`) REFERENCES `books`  (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Done! Import this file in phpMyAdmin:
--   Database > Import > Choose file > library_system_full.sql
-- ============================================================
