<?php
// Already signed in: go straight to the dashboard
include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';
if (currentUser() != null) {
  header('Location: ' . dashboardFor(currentUser()['role_name']));
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Sign In - University Event Portal</title>
  <!-- TailwindCSS CDN & Customizations -->
  <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
  <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php'; ?>
</head>

<body>
  <?php
  // Page to open after signing in (for example eventReview.php?id=3)
  $redirect = $_GET['redirect'] ?? '';

  authLayoutStart('signin', 'signin');
  ?>

  <?php echo formHead('Welcome back', 'Sign in with your university or registered email.'); ?>

  <?php
  // Messages from other pages
  if (isset($_GET['registered'])) {
    echo formAlert('infoAlert', 'success', 'Account created', 'You can sign in with your new account now.', false);
  } else if (isset($_GET['reset'])) {
    echo formAlert('infoAlert', 'success', 'Password updated', 'Sign in with your new password to continue.', false);
  }
  ?>

  <!-- Shown when the email or password is wrong -->
  <?php echo formAlert(); ?>

  <!-- Email -->
  <div>
    <label for="loginEmail" class="field-label">Email address</label>
    <div class="relative">
      <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?></span>
      <input type="email" id="loginEmail" class="input pl-10" placeholder="you@tec.rjt.ac.lk" value="<?php echo e($_COOKIE['un'] ?? ''); ?>">
    </div>
    <p class="field-error hidden" id="loginEmailError"></p>
  </div>

  <!-- Password -->
  <?php echo passwordField('loginPassword', 'Password'); ?>

  <div class="flex items-center justify-between gap-3">
    <label class="flex items-center gap-2 text-sm text-neutral-700 cursor-pointer">
      <input type="checkbox" id="rememberMe" class="w-4 h-4 accent-primary-600" <?php echo isset($_COOKIE['un']) ? 'checked' : ''; ?>> Remember me
    </label>
    <a href="forgotPassword.php" class="text-sm font-semibold text-primary-700 hover:underline">Forgot password?</a>
  </div>

  <button class="btn btn-primary w-full" id="signinBtn" onclick="signIn();">Sign in</button>

  <p class="text-sm text-neutral-500">New here? <a href="register.php" class="font-semibold text-primary-700 hover:underline">Create an account</a></p>

  <!-- Keep the redirect page for the JavaScript -->
  <input type="hidden" id="redirectPage" value="<?php echo e($redirect); ?>">

  <?php authLayoutEnd(); ?>

  <script src="script.js"></script>
  <script src="api/signin.js"></script>
</body>

</html>
