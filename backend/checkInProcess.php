<?php
    // Mark a participant as present at the entrance, or undo it (screen 07.06)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $eventId = (int)($_POST['eventId'] ?? 0);
    $email = $_POST['email'] ?? '';

    if (!canManageEvent($user, $eventId)) {
        echo json_encode(["success" => false, "message" => "Event not found."]);
        exit();
    }

    $registration = Database::prepared("SELECT `checked_in` FROM `event_registration` WHERE `event_event_id` = ? AND `user_email` = ? AND `status` = 'registered'", "is", [$eventId, $email])->fetch_assoc();
    if ($registration == null) {
        echo json_encode(["success" => false, "message" => "This person is not registered for the event."]);
        exit();
    }

    // Switch between 0 and 1
    $newValue = $registration['checked_in'] == 1 ? 0 : 1;
    Database::prepared("UPDATE `event_registration` SET `checked_in` = ? WHERE `event_event_id` = ? AND `user_email` = ?", "iis", [$newValue, $eventId, $email]);

    echo json_encode(["success" => true, "checkedIn" => $newValue]);
?>
