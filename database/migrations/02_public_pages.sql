-- =====================================================================
-- Migration 02: public pages
-- Adds what the landing, event details, announcements and gallery
-- pages need. Only adds tables and columns (or makes them wider),
-- so no existing data is lost. Safe to read top to bottom.
-- =====================================================================
USE `uep_db`;

-- ---------- event: more details for each event ----------
-- New events get their id automatically (needed by "Create event" later)
SET FOREIGN_KEY_CHECKS = 0;
ALTER TABLE `event` MODIFY `event_id` int NOT NULL AUTO_INCREMENT;
SET FOREIGN_KEY_CHECKS = 1;

ALTER TABLE `event`
  MODIFY `event_name` varchar(120) NOT NULL,
  MODIFY `event_description` varchar(2000) NOT NULL,
  MODIFY `event_venue` varchar(120) NOT NULL,
  ADD COLUMN `faculty_id` int DEFAULT NULL COMMENT 'Faculty that organises the event',
  ADD COLUMN `department_id` int DEFAULT NULL COMMENT 'Department that organises the event',
  ADD COLUMN `capacity` int DEFAULT NULL COMMENT 'Maximum participants, NULL = no limit',
  ADD COLUMN `registration_deadline` date DEFAULT NULL COMMENT 'Last day to register, NULL = event day',
  ADD COLUMN `ticket_price` decimal(10,2) NOT NULL DEFAULT 0 COMMENT 'Price for paid events (LKR)',
  ADD COLUMN `budget_goal` decimal(12,2) DEFAULT NULL COMMENT 'Sponsorship money the event needs (LKR)',
  ADD COLUMN `created_by` varchar(100) DEFAULT NULL COMMENT 'Email of the admin who created it',
  ADD COLUMN `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD KEY `fk_event_faculty1_idx` (`faculty_id`),
  ADD KEY `fk_event_department1_idx` (`department_id`),
  ADD CONSTRAINT `fk_event_faculty1` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`),
  ADD CONSTRAINT `fk_event_department1` FOREIGN KEY (`department_id`) REFERENCES `department` (`department_id`);

-- ---------- event_registration: cancelled registrations stay in the table ----------
ALTER TABLE `event_registration`
  ADD COLUMN `status` varchar(20) NOT NULL DEFAULT 'registered' COMMENT 'registered or cancelled';

-- ---------- sponsorship_request: how much money is offered ----------
ALTER TABLE `sponsorship_request`
  ADD COLUMN `amount` decimal(12,2) NOT NULL DEFAULT 0 COMMENT 'Amount offered (LKR)';

-- ---------- announcement: news that people can't register for ----------
CREATE TABLE IF NOT EXISTS `announcement` (
  `announcement_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `body` varchar(3000) NOT NULL,
  `image_path` varchar(250) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL COMMENT 'Email of the admin who posted it',
  `published_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`announcement_id`),
  KEY `fk_announcement_admin1_idx` (`created_by`),
  CONSTRAINT `fk_announcement_admin1` FOREIGN KEY (`created_by`) REFERENCES `admin` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- ---------- media_album: details for each photo or video ----------
ALTER TABLE `media_album`
  ADD COLUMN `uploaded_by` varchar(100) DEFAULT NULL COMMENT 'Email of the user or admin who uploaded it',
  ADD COLUMN `approval_status` int NOT NULL DEFAULT 2 COMMENT 'Admin uploads are approved (2), student uploads start pending (1)',
  ADD COLUMN `uploaded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ADD KEY `fk_media_album_approval_status1_idx` (`approval_status`),
  ADD CONSTRAINT `fk_media_album_approval_status1` FOREIGN KEY (`approval_status`) REFERENCES `approval_status` (`approval_status_id`);


-- =====================================================================
-- Sample data
-- =====================================================================

-- Organising faculty, capacity, deadline, price and sponsorship goal for the seeded events
UPDATE `event` SET `faculty_id` = 1, `department_id` = 1, `capacity` = 400, `registration_deadline` = '2026-12-18', `budget_goal` = 400000, `created_by` = 'admin@uep.test' WHERE `event_id` = 1;
UPDATE `event` SET `faculty_id` = 1, `department_id` = 2, `capacity` = 150, `registration_deadline` = '2026-12-13', `budget_goal` = 150000, `created_by` = 'admin@uep.test' WHERE `event_id` = 2;
UPDATE `event` SET `faculty_id` = 1, `department_id` = 1, `capacity` = 120, `registration_deadline` = '2027-01-08', `created_by` = 'admin@uep.test' WHERE `event_id` = 3;
UPDATE `event` SET `faculty_id` = 1, `capacity` = 60, `registration_deadline` = '2026-12-07', `created_by` = 'admin2@uep.test' WHERE `event_id` = 4;
UPDATE `event` SET `capacity` = 500, `budget_goal` = 120000, `created_by` = 'admin2@uep.test' WHERE `event_id` = 5;
UPDATE `event` SET `ticket_price` = 200, `capacity` = 300, `created_by` = 'admin2@uep.test' WHERE `event_id` = 6;
UPDATE `event` SET `faculty_id` = 2, `capacity` = 250, `created_by` = 'admin@uep.test' WHERE `event_id` = 7;
UPDATE `event` SET `faculty_id` = 3, `capacity` = 80, `created_by` = 'admin2@uep.test' WHERE `event_id` = 8;
UPDATE `event` SET `faculty_id` = 1, `department_id` = 1, `ticket_price` = 500, `capacity` = 64, `registration_deadline` = '2027-02-01', `budget_goal` = 100000, `created_by` = 'admin@uep.test' WHERE `event_id` = 9;
UPDATE `event` SET `ticket_price` = 300, `capacity` = 2, `registration_deadline` = '2026-12-26', `budget_goal` = 80000, `created_by` = 'admin2@uep.test' WHERE `event_id` = 10;
UPDATE `event` SET `faculty_id` = 1, `department_id` = 1, `ticket_price` = 1500, `capacity` = 40, `created_by` = 'admin@uep.test' WHERE `event_id` = 11;
UPDATE `event` SET `faculty_id` = 4, `created_by` = 'admin2@uep.test' WHERE `event_id` = 12;
UPDATE `event` SET `faculty_id` = 1, `department_id` = 5, `capacity` = 200, `registration_deadline` = '2027-03-01', `created_by` = 'admin@uep.test' WHERE `event_id` = 13;
UPDATE `event` SET `capacity` = 600, `created_by` = 'admin2@uep.test' WHERE `event_id` = 14;

-- Amounts for the seeded sponsorship requests
UPDATE `sponsorship_request` SET `amount` = CASE `sponsorship_request_id`
  WHEN 1 THEN 250000 WHEN 2 THEN 100000 WHEN 3 THEN 30000
  WHEN 4 THEN 50000  WHEN 5 THEN 80000  WHEN 6 THEN 75000 ELSE `amount` END;

-- Seeded media was added by admins
UPDATE `media_album` SET `uploaded_by` = 'admin@uep.test' WHERE `uploaded_by` IS NULL;

-- Announcements
INSERT IGNORE INTO `announcement` (`announcement_id`, `title`, `body`, `image_path`, `created_by`, `published_at`) VALUES
  (1, 'Semester II exam timetable released', 'The Semester II examination timetables for all faculties are now available on the LMS. Check your faculty notice board for venue changes.', NULL, 'admin@uep.test', '2026-12-07 09:00:00'),
  (2, 'Library open until 10 PM during exams', 'From 10 December to 10 January the Main Library will stay open until 10 PM on weekdays to support exam preparation.', NULL, 'admin2@uep.test', '2026-12-05 14:30:00'),
  (3, 'Call for volunteers: TechNova 2026', 'The organising committee needs 40 student volunteers for registration, stalls and guiding visitors. Volunteers get a certificate and a T-shirt.', 'assets/Annoucements/am1.png', 'admin@uep.test', '2026-12-02 10:00:00'),
  (4, 'Shuttle service for Mihintale campus events', 'A free shuttle runs from Anuradhapura New Town to the Mihintale premises every 30 minutes on event days, starting at 7:00 AM.', NULL, 'admin2@uep.test', '2026-11-28 08:15:00'),
  (5, 'Results of the Poster Design Competition', 'Congratulations to the winners of this year''s Poster Design Competition. Winning posters are on display in the FSSH Art Studio and in the gallery.', NULL, 'admin@uep.test', '2026-11-10 16:00:00'),
  (6, 'Sports Council elections', 'Nominations for the 2027 Sports Council close on 20 December. Forms are available at the Physical Education Unit.', NULL, 'admin2@uep.test', '2026-11-05 11:00:00');
