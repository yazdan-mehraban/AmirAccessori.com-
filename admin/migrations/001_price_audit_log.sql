-- Migration 001: Bulk price audit log
-- Safe to re-run (IF NOT EXISTS). Does not alter existing product tables.
-- Run against a LOCAL copy of the database only.

CREATE TABLE IF NOT EXISTS `price_audit_log` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `operation_id` VARCHAR(36) NOT NULL,
  `admin_username` VARCHAR(100) NOT NULL DEFAULT '',
  `product_table` VARCHAR(40) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `product_title` VARCHAR(100) NOT NULL DEFAULT '',
  `brand` VARCHAR(40) NOT NULL DEFAULT '',
  `old_price` INT(11) NOT NULL,
  `new_price` INT(11) NOT NULL,
  `operation_type` VARCHAR(40) NOT NULL,
  `adjustment_value` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_operation` (`operation_id`),
  KEY `idx_product` (`product_table`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
