<?php
    //Database connection
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';

    //get user login credentials from $_POST super global variable
    $userRole = $_POST['userRole'] ?? '';
    $loginEmail = trim($_POST['loginEmail'] ?? '');
    $loginPassword = $_POST['loginPassword'] ?? '';
    $rememberMe = $_POST['rememberMe'] ?? 'false';

    $error = array();

    //Validate the input fields and give error messages

    if(empty($loginEmail)){
        $error['error_code'] = "EM";
        $error['error_msg'] = "Email field is required!";
        echo json_encode($error);
        exit();
    }
    else if(!filter_var($loginEmail, FILTER_VALIDATE_EMAIL)){
        $error['error_code'] = "EM";
        $error['error_msg'] = "Invalid email address!";
        echo json_encode($error);
        exit();
    }
    else if(empty($loginPassword)){
        $error['error_code'] = "PW";
        $error['error_msg'] = "Password field is required!";
        echo json_encode($error);
        exit();
    }
    else{
        // Admins and super admins are in the admin table, everyone else is in the user table
        if($userRole == 'admin' || $userRole == 'super admin'){
            $query = "SELECT * FROM `admin` INNER JOIN `user_role` ON `admin`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ? AND `role_name` = ?";
        } else {
            $query = "SELECT * FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ? AND `role_name` = ?";
        }

        $result = Database::prepared($query, "ss", [$loginEmail, $userRole]);

        if($result->num_rows == 1){
            $user_data = $result->fetch_assoc();

            // Compare the typed password with the hashed password in the database
            if(password_verify($loginPassword, $user_data['password'])){

                // Deactivated users can't sign in (status 2 = deactive)
                if(isset($user_data['status_id']) && $user_data['status_id'] != 1){
                    $error['error_code'] = "CM";
                    $error['error_msg'] = "Your account is deactivated. Please contact the admin.";
                    echo json_encode($error);
                    exit();
                }

                // Never keep the password in the session
                unset($user_data['password']);
                unset($user_data['verification_code']);

                session_start();
                session_regenerate_id(true);
                $_SESSION['logged_in_user'] = $user_data;
                $user_role = $user_data['role_name'];

                // If user wants to be remembered, save only the email (never the password)
                if($rememberMe == 'true'){
                    setcookie("un", $user_data['email'], time() + (86400 * 30), "/");
                }
                else{
                    setcookie("un", '', time() - 3600, "/");
                }
                // Remove the old password cookie from earlier versions
                setcookie("pw", '', time() - 3600, "/");

                if($user_role == 'super admin'){
                    echo("superAdminDashboard");
                }
                else if($user_role == 'admin'){
                    echo("adminDashboard");
                }
                else if($user_role == 'internal student'){
                    echo("studentDashboard");
                }
                else if($user_role == 'external user'){
                    echo("studentDashboard");
                }
                else if($user_role == 'sponsor'){
                    echo("sponsorDashboard");
                }
                else if($user_role == 'staff member'){
                    echo("staffDashboard");
                }

            }
            else{
                $error['error_code'] = "PW";
                $error['error_msg'] = "Incorrect Password!";
                echo json_encode($error);
            }
        }
        else{
            $error['error_code'] = "CM";
            $error['error_msg'] = "User not found! Check your user type & email";
            echo json_encode($error);
        }
    }
?>