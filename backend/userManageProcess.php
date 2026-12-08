<?php
    // The super admin manages user accounts (screens 08.02 to 08.04)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || $user['role_name'] != 'super admin') {
        echo json_encode(["success" => false, "message" => "Only the super admin can manage users."]);
        exit();
    }

    $action = $_POST['action'] ?? '';

    // ---------- Add a staff member ----------
    if ($action == 'addStaff') {
        $fname = trim($_POST['fname'] ?? '');
        $lname = trim($_POST['lname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dob = $_POST['dob'] ?? '';
        $gender = ($_POST['gender'] ?? '1') == '2' ? 2 : 1;
        $faculty = (int)($_POST['faculty'] ?? 0);

        $errors = [];
        if (strlen($fname) < 2 || strlen($fname) > 45) {
            $errors['newFname'] = "Enter the first name.";
        }
        if (strlen($lname) < 2 || strlen($lname) > 45) {
            $errors['newLname'] = "Enter the last name.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['newEmail'] = "Enter a valid email address.";
        } else if (Database::prepared("SELECT `email` FROM `user` WHERE `email` = ? UNION SELECT `email` FROM `admin` WHERE `email` = ?", "ss", [$email, $email])->num_rows > 0) {
            $errors['newEmail'] = "An account with this email already exists.";
        }
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            $errors['newPhone'] = "Enter a 10 digit number like 0712345678.";
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) || $dob > date('Y-m-d', strtotime('-18 years'))) {
            $errors['newDob'] = "Enter a date of birth (18 years or older).";
        }
        if (count($errors) > 0) {
            echo json_encode(["success" => false, "errors" => $errors]);
            exit();
        }

        $password = makeTemporaryPassword();
        $role = Database::prepared("SELECT `role_id` FROM `user_role` WHERE `role_name` = 'staff member'", "", [])->fetch_assoc()['role_id'];
        Database::prepared("INSERT INTO `user` (`email`, `f_name`, `l_name`, `dob`, `whatsapp_number`, `password`, `gender_id`, `user_role_id`, `faculty_id`, `status_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)",
            "ssssssiii", [$email, $fname, $lname, $dob, $phone, password_hash($password, PASSWORD_DEFAULT), $gender, $role, $faculty > 0 ? $faculty : null]);

        sendAccountEmail($email, $fname, 'new', $password);
        logActivity($user, 'Added staff member', $email, 'users');
        echo json_encode(["success" => true, "message" => "The account was created and the password was emailed to " . $email . "."]);
        exit();
    }

    // Every other action works on one existing user
    $email = $_POST['email'] ?? '';
    $person = Database::prepared("SELECT `user`.*, `user_role`.`role_name` FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ?", "s", [$email])->fetch_assoc();
    if ($person == null) {
        echo json_encode(["success" => false, "message" => "User not found."]);
        exit();
    }

    // ---------- Activate, deactivate or approve ----------
    if ($action == 'status') {
        $status = ($_POST['status'] ?? '') == '2' ? 2 : 1;
        Database::prepared("UPDATE `user` SET `status_id` = ? WHERE `email` = ?", "is", [$status, $email]);

        if ($person['status_id'] == 3 && $status == 1) {
            // A pending sponsor was approved: tell them by email
            sendAccountEmail($email, $person['f_name'], 'approved');
            logActivity($user, 'Approved sponsor account', $email, 'check-circle');
            $message = "The sponsor account was approved.";
        } else if ($status == 2) {
            logActivity($user, 'Deactivated user', $email, 'lock');
            $message = "The account was deactivated.";
        } else {
            logActivity($user, 'Activated user', $email, 'check-circle');
            $message = "The account is active again.";
        }
        echo json_encode(["success" => true, "message" => $message]);
        exit();
    }

    // ---------- Change role ----------
    if ($action == 'role') {
        $roleName = $_POST['role'] ?? '';
        if (!in_array($roleName, ['internal student', 'external user', 'staff member', 'sponsor'])) {
            echo json_encode(["success" => false, "message" => "Choose a role."]);
            exit();
        }
        $role = Database::prepared("SELECT `role_id` FROM `user_role` WHERE `role_name` = ?", "s", [$roleName])->fetch_assoc()['role_id'];
        Database::prepared("UPDATE `user` SET `user_role_id` = ? WHERE `email` = ?", "is", [$role, $email]);
        logActivity($user, 'Changed role to ' . roleLabel($roleName), $email, 'users');
        echo json_encode(["success" => true, "message" => "The role was changed."]);
        exit();
    }

    // ---------- Reset password ----------
    if ($action == 'resetPassword') {
        $password = makeTemporaryPassword();
        Database::prepared("UPDATE `user` SET `password` = ? WHERE `email` = ?", "ss", [password_hash($password, PASSWORD_DEFAULT), $email]);
        sendAccountEmail($email, $person['f_name'], 'reset', $password);
        logActivity($user, 'Reset password', $email, 'lock');
        echo json_encode(["success" => true, "message" => "A temporary password was emailed to " . $email . "."]);
        exit();
    }

    echo json_encode(["success" => false, "message" => "Unknown action."]);

?>
