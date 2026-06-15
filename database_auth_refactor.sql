-- Authentication & RBAC Refactor Migration
-- Adds security and login tracking columns to the users table

ALTER TABLE `users`
ADD COLUMN `last_login_ip` VARCHAR(45) NULL AFTER `last_login`;