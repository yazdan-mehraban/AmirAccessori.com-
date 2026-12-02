-- Additive ecommerce foundation (safe to re-run checks via app bootstrap).
-- Run against LOCAL DB only: amiraccessori

-- Stock on product tables
ALTER TABLE `pods_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `vape_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `iqos_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `salt_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `juice_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `coil_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `podmod_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;
ALTER TABLE `podekbar_products` ADD COLUMN IF NOT EXISTS `stock` INT(11) NOT NULL DEFAULT 100 AFTER `price`;

-- Order grouping + priced lines
ALTER TABLE `sell` ADD COLUMN IF NOT EXISTS `order_code` VARCHAR(40) NOT NULL DEFAULT '' AFTER `sell_id`;
ALTER TABLE `sell` ADD COLUMN IF NOT EXISTS `unit_price` INT(11) NOT NULL DEFAULT 0 AFTER `tedad`;
ALTER TABLE `sell` ADD COLUMN IF NOT EXISTS `line_total` INT(11) NOT NULL DEFAULT 0 AFTER `unit_price`;
ALTER TABLE `sell` ADD COLUMN IF NOT EXISTS `shipping_cost` INT(11) NOT NULL DEFAULT 0 AFTER `post`;
ALTER TABLE `sell` ADD COLUMN IF NOT EXISTS `choice` VARCHAR(100) NOT NULL DEFAULT '' AFTER `vazeyat`;

-- Cart variant persistence
ALTER TABLE `sabad` ADD COLUMN IF NOT EXISTS `choice` VARCHAR(100) NOT NULL DEFAULT '' AFTER `tedad`;
