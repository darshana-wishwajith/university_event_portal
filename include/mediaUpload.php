<?php
    // Checking and saving gallery photos and videos.
    // Used by attendees (backend/uploadMediaProcess.php) and by admins (backend/galleryProcess.php).

    // Check every file before saving any of them.
    // Returns an error message, or "" when all files are fine.
    function checkMediaFiles($files, $maxFiles) {
        if ($files == null || count($files['name']) == 0 || $files['error'][0] == UPLOAD_ERR_NO_FILE) {
            return "Choose at least one file.";
        }
        if (count($files['name']) > $maxFiles) {
            return "You can upload up to " . $maxFiles . " files at a time.";
        }

        // Allowed file types: extension => real file type
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'mp4' => 'video/mp4'];

        for ($i = 0; $i < count($files['name']); $i++) {
            $extension = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));

            if ($files['error'][$i] != UPLOAD_ERR_OK) {
                return $files['name'][$i] . " could not be uploaded.";
            }
            if ($files['size'][$i] > 10 * 1024 * 1024) {
                return $files['name'][$i] . " is bigger than 10 MB.";
            }
            // Look inside the file, so a renamed file can't pretend to be a photo
            $realType = mime_content_type($files['tmp_name'][$i]);
            if (!isset($allowed[$extension]) || $allowed[$extension] != $realType) {
                return $files['name'][$i] . " is not a JPG, PNG or MP4 file.";
            }
        }
        return "";
    }

    // Save the files into the event's gallery. $status: 1 = waiting for approval, 2 = published
    function saveMediaFiles($files, $eventId, $uploadedBy, $status) {
        // Every event has one gallery. Make it if this is the first upload for the event.
        $gallery = Database::prepared("SELECT `media_gallery_id` FROM `media_gallery` WHERE `event` = ?", "i", [$eventId])->fetch_assoc();
        if ($gallery) {
            $galleryId = $gallery['media_gallery_id'];
        } else {
            Database::prepared("INSERT INTO `media_gallery` (`event`) VALUES (?)", "i", [$eventId]);
            $galleryId = Database::$connection->insert_id;
        }

        $folder = 'assets/Uploads/Gallery/';
        if (!is_dir($_SERVER['DOCUMENT_ROOT'] . BASE_URL . $folder)) {
            mkdir($_SERVER['DOCUMENT_ROOT'] . BASE_URL . $folder, 0777, true);
        }

        for ($i = 0; $i < count($files['name']); $i++) {
            $extension = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));

            // A new random name, so two files with the same name don't overwrite each other
            $path = $folder . 'event' . $eventId . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
            move_uploaded_file($files['tmp_name'][$i], $_SERVER['DOCUMENT_ROOT'] . BASE_URL . $path);

            $imagePath = $extension == 'mp4' ? null : $path;
            $videoPath = $extension == 'mp4' ? $path : null;
            Database::prepared(
                "INSERT INTO `media_album` (`media_gallery`, `image_path`, `video_path`, `uploaded_by`, `approval_status`) VALUES (?, ?, ?, ?, ?)",
                "isssi", [$galleryId, $imagePath, $videoPath, $uploadedBy, $status]
            );
        }
        return count($files['name']);
    }
?>
