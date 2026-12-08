<?php
    // Sponsor proposals: save a draft, submit, edit or withdraw (screens 06.03, 06.05 and 06.06)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/sponsorships.php';

    $user = currentUser();
    if ($user == null || $user['role_name'] != 'sponsor') {
        echo json_encode(["success" => false, "message" => "Please sign in as a sponsor."]);
        exit();
    }

    $email = $user['email'];
    $action = $_POST['action'] ?? '';
    $sponsorshipId = (int)($_POST['sponsorshipId'] ?? 0);

    // When an id is given, the proposal must belong to this sponsor and still be a draft or pending
    $proposal = null;
    if ($sponsorshipId > 0) {
        $proposal = findProposal($sponsorshipId);
        if ($proposal == null || $proposal['user_email'] != $email) {
            echo json_encode(["success" => false, "message" => "Proposal not found."]);
            exit();
        }
        if (!in_array($proposal['approval_status'], [PROPOSAL_DRAFT, PROPOSAL_PENDING])) {
            echo json_encode(["success" => false, "message" => "This proposal was already decided and can't be changed."]);
            exit();
        }
    }

    // ---------- Withdraw ----------
    if ($action == 'withdraw') {
        if ($proposal == null) {
            echo json_encode(["success" => false, "message" => "Proposal not found."]);
            exit();
        }
        Database::prepared("UPDATE `sponsorship_request` SET `approval_status` = ? WHERE `sponsorship_request_id` = ?", "ii", [PROPOSAL_WITHDRAWN, $proposal['sponsorship_request_id']]);
        echo json_encode(["success" => true, "message" => "Your proposal was withdrawn."]);
        exit();
    }

    // ---------- Save as draft, or submit ----------
    if ($action != 'draft' && $action != 'submit') {
        echo json_encode(["success" => false, "message" => "Unknown action."]);
        exit();
    }

    $eventId = $proposal != null ? $proposal['event_id'] : (int)($_POST['eventId'] ?? 0);
    $amount = (float)($_POST['amount'] ?? 0);
    $type = $_POST['type'] ?? '';
    $offer = trim($_POST['offer'] ?? '');
    $returnRequest = trim($_POST['returnRequest'] ?? '');

    $errors = [];

    // The event must be upcoming and looking for sponsors
    $event = Database::prepared("SELECT * FROM `event` WHERE `event_id` = ? AND `is_published` = 1 AND `event_date` >= CURDATE() AND `budget_goal` IS NOT NULL", "i", [$eventId])->fetch_assoc();
    if ($event == null) {
        $errors['proposalEvent'] = "Choose an upcoming event that is looking for sponsors.";
    } else if ($proposal == null) {
        // One open proposal per event is enough
        $open = Database::prepared("SELECT `sponsorship_id` FROM `sponsorship`
            INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
            WHERE `user_email` = ? AND `event_event_id` = ? AND `approval_status` IN (?, ?, ?)",
            "siiii", [$email, $eventId, PROPOSAL_PENDING, PROPOSAL_APPROVED, PROPOSAL_DRAFT]);
        if ($open->num_rows > 0) {
            $errors['proposalEvent'] = "You already have a proposal for this event. Open it from My proposals.";
        }
    }

    if (!in_array($type, SPONSORSHIP_TYPES)) {
        $type = SPONSORSHIP_TYPES[0];
    }

    // A draft can be half finished, but a submitted proposal needs every field
    if ($action == 'submit' || $amount != 0) {
        if ($amount < 1000 || $amount > 10000000) {
            $errors['amount'] = "Enter an amount between LKR 1,000 and 10,000,000.";
        }
    }
    if ($action == 'submit' && strlen($offer) < 20) {
        $errors['offer'] = "Tell the organisers what you offer (at least 20 characters).";
    }
    if (strlen($offer) > 1000) {
        $errors['offer'] = "Keep this under 1000 characters.";
    }
    if (strlen($returnRequest) > 1000) {
        $errors['returnRequest'] = "Keep this under 1000 characters.";
    }

    // Optional attachment: PDF, JPG or PNG up to 5 MB
    $attachmentPath = $proposal != null ? $proposal['attachment_path'] : null;
    $file = $_FILES['attachment'] ?? null;
    if ($file != null && $file['error'] != UPLOAD_ERR_NO_FILE) {
        $allowed = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] != UPLOAD_ERR_OK) {
            $errors['attachment'] = "The file could not be uploaded.";
        } else if ($file['size'] > 5 * 1024 * 1024) {
            $errors['attachment'] = "The file is bigger than 5 MB.";
        } else if (!isset($allowed[$extension]) || $allowed[$extension] != mime_content_type($file['tmp_name'])) {
            // Look inside the file, so a renamed file can't pretend to be a PDF
            $errors['attachment'] = "Choose a PDF, JPG or PNG file.";
        }
    }

    if (count($errors) > 0) {
        echo json_encode(["success" => false, "errors" => $errors]);
        exit();
    }

    // Save the file with a random name, so two files never get the same name
    if ($file != null && $file['error'] == UPLOAD_ERR_OK) {
        $folder = 'assets/Uploads/Proposals/';
        $fullFolder = $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $folder;
        if (!is_dir($fullFolder)) {
            mkdir($fullFolder, 0777, true);
        }
        $fileName = 'proposal_' . uniqid() . '.' . $extension;
        move_uploaded_file($file['tmp_name'], $fullFolder . $fileName);
        $attachmentPath = $folder . $fileName;
    }

    // Draft or pending. A pending proposal stays pending when it is edited.
    $status = $action == 'draft' ? PROPOSAL_DRAFT : PROPOSAL_PENDING;

    if ($proposal == null) {
        // New proposal: first the details, then the link between the sponsor and the event
        Database::prepared("INSERT INTO `sponsorship_request` (`sponsorship_request_desc`, `sponsorship_request_date_time`, `approval_status`, `amount`, `sponsorship_type`, `return_request`, `attachment_path`)
            VALUES (?, NOW(), ?, ?, ?, ?, ?)", "sidsss", [$offer, $status, $amount, $type, $returnRequest, $attachmentPath]);
        $requestId = Database::$connection->insert_id;

        Database::prepared("INSERT INTO `sponsorship` (`user_email`, `event_event_id`, `sponsorship_request`) VALUES (?, ?, ?)", "sii", [$email, $eventId, $requestId]);
        $sponsorshipId = Database::$connection->insert_id;
    } else {
        // Submitting a draft counts as sending it today
        $dateSql = $proposal['approval_status'] == PROPOSAL_DRAFT && $status == PROPOSAL_PENDING ? ", `sponsorship_request_date_time` = NOW()" : "";
        Database::prepared("UPDATE `sponsorship_request` SET `sponsorship_request_desc` = ?, `approval_status` = ?, `amount` = ?, `sponsorship_type` = ?, `return_request` = ?, `attachment_path` = ?" . $dateSql . "
            WHERE `sponsorship_request_id` = ?", "sidsssi", [$offer, $status, $amount, $type, $returnRequest, $attachmentPath, $proposal['sponsorship_request_id']]);
    }

    echo json_encode([
        "success" => true,
        "message" => $status == PROPOSAL_DRAFT ? "Draft saved." : "Your proposal was sent to the organisers.",
        "redirect" => "sponsorDashboard.php?page=proposal&id=" . $sponsorshipId,
    ]);
?>
