<?php

include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php';

$email = $_POST['email'];
$sql = "SELECT * FROM `user` WHERE email = '$email'";
$sql2 = "SELECT * FROM `admin` WHERE email = '$email'";

$rs = Database::search($sql);
$rs2 = Database::search($sql2);

$user = '';

if($rs->num_rows == 1){
    $user = 'normalUser';
}
else if($rs2->num_rows == 1){
    $user = 'adminUser';
}

if ($rs->num_rows == 1 || $rs2->num_rows == 1) {

    $otp = rand(100000, 999999);

    // Send OTP to user's email
    $emailSending = new Email();

    if($emailSending->send("Your OTP Code", "Your OTP code is: $otp", $email)){

        echo json_encode(["success" => true, "message" => "Email found."]);
        // Store OTP in the database

        $updateSql = "";

        setcookie("userEmailForOTP", $email, time() + 300, "/"); // Cookie valid for 5 minutes

        if($user == 'normalUser') {
            $updateSql = "UPDATE `user` SET `verification_code` = '$otp' WHERE email = '$email'";
            setcookie("userTypeForOTP", "normalUser", time() + 300, "/"); // Cookie valid for 5 minutes
            
        } else if ($user == 'adminUser') {
            $updateSql = "UPDATE `admin` SET `verification_code` = '$otp' WHERE email = '$email'";
            setcookie("userTypeForOTP", "adminUser", time() + 300, "/"); // Cookie valid for 5 minutes
        }
        Database::insertUpdateDelete($updateSql);
    }

} else {
    echo json_encode(["success" => false, "message" => "Email not found."]);
}

?>
