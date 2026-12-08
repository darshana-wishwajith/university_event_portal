-- Phase 8: admin dashboard (draft events, check-in, announcement options, activity log)
-- Run once on uep_db. Nothing is dropped, only new columns, a new table and sample rows are added.

-- Events can be saved as a draft (0) before they are published (1), and can have an end time
ALTER TABLE `event`
  ADD COLUMN `is_published` TINYINT NOT NULL DEFAULT 1 AFTER `budget_goal`,
  ADD COLUMN `end_time` VARCHAR(45) NULL AFTER `event_time`;

-- Mark people as present at the entrance
ALTER TABLE `event_registration`
  ADD COLUMN `checked_in` TINYINT NOT NULL DEFAULT 0 AFTER `status`;

-- Announcement category, who it is for, and drafts.
-- A published_at in the future means the announcement is scheduled.
ALTER TABLE `announcement`
  ADD COLUMN `category` VARCHAR(40) NOT NULL DEFAULT 'General' AFTER `body`,
  ADD COLUMN `audience` VARCHAR(20) NOT NULL DEFAULT 'everyone' COMMENT 'everyone, students or staff' AFTER `category`,
  ADD COLUMN `is_draft` TINYINT NOT NULL DEFAULT 0 AFTER `audience`;

-- What admins did, shown to the super admin (screen 08.05)
CREATE TABLE `activity_log` (
  `activity_id` INT NOT NULL AUTO_INCREMENT,
  `actor_email` VARCHAR(100) NOT NULL,
  `actor_name` VARCHAR(100) NOT NULL,
  `action` VARCHAR(100) NOT NULL COMMENT 'For example Created event',
  `target` VARCHAR(150) NOT NULL COMMENT 'What it was done to, for example the event name',
  `icon` VARCHAR(30) NOT NULL DEFAULT 'info',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`activity_id`),
  KEY `activity_time_idx` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- ---------- Sample data ----------
UPDATE `event` SET `end_time` = '16:00' WHERE `event_id` IN (1, 2, 13);
UPDATE `event` SET `end_time` = '16:30' WHERE `event_id` = 3;
UPDATE `event` SET `end_time` = '13:00' WHERE `event_id` = 4;

-- A draft event that is not shown to the public yet
INSERT INTO `event` (`event_name`, `event_description`, `event_time`, `end_time`, `event_venue`, `event_payment_status`, `event_participation_eligibilty`, `event_happening_status`, `category_id`, `event_date`, `event_image_id`, `faculty_id`, `capacity`, `registration_deadline`, `ticket_price`, `budget_goal`, `is_published`, `created_by`) VALUES
('Startup Pitch Night', 'Student teams pitch their startup ideas to a panel of industry mentors. The best three teams win seed funding.', '18:00', '21:00', 'Faculty of Technology Auditorium', 1, 1, 1, 1, '2027-03-20', 1, 1, 150, '2027-03-15', 0.00, 200000.00, 0, 'admin@uep.test');

-- People who came to past events
UPDATE `event_registration` INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id`
  SET `event_registration`.`checked_in` = 1
  WHERE `event`.`event_date` < CURDATE() AND `event_registration`.`status` = 'registered';

UPDATE `announcement` SET `category` = 'Academic' WHERE `announcement_id` = 1;
UPDATE `announcement` SET `category` = 'Administrative' WHERE `announcement_id` = 2;
UPDATE `announcement` SET `category` = 'Events' WHERE `announcement_id` = 3;

INSERT INTO `announcement` (`title`, `body`, `category`, `audience`, `is_draft`, `created_by`, `published_at`) VALUES
('Convocation 2027 registration', 'Registration for graduands opens next month. Please check your faculty notice board for the documents you need.', 'Academic', 'students', 0, 'admin@uep.test', NOW() + INTERVAL 10 DAY),
('Hostel maintenance week', 'Water will be off in Block C from 9 AM to 1 PM during maintenance week.', 'Administrative', 'everyone', 1, 'admin@uep.test', NOW());

INSERT INTO `activity_log` (`actor_email`, `actor_name`, `action`, `target`, `icon`, `created_at`) VALUES
('admin@uep.test', 'Nimal Rathnayake (Tech Admin)', 'Created event', 'Startup Pitch Night', 'calendar', NOW() - INTERVAL 2 DAY),
('admin@uep.test', 'Nimal Rathnayake (Tech Admin)', 'Approved sponsorship', 'TechNova 2026 Innovation Expo', 'briefcase', '2026-11-21 08:10:00'),
('admin2@uep.test', 'Chamari Dissanayake (FMS Admin)', 'Rejected sponsorship', 'Kadapatha Film Night', 'briefcase', '2026-12-02 09:30:00'),
('admin@uep.test', 'Nimal Rathnayake (Tech Admin)', 'Invited staff', 'AI Research Symposium', 'mail', NOW() - INTERVAL 2 DAY),
('superadmin@uep.test', 'Prof. Sunil Wijesinghe', 'Approved sponsor account', 'sponsor2@uep.test', 'check-circle', NOW() - INTERVAL 5 DAY);
