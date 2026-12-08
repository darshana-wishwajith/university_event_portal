<?php
    // The super admin adds admins and switches them on or off (screens 08.05 and 08.06)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';

    $user = currentUser();
    if ($user == null || $user['role_name'] != 'super admin') {
        echo json_encode(["success" => false, "message" => "Only the super admin can manage admins."]);
        exit();
    }

    $action = $_POST['action'] ?? '';

    // ---------- Add a new admin ----------
    if ($action == 'add') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $unit = trim($_POST['unit'] ?? '');

        $errors = [];
        if (strlen($name) < 3 || strlen($name) > 45) {
            $errors['adminName'] = "Enter the full name.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['adminEmail'] = "Enter a valid email address.";
        } else if (Database::prepared("SELECT `email` FROM `user` WHERE `email` = ? UNION SELECT `email` FROM `admin` WHERE `email` = ?", "ss", [$email, $email])->num_rows > 0) {
            $errors['adminEmail'] = "An account with this email already exists.";
        }
        if (strlen($unit) < 2 || strlen($unit) > 80) {
            $errors['adminUnit'] = "Enter the organising unit.";
        }
        if (count($errors) > 0) {
            echo json_encode(["success" => false, "errors" => $errors]);
            exit();
        }

        $password = makeTemporaryPassword();
        $role = Database::prepared("SELECT `role_id` FROM `user_role` WHERE `role_name` = 'admin'", "", [])->fetch_assoc()['role_id'];
        Database::prepared("INSERT INTO `admin` (`email`, `name`, `organising_unit`, `password`, `user_role_id`) VALUES (?, ?, ?, ?, ?)",
            "ssssi", [$email, $name, $unit, password_hash($password, PASSWORD_DEFAULT), $role]);

        sendAccountEmail($email, $name, 'new', $password);
        logActivity($user, 'Added admin', $name . ' (' . $unit . ')', 'lock');
        echo json_encode(["success" => true, "message" => $name . " is now an admin. The password was emailed to " . $email . "."]);
        exit();
    }

    // ---------- Switch an admin on or off ----------
    if ($action == 'active') {
        $email = $_POST['email'] ?? '';
        $isActive = ($_POST['active'] ?? '') == '1' ? 1 : 0;

        $admin = Database::prepared("SELECT `admin`.`name`, `user_role`.`role_name` FROM `admin` INNER JOIN `user_role` ON `admin`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ?", "s", [$email])->fetch_assoc();
        if ($admin == null) {
            echo json_encode(["success" => false, "message" => "Admin not found."]);
            exit();
        }
        // The super admin account always stays on
        if ($admin['role_name'] == 'super admin') {
            echo json_encode(["success" => false, "message" => "The super admin can't be switched off."]);
            exit();
        }

        Database::prepared("UPDATE `admin` SET `is_active` = ? WHERE `email` = ?", "is", [$isActive, $email]);
        logActivity($user, $isActive ? 'Switched on admin' : 'Switched off admin', $admin['name'], $isActive ? 'check-circle' : 'lock');
        echo json_encode(["success" => true]);
        exit();
    }

    echo json_encode(["success" => false, "message" => "Unknown action."]);

?>
