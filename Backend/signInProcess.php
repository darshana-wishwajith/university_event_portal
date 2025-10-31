<?php
    //Database connection
    include_once '../Database/DBConnection.php';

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
        //check user role
        if($userRole == 'student'){

            //find the extact user from the database
            $base_query = "SELECT * FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`";

            $user_result = Database::search($base_query . " WHERE `email` = '".$loginEmail."' ");

            if(($user_result -> num_rows) == 1){
                $user_result = Database::search($base_query . " WHERE `email` = '".$loginEmail."' AND `password` = '".$loginPassword."'");

                if(($user_result -> num_rows) == 1){
                    echo("Login Successful!");
                }
                else{
                    $error['error_code'] = "CM";
                    $error['error_msg'] = "Incorrect Password!";
                    $error_json = json_encode($error);
                    echo($error_json);
                }
            }
            else{
                $error['error_code'] = "CM";
                $error['error_msg'] = "User not found! check your email";
                $error_json = json_encode($error);
                echo($error_json);
            }
        }
        else{
            $error['error_code'] = "CM";
            $error['error_msg'] = "Invalid user role selected!";
            $error_json = json_encode($error);
            echo($error_json);
        }
    }



?>