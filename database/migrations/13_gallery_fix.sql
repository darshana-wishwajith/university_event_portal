-- The sample gallery video file was never added to the project, so the page showed a broken video.
-- Show a photo for that sample item instead.
UPDATE `media_album` SET `media_albumcol` = '100m final', `image_path` = 'assets/Uploads/EventCard/sports-meet.jpg', `video_path` = NULL
WHERE `media_album_id` = 8 AND `video_path` = 'assets/Uploads/Videos/100m_final.mp4';
