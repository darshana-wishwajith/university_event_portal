<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Forgot Password - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php'; ?>
</head>

<body>
    <?php authLayoutStart('signin', 'recover'); ?>

    <?php echo formHead('Forgot your password?', 'Enter the email you signed up with and we\'ll send you a reset code.'); ?>

    <?php echo formAlert(); ?>

    <div>
        <label for="forgotPWEmail" class="field-label">Email address</label>
        <div class="relative">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?></span>
            <input type="email" id="forgotPWEmail" class="input pl-10" placeholder="you@tec.rjt.ac.lk" autofocus>
        </div>
        <p class="field-error hidden" id="forgotPWEmailError"></p>
    </div>

    <button class="btn btn-primary w-full" id="sendCodeBtn" onclick="sendResetCode();">Send reset code</button>

    <a href="signin.php" class="flex items-center gap-1.5 text-sm font-semibold text-primary-700 hover:underline"><?php echo icon('chevron-left', 'w-4 h-4'); ?> Back to sign in</a>

    <?php authLayoutEnd(); ?>

    <script src="script.js"></script>
    <script src="api/passwordReset.js"></script>
</body>

</html>
