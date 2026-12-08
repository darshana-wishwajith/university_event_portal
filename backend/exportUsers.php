<?php
    // Download the user list as a CSV file that opens in Excel (screen 08.02)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || $user['role_name'] != 'super admin') {
        http_response_code(403);
        echo "You can't download this list.";
        exit();
    }

    // Same tabs as the Users page
    $tabs = [
        'all' => "1 = 1",
        'students' => "`user_role`.`role_name` = 'internal student'",
        'external' => "`user_role`.`role_name` = 'external user'",
        'staff' => "`user_role`.`role_name` = 'staff member'",
        'sponsors' => "`user_role`.`role_name` = 'sponsor'",
        'pending' => "`user`.`status_id` = 3",
    ];
    $tab = $_GET['tab'] ?? 'all';
    if (!isset($tabs[$tab])) {
        $tab = 'all';
    }

    $user_rs = Database::prepared("SELECT `user`.`f_name`, `user`.`l_name`, `user`.`email`, `user`.`whatsapp_number`, `user`.`registration_number`,
            `user`.`organisation`, `user`.`status_id`, `user`.`created_at`, `user_role`.`role_name`, `faculty`.`faculty_name`
        FROM `user`
        INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
        LEFT JOIN `faculty` ON `user`.`faculty_id` = `faculty`.`faculty_id`
        WHERE " . $tabs[$tab] . " ORDER BY `user`.`created_at` DESC", "", []);

    $statusNames = [1 => 'Active', 2 => 'Inactive', 3 => 'Pending'];

    // Tell the browser to download a file instead of showing it
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="users-' . $tab . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['First name', 'Last name', 'Email', 'Phone', 'Role', 'Registration no.', 'Faculty or organisation', 'Status', 'Joined']);
    while ($person = $user_rs->fetch_assoc()) {
        fputcsv($output, [
            $person['f_name'], $person['l_name'], $person['email'], $person['whatsapp_number'],
            roleLabel($person['role_name']), $person['registration_number'],
            $person['faculty_name'] ? ucwords($person['faculty_name']) : $person['organisation'],
            $statusNames[$person['status_id']], $person['created_at'],
        ]);
    }
    fclose($output);
?>
