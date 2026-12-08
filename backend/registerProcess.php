<?php

include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize form data
    $usertype = $_POST['usertype'];
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $regemail = trim($_POST['regemail']);
    $faculty = $_POST['faculty'];
    $department = $_POST['department'];
    $wanumber = trim($_POST['wanumber']);
    $regPassword = trim($_POST['regPassword']);
}

$errors = [];

// Only students, external users and sponsors can sign up (staff accounts are created by admins)
if (!in_array($usertype, ["2", "3", "5"])) {
    echo json_encode(["usertype" => "Select a user type!", "message" => "Please correct the errors and try again."]);
    exit();
}
if ($fname == "") {
    $errors['fname'] = "First name is required!";
}
if (strlen($fname) < 3) {
    $errors['fname'] = "First name must be at least 3 characters long!";
}
if ($lname == "") {
    $errors['lname'] = "Last name is required!";
}
if (strlen($lname) < 3) {
    $errors['lname'] = "Last name must be at least 3 characters long!";
}
if ($dob == "") {
    $errors['dob'] = "Date of birth is required!";
}
if ($dob > date('Y-m-d')) {
    $errors['dob'] = "Date of birth cannot be in the future!";
}
if ($gender == "") {
    $errors['gender'] = "Gender is required!";
}
if ($regemail == "") {
    $errors['regemail'] = "Email is required!";
}
if (!filter_var($regemail, FILTER_VALIDATE_EMAIL)) {
    $errors['regemail'] = "Invalid email format!";
}
// Check whether this email is already used by a user or an admin
$rs = Database::prepared("SELECT `email` FROM `user` WHERE `email` = ? UNION SELECT `email` FROM `admin` WHERE `email` = ?", "ss", [$regemail, $regemail]);
if ($rs->num_rows > 0) {
    $errors['regemail'] = "Email address already exists!";
}
if ($usertype == "2") {
    if ($faculty == "") {
        $errors['faculty'] = "Faculty is required!";
    }
    if ($department == "") {
        $errors['department'] = "Department is required!";
    }
}
if ($wanumber == "") {
    $errors['wanumber'] = "WhatsApp number is required!";
}
if (!preg_match('/^[0-9]{10,15}$/', $wanumber)) {
    $errors['wanumber'] = "Invalid WhatsApp number!";
}
if (!preg_match('/^[0-9]+$/', $wanumber)) {
    $errors['wanumber'] = "WhatsApp number must contain only digits!";
}
if (strlen($wanumber) < 10) {
    $errors['wanumber'] = "WhatsApp number must be 10 digits!";
}
if ($regPassword == "") {
    $errors['regPassword'] = "Password is required!";
}
if (strlen($regPassword) < 8) {
    $errors['regPassword'] = "Password must be at least 8 characters long!";
}
if (count($errors) > 0) {
    $errors['message'] = "Please correct the errors and try again.";
    echo json_encode($errors);
    exit();
} else {

    // Only internal students belong to a faculty and department
    if ($usertype != "2") {
        $faculty = null;
        $department = null;
    }

    // Save the password as a secure hash, never as plain text
    $hashedPassword = password_hash($regPassword, PASSWORD_DEFAULT);

    Database::prepared(
        "INSERT INTO `user` (`user_role_id`, `f_name`, `l_name`, `dob`, `gender_id`, `email`, `faculty_id`, `department_id`, `whatsapp_number`, `password`, `status_id`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '1')",
        "isssisiiss",
        [$usertype, $fname, $lname, $dob, $gender, $regemail, $faculty, $department, $wanumber, $hashedPassword]
    );
    echo json_encode(["success" => true, "message" => "Registration successful!"]);
    exit();
}
