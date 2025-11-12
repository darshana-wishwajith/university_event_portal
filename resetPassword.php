<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'?>
</head>
<body>
    <div class="container mx-auto">
        <div class="flex w-full h-screen p-[50px] gap-[50px] columns-1 md:columns-2">
            <!-- left column -->
            <div class="items-center justify-center hidden w-full rounded md:flex bg-primary/10">
                <img src="./assets/Illustrations/fogot_password.png" alt="fogot_password" class="w-[50%]">
            </div>
            <!-- right column  -->
            <div class="flex flex-col items-center justify-center w-full">
                <div> 
                    <div>
                        <img src="./assets/logo.png" alt="logo" class="!w-[150px] pb-4">
                        <h3 class="text-primary fw-bold">Reset Password</h3>
                    </div>

                    <div class="py-5">
                        <label for="newPW" class="font-semibold pb-[10px]" >New Password</label>
                        <br>
                        <input type="password" id="newPW" required class="text-input" placeholder="********"><br>
                        <!-- Email Error Message -->
                        <p class="hidden font-semibold text-red-500" id="newPWErrorMsg">Error</p>
                        <label for="confirmPW" class="font-semibold pb-[10px]" >Confirm Password</label>
                        <br>
                        <input type="password" id="confirmPW" required class="text-input" placeholder="********"><br>
                        <!-- Email Error Message -->
                        <p class="hidden font-semibold text-red-500" id="confirmPWErrorMsg">Error</p>
                    </div>
                    
                    <div>
                        <button type="submit" id="changePasswordBtn" class="primary-btn">Change Password</button>
                    </div>

                    <div class="flex gap-3 py-[20px] items-center">
                        <img src="./assets/icons/back.png" alt="signin">
                        <a href="./signin.php">Back to Sign In</a>
                    </div>
                    <!-- Copyright statement -->
                    <p class="text-[10px] pt-5 text-secondary text-start fixed bottom-[10px] rounded">&copy; 2025 All Rights Reserved | University Event Portal | V1.0</p>
                </div>
            </div>
        </div>
    </div>
    <script src="api/resetPW.js" type="module"></script>
</body>
</html>