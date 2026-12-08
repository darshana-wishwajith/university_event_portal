<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - University Event Portal</title>
  <!-- TailwindCSS CDN & Customizations -->
  <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php' ?>
</head>

<body>
  <div class="container mx-auto">
    <div class="flex items-center w-full h-screen columns-1 md:columns-2">
      <!-- left column -->
      <div class="h-full md:w-full lg:p-[50px] py-[50px] ">
        <div class="flex-col items-center justify-center hidden h-full gap-10 rounded md:flex bg-primary/10">
          <h2 class="font-bold text-center text-primary">Sign In</h2>
          <img src="./assets/Illustrations/signin.svg" alt="Sign In Ilustration" class="w-[50%]">
        </div>
      </div>
      <!-- Right column -->
      <div class="flex flex-col items-center justify-center w-full h-full">
        <div>
          <a href="./index.php"><img src="./assets/logo.png" alt="UEP logo" class="!w-[150px] pb-4 z-50"></a>
          <h3 class="text-primary">Welcome Back!</h3>
          <p class="pb-4 font-semibold text-secondary">Please enter your details to login</p>
          <!-- User roles -->
          <div class="grid grid-cols-3 gap-2 py-2 font-semibold">
            <div>
              <input type="radio" name="userRole" id="userRoleStudent" checked class="accent-primary">
              <label for="userRoleStudent">Student</label>
            </div>

            <div>
              <input type="radio" name="userRole" id="userRoleExUser" class="accent-primary">
              <label for="userRoleExUser">External User</label>
            </div>

            <div>
              <input type="radio" name="userRole" id="userRolestaff" class="accent-primary">
              <label for="userRolestaff">Staff</label>
            </div>

            <div>
              <input type="radio" name="userRole" id="userRoleSponsor" class="accent-primary">
              <label for="userRoleSponsor">Sponsor</label>
            </div>

            <div>
              <input type="radio" name="userRole" id="userRoleAdmin" class="accent-primary">
              <label for="userRoleAdmin">Admin</label>
            </div>

            <div>
              <input type="radio" name="userRole" id="userRoleSuperAdmin" class="accent-primary">
              <label for="userRoleSuperAdmin">Super Admin</label>
            </div>
          </div>

          <!-- Email Address -->
          <div class="flex flex-col pt-3">
            <label for="loginEmail" class="pb-2 font-semibold">Email Address</label>
            <input type="text" placeholder="user@rjt.ac.lk" class="text-input" required id="loginEmail" value="<?php echo isset($_COOKIE['un']) ? $_COOKIE['un'] : "" ?>">
            <!-- Email Error Message -->
            <p class="hidden font-semibold text-red-500" id="emailErrorMsg">Error</p>
          </div>
          <!-- Password -->
          <div class="flex flex-col pt-3">
            <label for="loginPassword" class="pb-2 font-semibold">Password</label>
            <input type="password" placeholder="********" class="text-input" required id="loginPassword" value="<?php echo isset($_COOKIE['pw']) ? $_COOKIE['pw'] : "" ?>">
            <!-- Password Error Message -->
            <p class="hidden font-semibold text-red-500" id="passwordErrorMsg">Error</p>
          </div>

          <div class="flex justify-between py-5">
            <!-- Remember Me -->
            <div>
              <input type="checkbox" name="rememberMe" id="rememberMe" class="accent-primary">
              <label for="rememberMe" class="font-semibold">Remember Me</label>
            </div>

            <!-- Fogot Password -->
            <div>
              <a href="./forgotPassword.php" class="font-semibold underline text-primary">Forgot Password ?</a>
            </div>
          </div>

          <!-- Common Error Msg -->
          <p class="hidden pb-3 font-semibold text-red-500" id="commonErrorMsg">Error</p>

          <button class="primary-btn" type="submit" onclick="signIn()" id="signinBtn"><span>Sign In</span> <img src="./assets/icons/signin.png" alt="signin icon"></button>

          <p class="py-3 font-semibold">Don’t you have an account ? <a href="register.php" class=" underline text-[#F65A11]">Register</a></p>

          <!-- Copyright statement -->
          <p class="text-[10px] pt-5 text-secondary text-start">&copy; 2025 All Rights Reserved | University Event Portal | V1.0</p>

        </div>
      </div>
    </div>
  </div>
  <script src="./api/signin.js"></script>
</body>

</html>