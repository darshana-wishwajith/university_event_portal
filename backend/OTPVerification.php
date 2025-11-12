<?php
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php';

    $otp = $_POST['otp'];
    $email = $_COOKIE['userEmailForOTP'];
    $userType = $_COOKIE['userTypeForOTP'];

    $table = ($userType == 'normalUser') ? 'user' : 'admin';

    $sql = "SELECT * FROM `$table` WHERE email = '$email' AND verification_code = '$otp'";
    $rs = Database::search($sql);

    if ($rs->num_rows == 1) {
        echo json_encode(["success" => true, "message" => "OTP verified."]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid OTP."]);
    }
?>