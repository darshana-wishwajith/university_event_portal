<?php
    // Mark notifications as read
    include dirname(__DIR__) . '/' . 'database/DBConnection.php';
    include dirname(__DIR__) . '/' . 'include/helpers.php';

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
