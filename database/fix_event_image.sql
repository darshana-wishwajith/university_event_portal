-- =====================================================================
-- NOT YET RUN. Schema fix for the local uep_db.
--
-- loadEvents.php and eventReview.php join `event_image` on
-- `event`.`event_image_id`, but the schema forward-engineered from the ER
-- diagram has neither, so the event list and event details page fail with
-- "Table 'uep_db.event_image' doesn't exist".
--
-- This restores the table and column exactly as they were in the old Aiven
-- database (see uep_db.sql), then gives the 14 seeded events their card
-- images. Also add them to the ER diagram so the next forward-engineer
-- keeps them.
-- =====================================================================
USE `uep_db`;

CREATE TABLE IF NOT EXISTS `event_image` (
  `event_image_id` int NOT NULL AUTO_INCREMENT,
  `event_image_path` varchar(200) NOT NULL,
  PRIMARY KEY (`event_image_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

INSERT IGNORE INTO `event_image` (`event_image_id`, `event_image_path`) VALUES
  (1,  'assets/Uploads/EventCard/event_img_placeholder.png'),
  (2,  'assets/Uploads/EventCard/AI reaserch.jpg'),
  (3,  'assets/Uploads/EventCard/skill develop.jpg'),
  (4,  'assets/Uploads/EventCard/book.jpg'),
  (5,  'assets/Uploads/EventCard/cricket.jpg'),
  (6,  'assets/Uploads/EventCard/ino 1.jpg'),
  (7,  'assets/Uploads/EventCard/robot.jpg'),
  (8,  'assets/Uploads/EventCard/res 1.jpg'),
  (9,  'assets/Uploads/EventCard/Poster-Competition-768x1086.png'),
  (10, 'assets/Uploads/EventCard/reaserch.png');

-- Existing events default to the placeholder image (id 1).
ALTER TABLE `event`
  ADD COLUMN `event_image_id` int NOT NULL DEFAULT 1,
  ADD KEY `fk_event_event_image1_idx` (`event_image_id`),
  ADD CONSTRAINT `fk_event_event_image1` FOREIGN KEY (`event_image_id`) REFERENCES `event_image` (`event_image_id`);

UPDATE `event` SET `event_image_id` = CASE `event_id`
  WHEN 1 THEN 6  WHEN 2 THEN 7  WHEN 3 THEN 2  WHEN 4 THEN 3
  WHEN 5 THEN 5  WHEN 6 THEN 4  WHEN 7 THEN 8  WHEN 8 THEN 9
  WHEN 9 THEN 1  WHEN 10 THEN 1 WHEN 11 THEN 10 WHEN 12 THEN 1
  WHEN 13 THEN 6 WHEN 14 THEN 5 ELSE `event_image_id` END
WHERE `event_id` BETWEEN 1 AND 14;
