<?php
    // Send a message about a sponsorship proposal. Used by sponsors and by admins.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/sponsorships.php';

    $user = currentUser();
    if ($user == null) {
        echo json_encode(["success" => false, "message" => "Please sign in first."]);
        exit();
    }

    $sponsorshipId = (int)($_POST['sponsorshipId'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($message == '') {
        echo json_encode(["success" => false, "errors" => ["chatMessage" => "Write a message first."]]);
        exit();
    }
    if (strlen($message) > 1000) {
        echo json_encode(["success" => false, "errors" => ["chatMessage" => "Keep the message under 1000 characters."]]);
        exit();
    }

    $isAdmin = in_array($user['role_name'], ['admin', 'super admin']);
    $proposal = findProposal($sponsorshipId, $isAdmin ? 'admin' : 'sponsor');

    // Sponsors can only write about their own proposals. Drafts are not sent yet.
    if ($proposal == null || $proposal['approval_status'] == PROPOSAL_DRAFT || (!$isAdmin && $proposal['user_email'] != $user['email'])) {
        echo json_encode(["success" => false, "message" => "Conversation not found."]);
        exit();
    }

    if ($isAdmin) {
        $adminEmail = $user['email'];
        $sender = 'admin';
        $receiver = 'sponsor';
    } else {
        // The sponsor writes to the admin who created the event (or the first admin if that is unknown)
        $admin = Database::prepared("SELECT `email` FROM `admin` WHERE `email` = ?", "s", [$proposal['created_by'] ?? ''])->fetch_assoc();
        if ($admin == null) {
            $admin = Database::prepared("SELECT `email` FROM `admin` LIMIT 1", "", [])->fetch_assoc();
        }
        $adminEmail = $admin['email'];
        $sender = 'sponsor';
        $receiver = 'admin';
    }

    Database::prepared("INSERT INTO `chat_with_admin` (`user_email`, `admin_admin_email`, `sponsorship_id`, `sender`, `reciver`, `message`, `datetime`) VALUES (?, ?, ?, ?, ?, ?, NOW())",
        "ssisss", [$proposal['user_email'], $adminEmail, $sponsorshipId, $sender, $receiver, $message]);

    echo json_encode(["success" => true, "message" => "Message sent."]);
?>
