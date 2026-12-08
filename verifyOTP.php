<?php
// The email is saved in the session when the reset code is sent.
// Without it there is nothing to verify, so go back to the first step.
include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';
if (!isset($_SESSION['otp_email'])) {
    header('Location: forgotPassword.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Verify Code - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php'; ?>
</head>

<body>
    <?php authLayoutStart('signin', 'recover'); ?>

    <?php echo formHead('Check your email', 'Enter the 6-digit code we sent to <span class="font-semibold text-neutral-800">' . e($_SESSION['otp_email']) . '</span>'); ?>

    <?php echo formAlert(); ?>

    <!-- 6 boxes, one digit in each -->
    <div class="flex justify-between gap-2">
        <?php for ($i = 1; $i <= 6; $i++) { ?>
            <input type="text" id="otp<?php echo $i; ?>" class="otp-box w-[58px] h-16 rounded-xl border border-neutral-200 bg-white text-center text-2xl font-bold text-neutral-900 outline-none focus:border-2 focus:border-primary-600" maxlength="1" inputmode="numeric" autocomplete="one-time-code">
        <?php } ?>
    </div>

    <button class="btn btn-primary w-full" id="verifyOTPBtn" onclick="verifyCode();">Verify code</button>

    <p class="text-sm text-neutral-500">Didn't get it?
        <button class="font-semibold text-primary-700 hover:underline disabled:text-neutral-400 disabled:no-underline disabled:cursor-not-allowed cursor-pointer" id="resendBtn" onclick="resendCode();">Resend code</button>
    </p>

    <a href="forgotPassword.php" class="flex items-center gap-1.5 text-sm font-semibold text-primary-700 hover:underline"><?php echo icon('chevron-left', 'w-4 h-4'); ?> Use another email</a>

    <?php authLayoutEnd(); ?>

    <script src="script.js"></script>
    <script src="api/passwordReset.js"></script>
    <script>
        setUpCodeBoxes();
        startResendTimer(45);
    </script>
</body>

</html>
