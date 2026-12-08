<?php
    // An admin approves or rejects a feedback (screen 07.10)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $feedbackId = (int)($_POST['feedbackId'] ?? 0);
    $decision = $_POST['decision'] ?? '';
    if ($decision != 'approve' && $decision != 'reject') {
        echo json_encode(["success" => false, "message" => "Choose approve or reject."]);
        exit();
    }

    $feedback = Database::prepared("SELECT `event_feedback`.*, `event`.`event_name` FROM `event_feedback`
        INNER JOIN `event` ON `event_feedback`.`event` = `event`.`event_id` WHERE `event_feedback_id` = ?", "i", [$feedbackId])->fetch_assoc();
    if ($feedback == null || !canManageEvent($user, $feedback['event'])) {
        echo json_encode(["success" => false, "message" => "Feedback not found."]);
        exit();
    }

    // 2 = approved, 3 = rejected
    $status = $decision == 'approve' ? 2 : 3;
    Database::prepared("UPDATE `event_feedback` SET `approval_status` = ? WHERE `event_feedback_id` = ?", "ii", [$status, $feedbackId]);

    // Tell the writer what happened
    if ($status == 2) {
        addNotification($feedback['user'], 'Feedback published', 'Your feedback for ' . $feedback['event_name'] . ' was approved.', 'check-circle', 'studentDashboard.php?page=feedback');
    } else {
        addNotification($feedback['user'], 'Feedback not published', 'Your feedback for ' . $feedback['event_name'] . ' did not follow the community rules.', 'info', 'studentDashboard.php?page=feedback');
    }
    logActivity($user, $status == 2 ? 'Approved feedback' : 'Rejected feedback', $feedback['event_name'], 'message');

    echo json_encode(["success" => true, "message" => $status == 2 ? "The feedback is now public." : "The feedback was rejected."]);
?>
