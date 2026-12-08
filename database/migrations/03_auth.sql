-- Phase 3: sign in and register screens
-- Run once on uep_db. Nothing is dropped.

-- New sponsor accounts wait for an admin before they can sign in
INSERT INTO `user_status` (`user_status_id`, `user_status_name`) VALUES (3, 'pending');

-- Students give their registration number (for example ITT/2023/123)
ALTER TABLE `user` ADD COLUMN `registration_number` VARCHAR(30) NULL AFTER `department_id`;

-- Sample registration number for the test student
UPDATE `user` SET `registration_number` = 'ITT/2023/001' WHERE `email` = 'student@uep.test';
