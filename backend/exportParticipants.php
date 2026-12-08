<?php
    // Download the participants of an event as a CSV file that opens in Excel (screen 07.06)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    $eventId = (int)($_GET['event'] ?? 0);
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin']) || !canManageEvent($user, $eventId)) {
        http_response_code(403);
        echo "You can't download this list.";
        exit();
    }

    $event = Database::prepared("SELECT `event_name` FROM `event` WHERE `event_id` = ?", "i", [$eventId])->fetch_assoc();
    $participant_rs = Database::prepared("SELECT `user`.`f_name`, `user`.`l_name`, `user`.`email`, `user`.`whatsapp_number`, `user`.`registration_number`,
            `user_role`.`role_name`, `event_registration`.`registered_date`, `event_registration`.`checked_in`, `event_ticket`.`ticket_code`
        FROM `event_registration`
        INNER JOIN `user` ON `event_registration`.`user_email` = `user`.`email`
        INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
        LEFT JOIN `event_ticket` ON `event_ticket`.`ticket_user_id` = `user`.`email` AND `event_ticket`.`ticket_event_id` = `event_registration`.`event_event_id` AND `event_ticket`.`ticket_validity` = 1
        WHERE `event_registration`.`event_event_id` = ? AND `event_registration`.`status` = 'registered'
        ORDER BY `user`.`f_name`", "i", [$eventId]);

    // Tell the browser to download a file instead of showing it
    $fileName = preg_replace('/[^A-Za-z0-9]+/', '-', $event['event_name']) . '-participants.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $fileName . '"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['First name', 'Last name', 'Email', 'Phone', 'Type', 'Registration no.', 'Ticket', 'Registered on', 'Checked in']);
    while ($person = $participant_rs->fetch_assoc()) {
        fputcsv($output, [
            $person['f_name'], $person['l_name'], $person['email'], $person['whatsapp_number'],
            $person['role_name'] == 'internal student' ? 'Student' : 'External',
            $person['registration_number'], $person['ticket_code'], $person['registered_date'],
            $person['checked_in'] ? 'Yes' : 'No',
        ]);
    }
    fclose($output);
?>
