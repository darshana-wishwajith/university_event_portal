<?php
// Only open this page after the code was verified
include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';
if (!isset($_SESSION['otp_verified'])) {
    header('Location: forgotPassword.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reset Password - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php'; ?>
</head>

<body>
    <?php authLayoutStart('signin', 'recover'); ?>

    <?php echo formHead('Set a new password', 'Your new password must be different from the old one.'); ?>

    <?php echo formAlert(); ?>

    <?php echo passwordField('newPW', 'New password', 'Enter a new password', 'At least 8 characters with a number and a symbol.', true); ?>
    <?php echo passwordField('confirmPW', 'Confirm password', 'Type the password again'); ?>

    <button class="btn btn-primary w-full" id="changePasswordBtn" onclick="resetPassword();">Reset password</button>

    <?php authLayoutEnd(); ?>

    <!-- Shown after the password was changed -->
    <div id="passwordUpdated" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4">
        <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
            <span class="flex items-center justify-center w-14 h-14 rounded-full bg-success-50 text-success-600"><?php echo icon('check-circle', 'w-[26px] h-[26px]'); ?></span>
            <h3 class="text-neutral-900">Password updated</h3>
            <p class="text-sm text-neutral-600">Your password was changed. Sign in with your new password to continue.</p>
            <a href="signin.php?reset=1" class="btn btn-primary w-full">Back to sign in</a>
        </div>
    </div>

    <script src="script.js"></script>
    <script src="api/passwordReset.js"></script>
</body>

</html>
