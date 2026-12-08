-- =====================================================================
-- Migration 01: security
-- Makes room for hashed passwords and gives OTP codes an expiry time.
-- Only widens and adds columns, so no data is lost.
-- After running this, run:  php database/hashPasswords.php
-- =====================================================================
USE `uep_db`;

-- Hashed passwords are 60 characters, so the admin column must be wider
ALTER TABLE `admin` MODIFY `password` varchar(255) NOT NULL;
ALTER TABLE `user` MODIFY `password` varchar(255) NOT NULL;

-- Each OTP code is valid for 10 minutes only
ALTER TABLE `admin` ADD COLUMN `otp_expires_at` datetime DEFAULT NULL AFTER `verification_code`;
ALTER TABLE `user` ADD COLUMN `otp_expires_at` datetime DEFAULT NULL AFTER `verification_code`;
