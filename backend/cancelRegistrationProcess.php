<?php
    // Cancel the signed in user's registration for an event (screen 03.08)
    // The seat is freed, the ticket stops working and a paid ticket is refunded (simulated).
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $user = currentUser();
    $eventId = (int)($_POST['eventId'] ?? 0);

    if ($user == null) {
        echo json_encode(["success" => false, "message" => "Please sign in first."]);
        exit();
    }

    $event = findEvent($eventId);
    if ($event == null || registrationState($event) == 'past') {
        echo json_encode(["success" => false, "message" => "You can't cancel an event that has ended."]);
        exit();
    }

    $changed = Database::prepared("UPDATE `event_registration` SET `status` = 'cancelled' WHERE `user_email` = ? AND `event_event_id` = ? AND `status` = 'registered'", "si", [$user['email'], $eventId]);
    if ($changed == 0) {
        echo json_encode(["success" => false, "message" => "You are not registered for this event."]);
        exit();
    }

    // The old ticket can't be used any more
    Database::prepared("UPDATE `event_ticket` SET `ticket_validity` = 0 WHERE `ticket_user_id` = ? AND `ticket_event_id` = ?", "si", [$user['email'], $eventId]);

    // Paid tickets are refunded
    Database::prepared("UPDATE `payment` SET `status` = 'refunded' WHERE `user_email` = ? AND `event_id` = ? AND `status` = 'paid'", "si", [$user['email'], $eventId]);

    echo json_encode(["success" => true, "message" => "Your registration was cancelled."]);
?>
