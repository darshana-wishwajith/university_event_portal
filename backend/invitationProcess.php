<?php
    // A staff member accepts or declines an invitation (screen 05.03)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/invitations.php';

    $user = currentUser();
    if ($user == null || $user['role_name'] != 'staff member') {
        echo json_encode(["success" => false, "message" => "Please sign in as a staff member."]);
        exit();
    }

    $invitationId = (int)($_POST['invitationId'] ?? 0);
    $answer = $_POST['answer'] ?? '';
    $note = trim($_POST['note'] ?? '');

    if (!in_array($answer, ['accepted', 'declined'])) {
        echo json_encode(["success" => false, "message" => "Please choose accept or decline."]);
        exit();
    }
    if (strlen($note) > 500) {
        echo json_encode(["success" => false, "errors" => ["invitationNote" => "Keep the note under 500 characters."]]);
        exit();
    }

    // The invitation must belong to this staff member and still be waiting
    $invitation = findInvitation($invitationId);
    if ($invitation == null || $invitation['staff_email'] != $user['email']) {
        echo json_encode(["success" => false, "message" => "Invitation not found."]);
        exit();
    }
    if ($invitation['status'] != 'invited') {
        echo json_encode(["success" => false, "message" => "You already answered this invitation."]);
        exit();
    }
    if (strtotime($invitation['event_date']) < strtotime(date('Y-m-d'))) {
        echo json_encode(["success" => false, "message" => "This event has already happened."]);
        exit();
    }

    Database::prepared("UPDATE `staff_invitation` SET `status` = ?, `staff_note` = ?, `responded_at` = NOW() WHERE `invitation_id` = ?",
        "ssi", [$answer, $note == '' ? null : $note, $invitationId]);

    if ($answer == 'accepted') {
        addNotification($user['email'], 'Added to your schedule', 'You will be the ' . strtolower($invitation['role']) . ' at ' . $invitation['event_name'] . '.', 'calendar', 'staffDashboard.php?page=schedule');
        $message = "Thanks! " . $invitation['event_name'] . " was added to your schedule.";
    } else {
        $message = "You declined the invitation. The organiser will be told.";
    }

    echo json_encode(["success" => true, "message" => $message]);
?>
