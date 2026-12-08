<?php
    // Admins create, edit and delete events (screens 07.03, 07.04 and 07.08)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $action = $_POST['action'] ?? '';
    $eventId = (int)($_POST['eventId'] ?? 0);

    // Editing or deleting needs an event this admin manages
    if ($eventId > 0 && !canManageEvent($user, $eventId)) {
        echo json_encode(["success" => false, "message" => "Event not found."]);
        exit();
    }

    // ---------- Delete ----------
    if ($action == 'delete') {
        $event = Database::prepared("SELECT `event_name` FROM `event` WHERE `event_id` = ?", "i", [$eventId])->fetch_assoc();
        if ($event == null) {
            echo json_encode(["success" => false, "message" => "Event not found."]);
            exit();
        }

        // Events with people or sponsors linked to them are kept, so no records are lost
        $linked = 0;
        $checks = [
            "SELECT COUNT(*) AS `total` FROM `event_registration` WHERE `event_event_id` = ?",
            "SELECT COUNT(*) AS `total` FROM `sponsorship` WHERE `event_event_id` = ?",
            "SELECT COUNT(*) AS `total` FROM `staff_invitation` WHERE `event_id` = ?",
            "SELECT COUNT(*) AS `total` FROM `event_feedback` WHERE `event` = ?",
            "SELECT COUNT(*) AS `total` FROM `media_gallery` WHERE `event` = ?",
        ];
        foreach ($checks as $check) {
            $linked += Database::prepared($check, "i", [$eventId])->fetch_assoc()['total'];
        }
        if ($linked > 0) {
            echo json_encode(["success" => false, "message" => "This event already has registrations, sponsors, invitations or media, so it can't be deleted. Move it to drafts to hide it instead."]);
            exit();
        }

        Database::prepared("DELETE FROM `event` WHERE `event_id` = ?", "i", [$eventId]);
        logActivity($user, 'Deleted event', $event['event_name'], 'trash');
        echo json_encode(["success" => true, "message" => "The event was deleted.", "redirect" => ($user['role_name'] == 'super admin' ? 'superAdminDashboard.php' : 'adminDashboard.php') . "?page=events"]);
        exit();
    }

    if ($action != 'save') {
        echo json_encode(["success" => false, "message" => "Unknown action."]);
        exit();
    }

    // ---------- Create or edit ----------
    $name = trim($_POST['name'] ?? '');
    $category = (int)($_POST['category'] ?? 0);
    $faculty = (int)($_POST['faculty'] ?? 0);
    $department = (int)($_POST['department'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $date = $_POST['date'] ?? '';
    $startTime = $_POST['startTime'] ?? '';
    $endTime = $_POST['endTime'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    $pricing = ($_POST['pricing'] ?? '1') == '2' ? 2 : 1;
    $ticketPrice = $pricing == 2 ? (float)($_POST['ticketPrice'] ?? 0) : 0;
    $capacity = (int)($_POST['capacity'] ?? 0);
    $deadline = $_POST['deadline'] ?? '';
    $budgetGoal = trim($_POST['budgetGoal'] ?? '');
    $eligibility = ($_POST['openToExternal'] ?? '1') == '1' ? 1 : 2;
    $publish = ($_POST['publish'] ?? '0') == '1' ? 1 : 0;

    $errors = [];
    if (strlen($name) < 3 || strlen($name) > 120) {
        $errors['eventName'] = "Enter a title of 3 to 120 characters.";
    }
    if (Database::prepared("SELECT `category_id` FROM `event_categories` WHERE `category_id` = ?", "i", [$category])->num_rows == 0) {
        $errors['category'] = "Choose a category.";
    }
    if (strlen($description) < 20 || strlen($description) > 2000) {
        $errors['description'] = "Write a description of 20 to 2000 characters.";
    }
    // The department must belong to the chosen faculty
    if ($department > 0) {
        $department_rs = Database::prepared("SELECT `department_id` FROM `department` WHERE `department_id` = ? AND `faculty` = ?", "ii", [$department, $faculty]);
        if ($department_rs->num_rows == 0) {
            $errors['department'] = "Choose a department of the selected faculty.";
        }
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $errors['eventDate'] = "Choose the date.";
    } else if ($eventId == 0 && $date < date('Y-m-d')) {
        $errors['eventDate'] = "A new event can't be in the past.";
    }
    if (!preg_match('/^\d{2}:\d{2}$/', $startTime)) {
        $errors['startTime'] = "Choose the start time.";
    }
    if (!preg_match('/^\d{2}:\d{2}$/', $endTime)) {
        $errors['endTime'] = "Choose the end time.";
    } else if ($endTime <= $startTime) {
        $errors['endTime'] = "The event must end after it starts.";
    }
    if (strlen($venue) < 3) {
        $errors['venue'] = "Enter the venue.";
    }
    if ($pricing == 2 && ($ticketPrice < 50 || $ticketPrice > 100000)) {
        $errors['ticketPrice'] = "Paid tickets cost between LKR 50 and 100,000.";
    }
    if ($capacity < 1 || $capacity > 50000) {
        $errors['capacity'] = "Enter how many seats there are.";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)) {
        $errors['deadline'] = "Choose when registration closes.";
    } else if (isset($errors['eventDate']) == false && $deadline > $date) {
        $errors['deadline'] = "Registration must close on or before the event day.";
    }
    if ($budgetGoal != '' && ((float)$budgetGoal < 1000 || (float)$budgetGoal > 100000000)) {
        $errors['budgetGoal'] = "Enter an amount of at least LKR 1,000, or leave it empty.";
    }

    // Optional poster: JPG or PNG up to 5 MB
    $file = $_FILES['poster'] ?? null;
    if ($file != null && $file['error'] != UPLOAD_ERR_NO_FILE) {
        $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($file['error'] != UPLOAD_ERR_OK) {
            $errors['poster'] = "The image could not be uploaded.";
        } else if ($file['size'] > 5 * 1024 * 1024) {
            $errors['poster'] = "The image is bigger than 5 MB.";
        } else if (!isset($allowed[$extension]) || $allowed[$extension] != mime_content_type($file['tmp_name'])) {
            $errors['poster'] = "Choose a JPG or PNG image.";
        }
    }

    if (count($errors) > 0) {
        echo json_encode(["success" => false, "errors" => $errors]);
        exit();
    }

    // Save the poster in the event_image table and remember its id
    $imageId = null;
    if ($file != null && $file['error'] == UPLOAD_ERR_OK) {
        $folder = 'assets/Uploads/EventCard/';
        $fileName = 'poster_' . uniqid() . '.' . $extension;
        move_uploaded_file($file['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $folder . $fileName);
        Database::prepared("INSERT INTO `event_image` (`event_image_path`) VALUES (?)", "s", [$folder . $fileName]);
        $imageId = Database::$connection->insert_id;
    }

    // Empty choices are saved as NULL
    $facultyValue = $faculty > 0 ? $faculty : null;
    $departmentValue = ($faculty > 0 && $department > 0) ? $department : null;
    $budgetValue = $budgetGoal != '' ? (float)$budgetGoal : null;

    // 1 = upcoming, 3 = past (ongoing is not used when saving)
    $happening = $date < date('Y-m-d') ? 3 : 1;

    if ($eventId == 0) {
        Database::prepared("INSERT INTO `event` (`event_name`, `event_description`, `event_time`, `end_time`, `event_venue`, `event_payment_status`, `event_participation_eligibilty`,
                `event_happening_status`, `category_id`, `event_date`, `event_image_id`, `faculty_id`, `department_id`, `capacity`, `registration_deadline`, `ticket_price`, `budget_goal`, `is_published`, `created_by`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            "sssssiiiisiiiisddis",
            [$name, $description, $startTime, $endTime, $venue, $pricing, $eligibility, $happening, $category, $date, $imageId ?? 1, $facultyValue, $departmentValue, $capacity, $deadline, $ticketPrice, $budgetValue, $publish, $user['email']]);
        $eventId = Database::$connection->insert_id;
        logActivity($user, $publish ? 'Created event' : 'Saved draft event', $name, 'calendar');
    } else {
        Database::prepared("UPDATE `event` SET `event_name` = ?, `event_description` = ?, `event_time` = ?, `end_time` = ?, `event_venue` = ?, `event_payment_status` = ?,
                `event_participation_eligibilty` = ?, `event_happening_status` = ?, `category_id` = ?, `event_date` = ?, `faculty_id` = ?, `department_id` = ?, `capacity` = ?,
                `registration_deadline` = ?, `ticket_price` = ?, `budget_goal` = ?, `is_published` = ?
            WHERE `event_id` = ?",
            "sssssiiiisiiisddii",
            [$name, $description, $startTime, $endTime, $venue, $pricing, $eligibility, $happening, $category, $date, $facultyValue, $departmentValue, $capacity, $deadline, $ticketPrice, $budgetValue, $publish, $eventId]);
        if ($imageId != null) {
            Database::prepared("UPDATE `event` SET `event_image_id` = ? WHERE `event_id` = ?", "ii", [$imageId, $eventId]);
        }
        logActivity($user, 'Edited event', $name, 'edit');
    }

    $dashboard = $user['role_name'] == 'super admin' ? 'superAdminDashboard.php' : 'adminDashboard.php';
    echo json_encode([
        "success" => true,
        "message" => $publish ? "The event is published." : "The event was saved as a draft.",
        "redirect" => $dashboard . "?page=event&id=" . $eventId,
    ]);
?>
