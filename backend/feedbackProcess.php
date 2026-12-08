<?php
    // Save feedback for an event the user attended (screen 04.05)
    // New feedback waits for an admin to approve it (approval_status 1 = pending).
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php';

    $user = currentUser();
    $eventId = (int)($_POST['eventId'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $text = trim($_POST['text'] ?? '');
    $visibility = $_POST['visibility'] ?? 'public';

    if ($user == null) {
        echo json_encode(["success" => false, "message" => "Please sign in first."]);
        exit();
    }

    // Check the form
    $errors = [];
    if ($rating < 1 || $rating > 5) {
        $errors['rating'] = "Choose 1 to 5 stars.";
    }
    if (strlen($text) < 10) {
        $errors['feedbackText'] = "Write at least 10 characters.";
    } else if (strlen($text) > 1000) {
        $errors['feedbackText'] = "Keep it under 1000 characters.";
    }
    if (count($errors) > 0) {
        echo json_encode(["success" => false, "errors" => $errors]);
        exit();
    }
    if ($visibility != 'private') {
        $visibility = 'public';
    }

    // Only people who registered can give feedback, and only after the event
    $check = Database::prepared("SELECT * FROM `event_registration` INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id`
        WHERE `user_email` = ? AND `event_event_id` = ? AND `status` = 'registered' AND `event_date` <= CURDATE()", "si", [$user['email'], $eventId]);
    if ($check->num_rows == 0) {
        echo json_encode(["success" => false, "message" => "You can give feedback only for events you attended."]);
        exit();
    }

    // One feedback for each event
    $old = Database::prepared("SELECT * FROM `event_feedback` WHERE `user` = ? AND `event` = ?", "si", [$user['email'], $eventId]);
    if ($old->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "You already gave feedback for this event."]);
        exit();
    }

    Database::prepared(
        "INSERT INTO `event_feedback` (`Added_datetime`, `feedback_content`, `rating`, `visibility`, `Likes`, `Dislikes`, `approval_status`, `event`, `user`) VALUES (NOW(), ?, ?, ?, 0, 0, 1, ?, ?)",
        "sisis", [$text, $rating, $visibility, $eventId, $user['email']]
    );

    echo json_encode(["success" => true, "message" => "Thanks! An admin will review your feedback shortly."]);
?>
