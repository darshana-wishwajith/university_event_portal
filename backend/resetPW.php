<?php
include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php';

$newPassword = $_POST['newPassword'];
$email = $_COOKIE['userEmailForOTP'];
$userType = $_COOKIE['userTypeForOTP'];

$table = ($userType == 'normalUser') ? 'user' : 'admin';

//$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

$sql = "UPDATE `$table` SET password = '$newPassword' WHERE email = '$email'";
if (Database::insertUpdateDelete($sql) === True) {
    echo json_encode(["success" => true, "message" => "Password reset successfully."]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to reset password."]);
}
