<?php
session_start();

include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';

// Only allow a reset after the OTP was verified in this session
if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['otp_email'])) {
    echo json_encode(["success" => false, "message" => "Please verify your OTP first."]);
    exit();
}

$newPassword = $_POST['newPassword'] ?? '';

if (strlen($newPassword) < 8) {
    echo json_encode(["success" => false, "message" => "Password must be at least 8 characters long."]);
    exit();
}
if (!preg_match('/[0-9]/', $newPassword) || !preg_match('/[^A-Za-z0-9]/', $newPassword)) {
    echo json_encode(["success" => false, "message" => "Add at least one number and one symbol."]);
    exit();
}

$email = $_SESSION['otp_email'];
$table = $_SESSION['otp_table'] == 'admin' ? 'admin' : 'user';

// Save the new password as a secure hash
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
Database::prepared("UPDATE `$table` SET `password` = ? WHERE `email` = ?", "ss", [$hashedPassword, $email]);

// The OTP can be used only once
unset($_SESSION['otp_email'], $_SESSION['otp_table'], $_SESSION['otp_verified']);

echo json_encode(["success" => true, "message" => "Password reset successfully."]);
?>
