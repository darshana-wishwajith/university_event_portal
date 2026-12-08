<?php
session_start();

include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'email/templates.php';

// Use the typed email, or the email saved in the session when the user clicks "Resend"
$email = trim($_POST['email'] ?? '');
if ($email == '' && isset($_SESSION['otp_email'])) {
    $email = $_SESSION['otp_email'];
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Please enter a valid email address."]);
    exit();
}

// Find which table the email belongs to
$table = '';
if (Database::prepared("SELECT `email` FROM `user` WHERE `email` = ?", "s", [$email])->num_rows == 1) {
    $table = 'user';
} else if (Database::prepared("SELECT `email` FROM `admin` WHERE `email` = ?", "s", [$email])->num_rows == 1) {
    $table = 'admin';
}

if ($table == '') {
    echo json_encode(["success" => false, "message" => "Email not found."]);
    exit();
}

// Create a 6 digit code that is valid for 10 minutes
$otp = random_int(100000, 999999);

// The database clock sets the expiry time, so it matches the check in OTPVerification.php
Database::prepared("UPDATE `$table` SET `verification_code` = ?, `otp_expires_at` = DATE_ADD(NOW(), INTERVAL 10 MINUTE) WHERE `email` = ?", "ss", [$otp, $email]);

// Remember who is resetting the password on the server, not in a cookie
$_SESSION['otp_email'] = $email;
$_SESSION['otp_table'] = $table;
unset($_SESSION['otp_verified']);

// Send OTP to user's email
$emailSending = new Email();

// The email layout is in email/templates.php (screen 09.01)
$html = emailTemplate("Your verification code", "Use this code to reset your password. It expires in 10 minutes.", emailCodeBox($otp) . "<p style=\"margin:0;font-size:13px;color:#78716C;\">If you didn't request this, you can ignore this email.</p>");

if ($emailSending->send("Your verification code", $html, $email)) {
    echo json_encode(["success" => true, "message" => "OTP sent to your email address."]);
} else {
    echo json_encode(["success" => false, "message" => "Could not send the email. Please try again later."]);
}
?>
