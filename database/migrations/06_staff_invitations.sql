-- Phase 6: staff dashboard (admins invite academic staff to events)
-- Run once on uep_db. Nothing is dropped.

CREATE TABLE `staff_invitation` (
  `invitation_id` INT NOT NULL AUTO_INCREMENT,
  `event_id` INT NOT NULL,
  `staff_email` VARCHAR(100) NOT NULL,
  `invited_by` VARCHAR(100) NOT NULL COMMENT 'Email of the admin who sent it',
  `role` VARCHAR(40) NOT NULL COMMENT 'For example Guest speaker, Judge, Chief guest',
  `message` VARCHAR(500) NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'invited' COMMENT 'invited, accepted or declined',
  `staff_note` VARCHAR(500) NULL COMMENT 'Note from the staff member to the organiser',
  `invited_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `responded_at` DATETIME NULL,
  PRIMARY KEY (`invitation_id`),
  UNIQUE KEY `one_invitation_per_event` (`event_id`, `staff_email`),
  KEY `fk_invitation_staff_idx` (`staff_email`),
  KEY `fk_invitation_admin_idx` (`invited_by`),
  CONSTRAINT `fk_invitation_event` FOREIGN KEY (`event_id`) REFERENCES `event` (`event_id`),
  CONSTRAINT `fk_invitation_staff` FOREIGN KEY (`staff_email`) REFERENCES `user` (`email`),
  CONSTRAINT `fk_invitation_admin` FOREIGN KEY (`invited_by`) REFERENCES `admin` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- Sample invitations for the test staff member
INSERT INTO `staff_invitation` (`event_id`, `staff_email`, `invited_by`, `role`, `message`, `status`, `staff_note`, `invited_at`, `responded_at`) VALUES
(3, 'staff@uep.test', 'admin@uep.test', 'Guest speaker', 'We would be honoured if you could give a 20-minute talk on applied machine learning research at the faculty.', 'invited', NULL, NOW() - INTERVAL 2 DAY, NULL),
(13, 'staff@uep.test', 'admin@uep.test', 'Judge', 'Please help us judge the student product stalls in the afternoon session.', 'invited', NULL, NOW() - INTERVAL 1 DAY, NULL),
(1, 'staff@uep.test', 'admin@uep.test', 'Chief guest', 'Please open the expo and award the best innovation prize.', 'accepted', 'Happy to join. I will need a projector for the opening speech.', NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 9 DAY),
(2, 'staff@uep.test', 'admin@uep.test', 'Judge', 'Judge the robotics final round.', 'accepted', NULL, NOW() - INTERVAL 12 DAY, NOW() - INTERVAL 11 DAY),
(5, 'staff@uep.test', 'admin2@uep.test', 'Attendee', 'Join the staff team for the friendly match.', 'declined', 'Sorry, I am away that weekend.', NOW() - INTERVAL 8 DAY, NOW() - INTERVAL 7 DAY),
(7, 'staff@uep.test', 'admin@uep.test', 'Session chair', 'Chair the morning research session.', 'accepted', NULL, '2026-09-20 10:00:00', '2026-09-21 09:00:00'),
(1, 'chathura.ekanayake@uep.test', 'admin@uep.test', 'Judge', 'Judge the innovation stalls.', 'invited', NULL, NOW() - INTERVAL 1 DAY, NULL);

-- Sample notifications for the test staff member
INSERT INTO `notification` (`user_email`, `title`, `body`, `icon`, `type`, `link`, `is_read`, `created_at`) VALUES
('staff@uep.test', 'New invitation', 'You are invited as Judge at Food Technology Expo.', 'mail-open', 'general', 'staffDashboard.php?page=invitations', 0, NOW() - INTERVAL 1 DAY),
('staff@uep.test', 'New invitation', 'You are invited as Guest speaker at AI Research Symposium.', 'mail-open', 'general', 'staffDashboard.php?page=invitations', 1, NOW() - INTERVAL 2 DAY);
