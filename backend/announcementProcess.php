<?php
    // Admins write, edit and delete announcements (screens 07.16 and 07.17)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $action = $_POST['action'] ?? '';
    $announcementId = (int)($_POST['announcementId'] ?? 0);

    $announcement = null;
    if ($announcementId > 0) {
        $announcement = Database::prepared("SELECT * FROM `announcement` WHERE `announcement_id` = ?", "i", [$announcementId])->fetch_assoc();
        if ($announcement == null) {
            echo json_encode(["success" => false, "message" => "Announcement not found."]);
            exit();
        }
    }

    // ---------- Delete ----------
    if ($action == 'delete') {
        if ($announcement == null) {
            echo json_encode(["success" => false, "message" => "Announcement not found."]);
            exit();
        }
        Database::prepared("DELETE FROM `announcement` WHERE `announcement_id` = ?", "i", [$announcementId]);
        logActivity($user, 'Deleted announcement', $announcement['title'], 'megaphone');
        echo json_encode(["success" => true, "message" => "The announcement was deleted."]);
        exit();
    }

    if ($action != 'save') {
        echo json_encode(["success" => false, "message" => "Unknown action."]);
        exit();
    }

    // ---------- Create or edit ----------
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $category = $_POST['category'] ?? 'General';
    $audience = $_POST['audience'] ?? 'everyone';
    $date = $_POST['date'] ?? '';
    $isDraft = ($_POST['draft'] ?? '0') == '1' ? 1 : 0;

    $errors = [];
    if (strlen($title) < 5 || strlen($title) > 150) {
        $errors['announcementTitle'] = "Enter a title of 5 to 150 characters.";
    }
    if (strlen($body) < 10 || strlen($body) > 3000) {
        $errors['announcementBody'] = "Write a message of 10 to 3000 characters.";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $errors['announcementDate'] = "Choose the publish date.";
    }
    if (count($errors) > 0) {
        echo json_encode(["success" => false, "errors" => $errors]);
        exit();
    }

    // Only allow the values the form offers
    if (!in_array($category, ['General', 'Academic', 'Administrative', 'Events', 'Sports'])) {
        $category = 'General';
    }
    if (!in_array($audience, ['everyone', 'students', 'staff'])) {
        $audience = 'everyone';
    }

    // Today (or a past day) publishes now. A future day is scheduled for 8 AM that day.
    if ($date <= date('Y-m-d')) {
        $publishAt = date('Y-m-d H:i:s');
        // Keep the old time when the date of a published announcement did not change
        if ($announcement != null && date('Y-m-d', strtotime($announcement['published_at'])) == $date) {
            $publishAt = $announcement['published_at'];
        }
    } else {
        $publishAt = $date . ' 08:00:00';
    }

    if ($announcement == null) {
        Database::prepared("INSERT INTO `announcement` (`title`, `body`, `category`, `audience`, `is_draft`, `created_by`, `published_at`) VALUES (?, ?, ?, ?, ?, ?, ?)",
            "ssssiss", [$title, $body, $category, $audience, $isDraft, $user['email'], $publishAt]);
        logActivity($user, $isDraft ? 'Saved draft announcement' : 'Published announcement', $title, 'megaphone');
    } else {
        Database::prepared("UPDATE `announcement` SET `title` = ?, `body` = ?, `category` = ?, `audience` = ?, `is_draft` = ?, `published_at` = ? WHERE `announcement_id` = ?",
            "ssssisi", [$title, $body, $category, $audience, $isDraft, $publishAt, $announcementId]);
        logActivity($user, 'Edited announcement', $title, 'megaphone');
    }

    if ($isDraft) {
        $message = "Saved as a draft.";
    } else if ($publishAt > date('Y-m-d H:i:s')) {
        $message = "Scheduled for " . date('j M Y', strtotime($publishAt)) . ".";
    } else {
        $message = "The announcement is live.";
    }
    echo json_encode(["success" => true, "message" => $message]);
?>
