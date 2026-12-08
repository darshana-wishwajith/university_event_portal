<?php
    // An admin invites one or more staff members to an event (screen 07.07)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/invitations.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $eventId = (int)($_POST['eventId'] ?? 0);
    $role = trim($_POST['role'] ?? '');
    $message = trim($_POST['message'] ?? '');
    // The emails come as one text separated by commas
    $emails = array_filter(explode(',', $_POST['emails'] ?? ''));

    if (!canManageEvent($user, $eventId)) {
        echo json_encode(["success" => false, "message" => "Event not found."]);
        exit();
    }
    if (count($emails) == 0) {
        echo json_encode(["success" => false, "errors" => ["inviteStaff" => "Choose at least one staff member."]]);
        exit();
    }
    if (strlen($role) < 3 || strlen($role) > 40) {
        $role = 'Guest';
    }
    if (strlen($message) > 500) {
        $message = substr($message, 0, 500);
    }

    $event = Database::prepared("SELECT `event_name` FROM `event` WHERE `event_id` = ?", "i", [$eventId])->fetch_assoc();
    $sent = 0;

    foreach ($emails as $email) {
        // Only active staff accounts, and only people who were not invited to this event before
        $staff = Database::prepared("SELECT `user`.`email` FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
            WHERE `user`.`email` = ? AND `user_role`.`role_name` = 'staff member' AND `user`.`status_id` = 1", "s", [$email])->fetch_assoc();
        $already = Database::prepared("SELECT `invitation_id` FROM `staff_invitation` WHERE `event_id` = ? AND `staff_email` = ?", "is", [$eventId, $email])->num_rows;
        if ($staff == null || $already > 0) {
            continue;
        }

        Database::prepared("INSERT INTO `staff_invitation` (`event_id`, `staff_email`, `invited_by`, `role`, `message`) VALUES (?, ?, ?, ?, ?)",
            "issss", [$eventId, $email, $user['email'], $role, $message]);
        $invitationId = Database::$connection->insert_id;

        addNotification($email, 'New invitation', 'You are invited as ' . $role . ' at ' . $event['event_name'] . '.', 'mail-open', 'staffDashboard.php?page=invitations');
        sendInvitationEmail($invitationId);
        $sent++;
    }

    if ($sent == 0) {
        echo json_encode(["success" => false, "errors" => ["inviteStaff" => "These staff members were already invited."]]);
        exit();
    }

    logActivity($user, 'Invited ' . $sent . ' staff', $event['event_name'], 'mail');
    echo json_encode(["success" => true, "message" => $sent . " invitation" . ($sent == 1 ? " was" : "s were") . " sent."]);
?>
