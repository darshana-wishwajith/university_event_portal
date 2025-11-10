<?php
    //Database connection
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'Database/DBConnection.php';

    //get user login credentials from $_POST super grobal variable
    $userRole = $_POST['userRole'];
    $loginEmail = $_POST['loginEmail'];
    $loginPassword = $_POST['loginPassword'];
    $rememberMe = $_POST['rememberMe'];

    //Validate the input fields and give error messages

    if(!$loginEmail){
        $error['error_code'] = "EM";
        $error['error_msg'] = "Email field is required!";
        $error_json = json_encode($error);
        echo($error_json);
    }
    else if(!preg_match('^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$^', $loginEmail)){
        $error['error_code'] = "EM";
        $error['error_msg'] = "Envalid email address!";
        $error_json = json_encode($error);
        echo($error_json);
    }
    else if(!$loginPassword){
        $error['error_code'] = "PW";
        $error['error_msg'] = "Password field is required!";
        $error_json = json_encode($error);
        echo($error_json);
    }
    else{

            //find the extact user from the database
            if($userRole == 'admin' || $userRole == 'super admin'){
                $base_query = "SELECT * FROM `admin` INNER JOIN `user_role` ON `admin`.`user_role_id` = `user_role`.`role_id`";
            }
            else{
                $base_query = "SELECT * FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`";
            }
            
            $user_result = Database::search($base_query . " WHERE `email` = '".$loginEmail."'  AND `role_name` = '".$userRole."'");

            if(($user_result -> num_rows) == 1){
                $user_result = Database::search($base_query . " WHERE `email` = '".$loginEmail."' AND `password` = '".$loginPassword."'");

                if(($user_result -> num_rows) == 1){

                    session_start();
                    $_SESSION['logged_in_user'] = $user_result->fetch_assoc();
                    $user_role = $_SESSION['logged_in_user']['role_name'];

                    // If user wants to be remembered
                    if($rememberMe == 'true'){
                        setcookie("un", $_SESSION['logged_in_user']['email'], time() + (86400 * 30), "/");
                        setcookie("pw", $_SESSION['logged_in_user']['password'], time() + (86400 * 30), "/");
                    }
                    else{
                        setcookie("un", '', time() - 3600, "/");
                        setcookie("pw", '', time() - 3600, "/");
                    }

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
                    $error_json = json_encode($error);
                    echo($error_json);
                }
            }
            else{
                $error['error_code'] = "CM";
                $error['error_msg'] = "User not found! check your user type & email";
                $error_json = json_encode($error);
                echo($error_json);
            }
    }
?>