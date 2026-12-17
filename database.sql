-- =========================================================================
-- LCA FAMILY EXPENSES TRACKER - DATABASE SCHEMA (PHILIPPINE PESO EDITION)
-- Compatible with MySQL / MariaDB (phpMyAdmin, XAMPP, WAMP, Laragon)
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `lca_family_expenses`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `lca_family_expenses`;

DROP TABLE IF EXISTS `expenses`;

CREATE TABLE `expenses` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `description` VARCHAR(100) NOT NULL DEFAULT '',
  `amount` DECIMAL(12, 2) NOT NULL,
  `category` ENUM('food', 'transport', 'entertainment', 'bills', 'other') NOT NULL DEFAULT 'other',
  `expense_date` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_category` (`category`),
  INDEX `idx_expense_date` (`expense_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
