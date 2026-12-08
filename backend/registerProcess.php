<?php

include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';

// Retrieve and clean the form data
$usertype = $_POST['usertype'] ?? '';
$fname = trim($_POST['fname'] ?? '');
$lname = trim($_POST['lname'] ?? '');
$dob = $_POST['dob'] ?? '';
$gender = $_POST['gender'] ?? '';
$regemail = trim($_POST['regemail'] ?? '');
$faculty = $_POST['faculty'] ?? '';
$department = $_POST['department'] ?? '';
$regnumber = strtoupper(trim($_POST['regnumber'] ?? ''));
$organisation = trim($_POST['organisation'] ?? '');
$wanumber = trim($_POST['wanumber'] ?? '');
$regPassword = $_POST['regPassword'] ?? '';

// Each error is saved with the id of its input field, so the page can show it in the right place
$errors = [];

// Only students, external users and sponsors can sign up (staff accounts are created by admins)
if (!in_array($usertype, ["2", "3", "5"])) {
    echo json_encode(["success" => false, "errors" => [], "message" => "Please choose an account type."]);
    exit();
}

if (strlen($fname) < 2) {
    $errors['fname'] = "Enter your first name.";
}
if (strlen($lname) < 2) {
    $errors['lname'] = "Enter your last name.";
}
if ($dob == "") {
    $errors['dob'] = "Enter your date of birth.";
} else if ($dob > date('Y-m-d')) {
    $errors['dob'] = "Date of birth can't be in the future.";
}
if (!in_array($gender, ["1", "2"])) {
    $errors['gender'] = "Choose your gender.";
}

if (!filter_var($regemail, FILTER_VALIDATE_EMAIL)) {
    $errors['regemail'] = "Enter a valid email address.";
} else {
    // Check whether this email is already used by a user or an admin
    $rs = Database::prepared("SELECT `email` FROM `user` WHERE `email` = ? UNION SELECT `email` FROM `admin` WHERE `email` = ?", "ss", [$regemail, $regemail]);
    if ($rs->num_rows > 0) {
        $errors['regemail'] = "An account with this email already exists.";
    }
}

// Students must give their faculty, department and registration number
if ($usertype == "2") {
    if ($faculty == "") {
        $errors['faculty'] = "Choose your faculty.";
    }
    if ($department == "") {
        $errors['department'] = "Choose your department.";
    }
    if (!preg_match('/^[A-Z]{2,4}\/[0-9]{4}\/[0-9]{1,4}$/', $regnumber)) {
        $errors['regnumber'] = "Use the format ITT/2023/123.";
    }
}

// Sponsors must give the name of their company
if ($usertype == "5" && (strlen($organisation) < 2 || strlen($organisation) > 100)) {
    $errors['organisation'] = "Enter your organisation name.";
}

// Sri Lankan mobile numbers have 10 digits, for example 0712345678
if (!preg_match('/^0[0-9]{9}$/', $wanumber)) {
    $errors['wanumber'] = "Enter a 10 digit number like 0712345678.";
}

if (strlen($regPassword) < 8) {
    $errors['regPassword'] = "Password must be at least 8 characters.";
} else if (!preg_match('/[0-9]/', $regPassword) || !preg_match('/[^A-Za-z0-9]/', $regPassword)) {
    $errors['regPassword'] = "Add at least one number and one symbol.";
}

if (count($errors) > 0) {
    echo json_encode(["success" => false, "errors" => $errors, "message" => "Some details need fixing before we can create your account."]);
    exit();
}

// Only internal students belong to a faculty and department
if ($usertype != "2") {
    $faculty = null;
    $department = null;
    $regnumber = null;
}
if ($usertype != "5") {
    $organisation = null;
}

// New sponsors wait for an admin to approve them (1 = active, 3 = pending)
$status = $usertype == "5" ? 3 : 1;

// Save the password as a secure hash, never as plain text
$hashedPassword = password_hash($regPassword, PASSWORD_DEFAULT);

Database::prepared(
    "INSERT INTO `user` (`user_role_id`, `f_name`, `l_name`, `dob`, `gender_id`, `email`, `faculty_id`, `department_id`, `registration_number`, `organisation`, `whatsapp_number`, `password`, `status_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
    "isssisiissssi",
    [$usertype, $fname, $lname, $dob, $gender, $regemail, $faculty, $department, $regnumber, $organisation, $wanumber, $hashedPassword, $status]
);

// Sponsors see the "awaiting approval" page, others go to sign in
$redirect = $status == 3 ? "accountStatus.php?state=pending" : "signin.php?registered=1";
echo json_encode(["success" => true, "redirect" => $redirect]);
?>
