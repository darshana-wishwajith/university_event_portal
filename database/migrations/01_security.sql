-- =====================================================================
-- Migration 01: security
-- Makes room for hashed passwords and gives OTP codes an expiry time.
-- Only widens and adds columns, so no data is lost.
-- The passwords were then hashed with a small PHP script. database/uep_db.sql
-- already has the hashed passwords, so that script is no longer needed.
-- =====================================================================
USE `uep_db`;

-- Hashed passwords are 60 characters, so the admin column must be wider
ALTER TABLE `admin` MODIFY `password` varchar(255) NOT NULL;
ALTER TABLE `user` MODIFY `password` varchar(255) NOT NULL;

-- Each OTP code is valid for 10 minutes only
ALTER TABLE `admin` ADD COLUMN `otp_expires_at` datetime DEFAULT NULL AFTER `verification_code`;
ALTER TABLE `user` ADD COLUMN `otp_expires_at` datetime DEFAULT NULL AFTER `verification_code`;
