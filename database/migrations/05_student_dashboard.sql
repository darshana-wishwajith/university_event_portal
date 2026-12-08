-- Phase 5: student dashboard (notifications, star ratings, profile settings)
-- Run once on uep_db. Nothing is dropped.

-- Messages shown in the bell and on the Notifications page
CREATE TABLE `notification` (
  `notification_id` INT NOT NULL AUTO_INCREMENT,
  `user_email` VARCHAR(100) NOT NULL,
  `title` VARCHAR(120) NOT NULL,
  `body` VARCHAR(250) NOT NULL,
  `icon` VARCHAR(20) NOT NULL DEFAULT 'bell' COMMENT 'Icon name from include/helpers.php',
  `type` VARCHAR(20) NOT NULL DEFAULT 'general' COMMENT 'general or reminder',
  `link` VARCHAR(200) NULL,
  `is_read` TINYINT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `notification_user_idx` (`user_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Feedback now has a 1 to 5 star rating and can be public or only for organisers
ALTER TABLE `event_feedback`
  MODIFY `feedback_content` VARCHAR(1000) NOT NULL,
  ADD COLUMN `rating` TINYINT NULL AFTER `feedback_content`,
  ADD COLUMN `visibility` VARCHAR(10) NOT NULL DEFAULT 'public' COMMENT 'public or private' AFTER `rating`;
UPDATE `event_feedback` SET `rating` = 4 + (`event_feedback_id` % 2);

-- When the account was made, and the user's email choices
ALTER TABLE `user`
  ADD COLUMN `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN `email_reminders` TINYINT NOT NULL DEFAULT 1,
  ADD COLUMN `new_event_alerts` TINYINT NOT NULL DEFAULT 1;
UPDATE `user` SET `created_at` = '2026-06-15 10:00:00';

-- Sample notifications for the test student
INSERT INTO `notification` (`user_email`, `title`, `body`, `icon`, `type`, `link`, `is_read`, `created_at`) VALUES
('student@uep.test', 'Reminder: TechNova 2026 is soon', 'TechNova 2026 Innovation Expo starts on 20 Dec at 9:00 AM. Bring your ticket.', 'bell', 'reminder', 'eventReview.php?eventId=1', 0, NOW() - INTERVAL 1 HOUR),
('student@uep.test', 'Ticket ready', 'Your ticket for RUSL Robotics Challenge Final is ready.', 'ticket', 'general', 'studentDashboard.php?page=tickets', 0, NOW() - INTERVAL 3 HOUR),
('student@uep.test', 'Feedback approved', 'Your review of Annual Library Book Fair is now public.', 'check-circle', 'general', 'studentDashboard.php?page=feedback', 0, NOW() - INTERVAL 1 DAY),
('student@uep.test', 'New event in your faculty', 'Food Technology Expo registration is open.', 'calendar', 'general', 'eventReview.php?eventId=13', 1, NOW() - INTERVAL 2 DAY),
('student@uep.test', 'Give feedback on Rajarata Research Week', 'Tell the organisers what you thought.', 'message', 'general', 'studentDashboard.php?page=events&tab=past', 1, NOW() - INTERVAL 5 DAY);
