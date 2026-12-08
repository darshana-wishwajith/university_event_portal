<?php
    // Download the whole activity log as a CSV file (screen 08.07)
    include dirname(__DIR__) . '/' . 'database/DBConnection.php';
    include dirname(__DIR__) . '/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || $user['role_name'] != 'super admin') {
        http_response_code(403);
        echo "You can't download this list.";
        exit();
    }

    $activity_rs = Database::prepared("SELECT * FROM `activity_log` ORDER BY `created_at` DESC", "", []);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="activity-log.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Date and time', 'Name', 'Email', 'Action', 'Target']);
    while ($activity = $activity_rs->fetch_assoc()) {
        fputcsv($output, [$activity['created_at'], $activity['actor_name'], $activity['actor_email'], $activity['action'], $activity['target']]);
    }
    fclose($output);
?>
