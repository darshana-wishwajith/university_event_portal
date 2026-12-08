<?php
    session_start();

    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';

    // The email was saved in the session when the OTP was sent
    if (!isset($_SESSION['otp_email'])) {
        echo json_encode(["success" => false, "message" => "Your session expired. Please request a new OTP."]);
        exit();
    }

    $otp = $_POST['otp'] ?? '';
    $email = $_SESSION['otp_email'];
    $table = $_SESSION['otp_table'] == 'admin' ? 'admin' : 'user';

    // The code must match and must not be older than 10 minutes
    $rs = Database::prepared("SELECT `email` FROM `$table` WHERE `email` = ? AND `verification_code` = ? AND `otp_expires_at` >= NOW()", "ss", [$email, $otp]);

    if ($rs->num_rows == 1) {
        // Mark this session as verified so the password can be reset
        $_SESSION['otp_verified'] = true;
        Database::prepared("UPDATE `$table` SET `verification_code` = NULL, `otp_expires_at` = NULL WHERE `email` = ?", "s", [$email]);
        echo json_encode(["success" => true, "message" => "OTP verified."]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid or expired OTP."]);
    }
?>
