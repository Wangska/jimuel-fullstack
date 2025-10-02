-- Coffee Web App schema and seed data
-- Engine: MySQL 8+ (compatible with 5.7+)

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Create database if needed (uncomment to use)
-- CREATE DATABASE IF NOT EXISTS `default` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `default`;

-- Users
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Coffees
CREATE TABLE IF NOT EXISTS `coffees` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `description` TEXT NULL,
  `price_cents` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed coffees
INSERT INTO `coffees` (`name`, `description`, `price_cents`) VALUES
('Espresso', 'Strong and bold single shot.', 250),
('Americano', 'Espresso with hot water.', 300),
('Latte', 'Espresso with steamed milk.', 400),
('Cappuccino', 'Espresso with foam and milk.', 380)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);


