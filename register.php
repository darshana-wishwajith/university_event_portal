<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php' ?>
</head>

<body>
    <div class="container mx-auto">
        <div class="flex items-center w-full h-full columns-1 md:columns-2">
            <!-- left column -->
            <div class="h-screen md:w-full lg:p-[50px] flex items">
                <div class="flex-col items-center justify-center hidden h-full gap-5 rounded md:flex bg-primary/10">
                    <h2 class="font-bold text-center text-primary">Register</h2>
                    <p>Please enter your details to be a user in our system</p>
                    <img src="./assets/Illustrations/register.svg" alt="Register Ilustration" class="w-[50%] py-5">
                    <div><img src="./assets/logo.png" alt="logo" class="w-[150px]"></div>
                     <!-- Copyright statement -->
                    <p class="text-[10px] text-secondary text-start">&copy; 2025 All Rights Reserved | University Event Portal | V1.0</p>
                </div>
            </div>
            <!-- Right column -->
            <div class="flex flex-col items-center justify-center w-full h-full">
                <div class="w-[380px]">
                    <h2 class="py-5 text-2xl font-bold text-primary">Welcome to University<br> Event Portal</h2>
                    <div class="overflow-y-scroll h-[calc(100vh-300px)]">
                        <!-- User type -->
                        <div class="flex flex-col pt-3">
                            <label for="usertype" class="pb-2 font-semibold">User Type</label>
                            <select name="User Type" id="usertype" class=" text-input" onchange="changeInput(value);">
                                <?php
                                    $usertype_reslut = Database::search("SELECT * FROM `user_role` LIMIT 3 OFFSET 1");
                                    $usertype_count = $usertype_reslut->num_rows;

                                    for($i=1; $i<=$usertype_count; $i++){
                                        $usertype_data = $usertype_reslut->fetch_assoc();
                                        ?>
                                            <option value="<?php echo $usertype_data['role_id']; ?>"><?php echo ucwords($usertype_data['role_name']); ?></option>
                                        <?php
                                    }
                                ?>
                            </select>
                            <!-- UserType Error Message -->
                            <p class="hidden font-semibold text-error" id="userTypeErrorMsg">Error</p>
                        </div>

                        <!-- First Name -->
                        <div class="flex flex-col pt-3">
                            <label for="fname" class="pb-2 font-semibold">First Name</label>
                            <input type="text" placeholder="John" class="text-input" required id="fname" name="First Name" onchange="validateInput(id);">
                            <!--First Name Error Message -->
                            <p class="hidden font-semibold text-error " id="fnameErrorMsg">First name is required!</p>
                        </div>

                        <!--Last Name -->
                        <div class="flex flex-col pt-3">
                            <label for="lname" class="pb-2 font-semibold">Last Name</label>
                            <input type="text" placeholder="Doe" class="text-input" required id="lname" name="last Name" onchange="validateInput(id);">
                            <!--Last Name Error Message -->
                            <p class="hidden font-semibold text-error" id="lnameErrorMsg">Error</p>
                        </div>

                        <!-- Date of Birth -->
                        <div class="flex flex-col pt-3">
                            <label for="dob" class="pb-2 font-semibold">Date of Birth</label>
                            <input type="date" placeholder="S. John" class="text-input" required id="dob" name="Date of Birth" onchange="validateInput(id);">
                            <!--Name Error Message -->
                            <p class="hidden font-semibold text-error" id="dobErrorMsg">Error</p>
                        </div>
                        
                        <!-- Gender -->
                        <p class="pt-3 font-semibold">Gender</p>
                        <div class="flex gap-4 py-3 font-semibold">

                            <?php
                                $gender_result = Database::search("SELECT * FROM `gender`");
                                $gender_count = $gender_result->num_rows;

                                for($i=1; $i<=$gender_count; $i++){
                                    $gender_data = $gender_result->fetch_assoc();
                                    ?>
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="gender" id="gender<?php echo $gender_data['gender_id'];?>" class="accent-primary" <?php echo $gender_data['gender_id'] == 1 ? "checked" : ""?>>
                                            <label for="gender<?php echo $gender_data['gender_id'];?>"><?php echo ucwords($gender_data['gender_name']);?></label>
                                        </div>
                                    <?php
                                }
                            ?>
                        </div>

                        <!-- Email Address -->
                        <div class="flex flex-col pt-3">
                            <label for="regemail" class="pb-2 font-semibold">Email Address</label>
                            <input type="text" placeholder="user@rjt.ac.lk" class="text-input" required id="regemail" name="Email Address" onchange="validateInput(id);">
                            <!-- Email Error Message -->
                            <p class="hidden font-semibold text-error" id="regemailErrorMsg">Error</p>
                        </div>

                        <!-- Faculty -->
                        <div class="flex flex-col pt-3">
                            <label for="faculty" class="pb-2 font-semibold">Faculty</label>
                            <select name="faculty" id="faculty" class="text-input" name="Faculty">
                                <?php
                                    $faculty_result = Database::search("SELECT * FROM `faculty`");
                                    $faculty_count = $faculty_result->num_rows;

                                    for($i=1; $i<=$faculty_count; $i++){
                                        $faculty_data = $faculty_result->fetch_assoc();
                                        ?>
                                            <option value="<?php echo $faculty_data['faculty_id']; ?>"><?php echo ucwords($faculty_data['faculty_name']); ?></option>
                                        <?php
                                    }
                                ?>
                            </select>
                            <!-- Faculty Error Message -->
                            <p class="hidden font-semibold text-error" id="facultyErrorMsg">Error</p>
                        </div>

                        <!-- department -->
                        <div class="flex flex-col pt-3">
                            <label for="department" class="pb-2 font-semibold">Department</label>
                            <select name="department" id="department" class="text-input" name="Department">
                               <?php
                                $departments_result = Database::search("SELECT * FROM `department` WHERE `faculty` = '1'");

                                $department_count = $departments_result->num_rows;

                                for($i=1; $i<=$department_count; $i++){
                                    $department_data = $departments_result->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $department_data['department_id']; ?>"><?php echo ucwords($department_data['department_name']); ?></option>
                                    <?php
                                }
                               ?>
                            </select>
                            <!-- Faculty Error Message -->
                            <p class="hidden font-semibold text-error" id="departmentErrorMsg">Error</p>
                        </div>

                        <!-- Whatsapp Number -->
                        <div class="flex flex-col pt-3">
                            <label for="wanumber" class="pb-2 font-semibold">WhatsApp Number</label>
                            <input type="text" placeholder="+94 77 123 456" class="text-input" required id="wanumber" name="WhatsApp Number" onchange="validateInput(id);">
                            <!--Name Error Message -->
                            <p class="hidden font-semibold text-error" id="wanumberErrorMsg">Error</p>
                        </div>

                    
                        <!-- Password -->
                        <div class="flex flex-col pt-3">
                            <label for="regPassword" class="pb-2 font-semibold">Password</label>
                            <input type="password" placeholder="********" class="text-input" required id="regPassword" name="Password" onchange="validateInput(id);">
                            <!-- Password Error Message -->
                            <p class="hidden font-semibold text-error" id="regPasswordErrorMsg">Error</p>
                        </div>
                    </div>

                    <div class="flex justify-between py-5">
                        <!-- Remember Me -->
                        <div class="flex flex-wrap gap-3">
                            <input type="checkbox" name="rememberMe" id="rememberMe" class="accent-primary">
                            <p class="py-3 text-sm font-semibold">I agree to <a href="./terms-and-conditions.php" class=" underline text-[#F65A11]">University Event Portal Terms<br> & Conditions</a> and <a href="./privacy-policy.php" class=" underline text-[#F65A11]">Privacy Policy</a> </p>
                        </div>
                    </div>

                    <!-- Common Error Msg -->
                    <div class="hidden w-full gap-3 p-3 my-3 font-semibold border rounded cflexbox text-error bg-error/5 text center border-error/10 text-wrap">
                        <img src="./assets/icons/caution_red.png" alt="caution_red.png">
                        <p class="" id="commonErrorMsg">Email address already exists! Please use a diffrent email address</p>
                    </div>

                    <div class="flex w-full items-center justify-center rounded bg-primary text-white h-[45px] gap-3 font-semibold hover:bg-primary/75 cursor-pointer shadow-lg transition-all duration-300 ease-in-out hover:scale-95" type="submit" onclick="registerUser();" id="registerBtn"><span>Register</span> <img src="./assets/icons/signin.png" alt="signin icon"></div>


                    <p class="py-3 font-semibold">Already have an account ? <a href="signin.php" class=" underline text-[#F65A11]">Sign In</a></p>

                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
    <script src="./api/register.js" ></script>
</body>

</html>