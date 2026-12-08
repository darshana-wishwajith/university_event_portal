-- Phase 9: super admin dashboard (admin units, switching admins off, a sponsor waiting for approval)
-- Run once on uep_db. Nothing is dropped.

-- The unit an admin organises events for, and whether the admin account can still sign in
ALTER TABLE `admin`
  ADD COLUMN `organising_unit` VARCHAR(80) NULL AFTER `name`,
  ADD COLUMN `is_active` TINYINT NOT NULL DEFAULT 1 AFTER `user_role_id`,
  ADD COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `is_active`;

UPDATE `admin` SET `organising_unit` = 'Faculty of Technology', `created_at` = '2025-08-01 09:00:00' WHERE `email` = 'admin@uep.test';
UPDATE `admin` SET `organising_unit` = 'Faculty of Management', `created_at` = '2025-08-01 09:00:00' WHERE `email` = 'admin2@uep.test';
UPDATE `admin` SET `organising_unit` = 'All units (Super Admin)', `created_at` = '2025-08-01 09:00:00' WHERE `email` = 'superadmin@uep.test';

-- A new sponsor account waiting for approval (password Test@1234, copied from the first test sponsor)
INSERT INTO `user` (`email`, `f_name`, `l_name`, `organisation`, `dob`, `whatsapp_number`, `password`, `gender_id`, `user_role_id`, `status_id`, `created_at`)
SELECT 'newsponsor@uep.test', 'Ruwini', 'Fernando', 'Island Print House', '1990-04-12', '0771234599', `password`, 2, 5, 3, NOW() - INTERVAL 1 DAY
FROM `user` WHERE `email` = 'sponsor@uep.test';
