<?php
    // Save changes from the Settings page: profile, password and email choices
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    $user = currentUser();
    if ($user == null) {
        echo json_encode(["success" => false, "message" => "Please sign in first."]);
        exit();
    }

    $email = $user['email'];
    $isAdmin = in_array($user['role_name'], ['admin', 'super admin']);
    $table = $isAdmin ? 'admin' : 'user';
    $action = $_POST['action'] ?? '';

    // ---------- Profile ----------
    if ($action == 'profile') {
        $errors = [];

        if ($isAdmin) {
            $name = trim($_POST['name'] ?? '');
            if (strlen($name) < 3 || strlen($name) > 45) {
                $errors['adminName'] = "Name must be 3 to 45 characters.";
            }
            if (count($errors) > 0) {
                echo json_encode(["success" => false, "errors" => $errors]);
                exit();
            }
            Database::prepared("UPDATE `admin` SET `name` = ? WHERE `email` = ?", "ss", [$name, $email]);
            $_SESSION['logged_in_user']['name'] = $name;
        } else {
            $fname = trim($_POST['fname'] ?? '');
            $lname = trim($_POST['lname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');

            if (strlen($fname) < 2 || strlen($fname) > 45) {
                $errors['fname'] = "Enter your first name.";
            }
            if (strlen($lname) < 2 || strlen($lname) > 45) {
                $errors['lname'] = "Enter your last name.";
            }
            if (!preg_match('/^0[0-9]{9}$/', $phone)) {
                $errors['phone'] = "Enter a 10 digit number like 0712345678.";
            }
            // Sponsors also have a company name
            $isSponsor = $user['role_name'] == 'sponsor';
            $organisation = trim($_POST['organisation'] ?? '');
            if ($isSponsor && (strlen($organisation) < 2 || strlen($organisation) > 100)) {
                $errors['organisation'] = "Enter your organisation name.";
            }
            if (count($errors) > 0) {
                echo json_encode(["success" => false, "errors" => $errors]);
                exit();
            }

            if ($isSponsor) {
                Database::prepared("UPDATE `user` SET `organisation` = ? WHERE `email` = ?", "ss", [$organisation, $email]);
                $_SESSION['logged_in_user']['organisation'] = $organisation;
            }

            Database::prepared("UPDATE `user` SET `f_name` = ?, `l_name` = ?, `whatsapp_number` = ? WHERE `email` = ?", "ssss", [$fname, $lname, $phone, $email]);

            // A student can pick another department, but only one of their own faculty
            if (isset($_POST['department'])) {
                Database::prepared("UPDATE `user` INNER JOIN `department` ON `department`.`faculty` = `user`.`faculty_id`
                    SET `user`.`department_id` = `department`.`department_id`
                    WHERE `user`.`email` = ? AND `department`.`department_id` = ?", "si", [$email, (int)$_POST['department']]);
            }

            // Keep the session up to date, so the new name shows at once
            $_SESSION['logged_in_user']['f_name'] = $fname;
            $_SESSION['logged_in_user']['l_name'] = $lname;
            $_SESSION['logged_in_user']['whatsapp_number'] = $phone;
        }

        echo json_encode(["success" => true, "message" => "Your profile was updated."]);
        exit();
    }

    // ---------- Password ----------
    if ($action == 'password') {
        $currentPassword = $_POST['currentPassword'] ?? '';
        $newPassword = $_POST['newPassword'] ?? '';

        $row = Database::prepared("SELECT `password` FROM `$table` WHERE `email` = ?", "s", [$email])->fetch_assoc();
        if (!password_verify($currentPassword, $row['password'])) {
            echo json_encode(["success" => false, "errors" => ["currentPassword" => "Your current password is not correct."]]);
            exit();
        }
        if (strlen($newPassword) < 8) {
            echo json_encode(["success" => false, "errors" => ["newPassword" => "Password must be at least 8 characters."]]);
            exit();
        }
        if (!preg_match('/[0-9]/', $newPassword) || !preg_match('/[^A-Za-z0-9]/', $newPassword)) {
            echo json_encode(["success" => false, "errors" => ["newPassword" => "Add at least one number and one symbol."]]);
            exit();
        }
        if (password_verify($newPassword, $row['password'])) {
            echo json_encode(["success" => false, "errors" => ["newPassword" => "Choose a password different from the old one."]]);
            exit();
        }

        Database::prepared("UPDATE `$table` SET `password` = ? WHERE `email` = ?", "ss", [password_hash($newPassword, PASSWORD_DEFAULT), $email]);
        echo json_encode(["success" => true, "message" => "Your password was changed."]);
        exit();
    }

    // ---------- Email choices (on/off switches) ----------
    if ($action == 'preference' && !$isAdmin) {
        // Only these two columns can be changed here
        $column = $_POST['column'] ?? '';
        if (!in_array($column, ['email_reminders', 'new_event_alerts'])) {
            echo json_encode(["success" => false, "message" => "Unknown setting."]);
            exit();
        }
        $value = ($_POST['value'] ?? '0') == '1' ? 1 : 0;

        Database::prepared("UPDATE `user` SET `$column` = ? WHERE `email` = ?", "is", [$value, $email]);
        echo json_encode(["success" => true, "message" => "Your notification choices were saved."]);
        exit();
    }

    echo json_encode(["success" => false, "message" => "Unknown action."]);
?>
