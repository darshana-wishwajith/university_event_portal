<?php
    //Database connection
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';

    //get user login credentials from $_POST super global variable
    $userRole = $_POST['userRole'];
    $loginEmail = $_POST['loginEmail'];
    $loginPassword = $_POST['loginPassword'];
    $rememberMe = $_POST['rememberMe'];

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
        Database::setupConnection();
        $conn = Database::$connection;

        // Determine the table to search
        if($userRole == 'admin' || $userRole == 'super admin'){
            $query = "SELECT * FROM `admin` INNER JOIN `user_role` ON `admin`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ? AND `role_name` = ?";
        } else {
            $query = "SELECT * FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id` WHERE `email` = ? AND `role_name` = ?";
        }

        // Prepare statement for user lookup
        $stmt = $conn->prepare($query);
        if (!$stmt) {
             // Handle prepare error (log it in real app, generic error here)
            $error['error_code'] = "CM";
            $error['error_msg'] = "Database error: " . $conn->error;
            echo json_encode($error);
            exit();
        }
        
        $stmt->bind_param("ss", $loginEmail, $userRole);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 1){
            $user_data = $result->fetch_assoc();
            
            // Verify password (assuming plain text for now based on original code, but SHOULD be hashed in future)
            // Original code: AND `password` = '".$loginPassword."'"
            if($user_data['password'] === $loginPassword){
                 
                session_start();
                $_SESSION['logged_in_user'] = $user_data;
                $user_role = $user_data['role_name'];

                // If user wants to be remembered
                if($rememberMe == 'true'){
                    setcookie("un", $user_data['email'], time() + (86400 * 30), "/");
                    setcookie("pw", $user_data['password'], time() + (86400 * 30), "/");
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
                echo json_encode($error);
            }
        }
        else{
            $error['error_code'] = "CM";
            $error['error_msg'] = "User not found! Check your user type & email";
            echo json_encode($error);
        }
        $stmt->close();
    }
?>