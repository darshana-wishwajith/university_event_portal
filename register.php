<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?Php require  __DIR__ . '/include/head.php' ?>
</head>

<body>
    <div class="container mx-auto">
        <div class="flex items-center w-full h-full columns-1 md:columns-2">
            <!-- left column -->
            <div class="h-screen md:w-full lg:p-[50px] py-[50px] flex items">
                <div class="flex-col items-center justify-center hidden h-full gap-10 rounded md:flex bg-primary/10">
                    <h2 class="font-bold text-center text-primary">Register</h2>
                    <p>Please enter your details to be a user in our system</p>
                    <img src="./assets/Illustrations/register.png" alt="Register Ilustration" class="w-[50%]">
                    <div><img src="./assets/logo.png" alt="logo" class="w-[150px]"></div>
                </div>
            </div>
            <!-- Right column -->
            <div class="flex flex-col items-center justify-center w-full h-full">
                <div>
                    <!-- User type -->
                    <div class="flex flex-col pt-3">
                        <label for="loginEmail" class="pb-2 font-semibold">User Type</label>
                        <select name="usertype" id="usertype" class="text-input ">
                            <option value="Student">Student</option>
                            <option value="External User">External User</option>
                            <option value="Staff Member">Staff Member</option>
                            <option value="Admin">Admin</option>
                        </select>
                        <!-- UserType Error Message -->
                        <p class="hidden font-semibold text-red-500" id="userTypeErrorMsg">Error</p>
                    </div>

                    <!-- Name with initials -->
                    <div class="flex flex-col pt-3">
                        <label for="namewi" class="pb-2 font-semibold">Name with initials</label>
                        <input type="text" placeholder="S. John" class="text-input" required id="namewi">
                        <!--Name Error Message -->
                        <p class="hidden font-semibold text-red-500" id="nameErrorMsg">Error</p>
                    </div>

                     <!-- Date of Birth -->
                    <div class="flex flex-col pt-3">
                        <label for="dob" class="pb-2 font-semibold">Date of Birth</label>
                        <input type="date" placeholder="S. John" class="text-input" required id="dob">
                        <!--Name Error Message -->
                        <p class="hidden font-semibold text-red-500" id="nameErrorMsg">Error</p>
                    </div>
                    
                    <!-- Gender -->
                    <p class="pt-3 font-semibold">Gender</p>
                    <div class="flex gap-4 py-3 font-semibold">

                        <div class="flex items-center gap-3">
                            <input type="radio" name="userRole" id="userRoleStudent" checked class="accent-primary">
                            <label for="userRoleStudent">Male</label>
                        </div>

                        <div class="flex items-center gap-3">
                            <input type="radio" name="userRole" id="userRoleAdmin" class="accent-primary">
                            <label for="userRoleAdmin">Female</label>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="flex flex-col pt-3">
                        <label for="loginEmail" class="pb-2 font-semibold">Email Address</label>
                        <input type="text" placeholder="user@rjt.ac.lk" class="text-input" required id="loginEmail">
                        <!-- Email Error Message -->
                        <p class="hidden font-semibold text-red-500" id="emailErrorMsg">Error</p>
                    </div>

                    <!-- Faculty -->
                    <div class="flex flex-col pt-3">
                        <label for="faculty" class="pb-2 font-semibold">Faculty</label>
                        <select name="faculty" id="faculty" class="text-input ">
                            <option value="fot">Faculty of Technology</option>
                            <option value="fas">Faculty of Applied Science</option>
                            <option value="fos">Faculty Social Sciences & Humanities</option>
                            <option value="mgt">Faculty of Managment</option>
                            <option value="med">Faculty of Medicine</option>
                            <option value="agri">Faculty of Agriculture</option>
                        </select>
                        <!-- Faculty Error Message -->
                        <p class="hidden font-semibold text-red-500" id="facultyErrorMsg">Error</p>
                    </div>

                    <!-- department -->
                    <div class="flex flex-col pt-3">
                        <label for="department" class="pb-2 font-semibold">Department</label>
                        <select name="department" id="department" class="text-input">
                            <option value="fot">ITT</option>
                            <option value="fas">EET</option>
                            <option value="fos">MTT</option>
                            <option value="mgt">BPT</option>
                            <option value="med">FDT</option>
                           
                        </select>
                        <!-- Faculty Error Message -->
                        <p class="hidden font-semibold text-red-500" id="departmentErrorMsg">Error</p>
                    </div>

                    <!-- Whatsapp Number -->
                    <div class="flex flex-col pt-3">
                        <label for="wanumber" class="pb-2 font-semibold">WhatsApp Number</label>
                        <input type="text" placeholder="+94 77 123 456" class="text-input" required id="wanumber">
                        <!--Name Error Message -->
                        <p class="hidden font-semibold text-red-500" id="nameErrorMsg">Error</p>
                    </div>

                
                    <!-- Password -->
                    <div class="flex flex-col pt-3">
                        <label for="loginPassword" class="pb-2 font-semibold">Password</label>
                        <input type="password" placeholder="********" class="text-input" required id="loginPassword">
                        <!-- Password Error Message -->
                        <p class="hidden font-semibold text-red-500" id="passwordErrorMsg">Error</p>
                    </div>

                    <div class="flex justify-between py-5">
                        <!-- Remember Me -->
                        <div class="flex flex-wrap gap-3">
                            <input type="checkbox" name="rememberMe" id="rememberMe" class="accent-primary">
                            <p class="py-3 text-sm font-semibold">I agree to <a href="#" class=" underline text-[#F65A11]">University Event Portal Terms<br> & Conditions</a> and <a href="#" class=" underline text-[#F65A11]">Privacy Policies</a> </p>
                        </div>
                    </div>

                    <!-- Common Error Msg -->
                    <p class="hidden pb-3 font-semibold text-red-500" id="commonErrorMsg">Error</p>

                    <button class="primary-btn" type="submit" onclick="register()"><span>Register</span> <img src="./assets/icons/signin.png" alt="signin icon"></button>


                    <p class="py-3 font-semibold">Already have an account ? <a href="signin.php" class=" underline text-[#F65A11]">Sign In</a></p>

                    <!-- Copyright statement -->
                    <p class="text-[10px] pt-5 text-secondary text-start">&copy; 2025 All Rights Reserved | University Event Portal | V1.0</p>

                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>