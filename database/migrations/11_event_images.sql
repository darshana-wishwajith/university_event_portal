-- New cover images for the sample events.
-- The old photos were removed, so every event now gets its own new cover.

-- Image 1 is the default picture for events with no cover
UPDATE `event_image` SET `event_image_path` = 'assets/Event_Images/event_img_placeholder.jpg' WHERE `event_image_id` = 1;

-- Change the old rows to the new files
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/ai-research-symposium.jpg' WHERE `event_image_id` = 2;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/career-skills-workshop.jpg' WHERE `event_image_id` = 3;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/library-book-fair.jpg' WHERE `event_image_id` = 4;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/cricket-encounter.jpg' WHERE `event_image_id` = 5;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/technova-expo.jpg' WHERE `event_image_id` = 6;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/robotics-challenge.jpg' WHERE `event_image_id` = 7;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/research-week.jpg' WHERE `event_image_id` = 8;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/poster-design.jpg' WHERE `event_image_id` = 9;
UPDATE `event_image` SET `event_image_path` = 'assets/Uploads/EventCard/data-science-bootcamp.jpg' WHERE `event_image_id` = 10;

-- Add rows for the events that used a shared picture or the placeholder
INSERT INTO `event_image` (`event_image_id`, `event_image_path`) VALUES
    (11, 'assets/Uploads/EventCard/food-technology-expo.jpg'),
    (12, 'assets/Uploads/EventCard/startup-pitch-night.jpg'),
    (13, 'assets/Uploads/EventCard/film-night.jpg'),
    (14, 'assets/Uploads/EventCard/esports-cup.jpg'),
    (15, 'assets/Uploads/EventCard/vesak-lanterns.jpg'),
    (16, 'assets/Uploads/EventCard/sports-meet.jpg');

UPDATE `event` SET `event_image_id` = 11 WHERE `event_id` = 13;
UPDATE `event` SET `event_image_id` = 12 WHERE `event_id` = 15;
UPDATE `event` SET `event_image_id` = 13 WHERE `event_id` = 10;
UPDATE `event` SET `event_image_id` = 14 WHERE `event_id` = 9;
UPDATE `event` SET `event_image_id` = 15 WHERE `event_id` = 12;
UPDATE `event` SET `event_image_id` = 16 WHERE `event_id` = 14;

-- Gallery photos that pointed to the old pictures
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/library-book-fair.jpg' WHERE `media_album_id` = 1;
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/research-week.jpg' WHERE `media_album_id` = 2;
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/ai-research-symposium.jpg' WHERE `media_album_id` = 3;
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/poster-design.jpg' WHERE `media_album_id` = 4;
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/data-science-bootcamp.jpg' WHERE `media_album_id` = 5;
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/vesak-lanterns.jpg' WHERE `media_album_id` = 6;
UPDATE `media_album` SET `image_path` = 'assets/Uploads/EventCard/sports-meet.jpg' WHERE `media_album_id` = 7;
