<?php
    // Upload photos or videos from an event the user attended (screen 04.07)
    // Uploads wait for an admin to approve them before they show in the gallery.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    $user = currentUser();
    $eventId = (int)($_POST['eventId'] ?? 0);

    if ($user == null) {
        echo json_encode(["success" => false, "message" => "Please sign in first."]);
        exit();
    }

    // Only people who registered can share photos, and only after the event
    $check = Database::prepared("SELECT * FROM `event_registration` INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id`
        WHERE `user_email` = ? AND `event_event_id` = ? AND `status` = 'registered' AND `event_date` <= CURDATE()", "si", [$user['email'], $eventId]);
    if ($check->num_rows == 0) {
        echo json_encode(["success" => false, "message" => "You can share photos only from events you attended."]);
        exit();
    }

    $files = $_FILES['media'] ?? null;
    if ($files == null || count($files['name']) == 0) {
        echo json_encode(["success" => false, "message" => "Choose at least one file."]);
        exit();
    }
    if (count($files['name']) > 5) {
        echo json_encode(["success" => false, "message" => "You can upload up to 5 files at a time."]);
        exit();
    }

    // Allowed file types: extension => real file type
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'mp4' => 'video/mp4'];

    // Check every file before saving any of them
    for ($i = 0; $i < count($files['name']); $i++) {
        $extension = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));

        if ($files['error'][$i] != UPLOAD_ERR_OK) {
            echo json_encode(["success" => false, "message" => $files['name'][$i] . " could not be uploaded."]);
            exit();
        }
        if ($files['size'][$i] > 10 * 1024 * 1024) {
            echo json_encode(["success" => false, "message" => $files['name'][$i] . " is bigger than 10 MB."]);
            exit();
        }
        // Look inside the file, so a renamed file can't pretend to be a photo
        $realType = mime_content_type($files['tmp_name'][$i]);
        if (!isset($allowed[$extension]) || $allowed[$extension] != $realType) {
            echo json_encode(["success" => false, "message" => $files['name'][$i] . " is not a JPG, PNG or MP4 file."]);
            exit();
        }
    }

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
            "INSERT INTO `media_album` (`media_gallery`, `image_path`, `video_path`, `uploaded_by`, `approval_status`) VALUES (?, ?, ?, ?, 1)",
            "isss", [$galleryId, $imagePath, $videoPath, $user['email']]
        );
    }

    echo json_encode(["success" => true, "message" => count($files['name']) . " file(s) sent. An admin will review them soon."]);
?>
