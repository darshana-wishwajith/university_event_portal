<?php
    // Mark notifications as read
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    $user = currentUser();
    if ($user == null) {
        echo json_encode(["success" => false, "message" => "Please sign in first."]);
        exit();
    }

    if (($_POST['action'] ?? '') == 'readAll') {
        Database::prepared("UPDATE `notification` SET `is_read` = 1 WHERE `user_email` = ?", "s", [$user['email']]);
    }

    echo json_encode(["success" => true]);
?>
