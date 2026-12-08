<?php
    //Database connection and helper functions
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    //get user login credentials from $_POST super global variable
    $loginEmail = trim($_POST['loginEmail'] ?? '');
    $loginPassword = $_POST['loginPassword'] ?? '';
    $rememberMe = $_POST['rememberMe'] ?? 'false';
    $redirect = $_POST['redirect'] ?? '';

    // Send an error back to the page as JSON and stop
    // $code: EM = email field, PW = password field, CM = common message box
    function signInError($code, $message) {
        echo json_encode(["success" => false, "error_code" => $code, "error_msg" => $message]);
        exit();
    }

    //Validate the input fields and give error messages
    if(empty($loginEmail)){
        signInError("EM", "Email is required.");
    }
    if(!filter_var($loginEmail, FILTER_VALIDATE_EMAIL)){
        signInError("EM", "Enter a valid email address.");
    }
    if(empty($loginPassword)){
        signInError("PW", "Password is required.");
    }

    // Look for the email in the user table first, then in the admin table
    // (admins and super admins are saved in their own table)
    $result = Database::prepared("SELECT * FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ?", "s", [$loginEmail]);
    if($result->num_rows == 0){
        $result = Database::prepared("SELECT * FROM `admin` INNER JOIN `user_role` ON `admin`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ?", "s", [$loginEmail]);
    }

    // We don't say which one is wrong, so nobody can guess which emails have accounts
    if($result->num_rows != 1){
        signInError("CM", "Incorrect email or password.");
    }

    $user_data = $result->fetch_assoc();

    // Compare the typed password with the hashed password in the database
    if(!password_verify($loginPassword, $user_data['password'])){
        signInError("CM", "Incorrect email or password.");
    }

    // Only active accounts can sign in (1 = active, 2 = deactive, 3 = pending)
    if(isset($user_data['status_id']) && $user_data['status_id'] != 1){
        $state = $user_data['status_id'] == 3 ? 'pending' : 'deactivated';
        echo json_encode(["success" => true, "redirect" => "accountStatus.php?state=" . $state]);
        exit();
    }

    // Admins that the super admin switched off can't sign in either
    if(isset($user_data['is_active']) && $user_data['is_active'] == 0){
        echo json_encode(["success" => true, "redirect" => "accountStatus.php?state=deactivated"]);
        exit();
    }

    // Never keep the password in the session
    unset($user_data['password']);
    unset($user_data['verification_code']);

    session_regenerate_id(true);
    $_SESSION['logged_in_user'] = $user_data;

    // If user wants to be remembered, save only the email (never the password)
    if($rememberMe == 'true'){
        setcookie("un", $user_data['email'], time() + (86400 * 30), "/");
    }
    else{
        setcookie("un", '', time() - 3600, "/");
    }
    // Remove the old password cookie from earlier versions
    setcookie("pw", '', time() - 3600, "/");

    // Go back to the page the user came from, but only if it is a page of this site
    // (a name like "eventReview.php?id=3", never a full link to another website)
    if(preg_match('/^[a-zA-Z]+\.php(\?[a-zA-Z0-9=&_%-]*)?$/', $redirect)){
        $page = $redirect;
    }
    else{
        $page = dashboardFor($user_data['role_name']);
    }

    echo json_encode(["success" => true, "redirect" => $page]);
?>
