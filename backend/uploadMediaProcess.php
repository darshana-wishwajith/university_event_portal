<?php
    // Upload photos or videos from an event the user attended (screen 04.07)
    // Uploads wait for an admin to approve them before they show in the gallery.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/mediaUpload.php';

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
    $error = checkMediaFiles($files, 5);
    if ($error != "") {
        echo json_encode(["success" => false, "message" => $error]);
        exit();
    }

    // Attendee uploads wait for an admin (status 1)
    saveMediaFiles($files, $eventId, $user['email'], 1);

    echo json_encode(["success" => true, "message" => count($files['name']) . " file(s) sent. An admin will review them soon."]);
?>
