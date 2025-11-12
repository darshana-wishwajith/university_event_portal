<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - University Event Portal</title>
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
                        <h3 class="text-primary fw-bold">Verification</h3>
                    </div>

                    <div class="py-5">
                        <label for="forgotPWEmail" class="font-semibold pb-[10px]" >Enter Verification Code</label>
                        <br><br>
                        <div class="flex gap-3">
                            <input type="text" id="otp1" required class="w-14 text-input" maxlength="1" minlength="1">
                            <input type="text" id="otp2" required class="w-14 text-input" maxlength="1" minlength="1">
                            <input type="text" id="otp3" required class="w-14 text-input" maxlength="1" minlength="1">
                            <input type="text" id="otp4" required class="w-14 text-input" maxlength="1" minlength="1">
                            <input type="text" id="otp5" required class="w-14 text-input" maxlength="1" minlength="1">
                            <input type="text" id="otp6" required class="w-14 text-input" maxlength="1" minlength="1">
                        </div>
                        <br>
                        <p class="font-semibold">If you didn't receive the code , <a href="#" class="text-red-500 hover:underline" id="otpResend">Resend</a></p>
                        <!-- Email Error Message -->
                        <p class="hidden font-semibold text-red-500" id="fpEmailErrorMsg">Error</p>
                    </div>
                    
                    <div>
                        <button type="submit" id="verifyOTPBtn" class="primary-btn">Verify</button> 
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
    <script src="api/verifyOTP.js" type="module"></script>
</body>
</html>