<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Account status - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php'; ?>
</head>

<body>
    <?php
    // state = pending (new sponsor waiting for an admin) or deactivated (blocked by an admin)
    $state = $_GET['state'] ?? 'pending';

    authLayoutStart('register', 'register');
    ?>

    <?php if ($state == 'deactivated') { ?>
        <span class="flex items-center justify-center w-16 h-16 rounded-full bg-danger-50 text-danger-700"><?php echo icon('lock', 'w-[30px] h-[30px]'); ?></span>
        <?php echo formHead('Your account is deactivated', 'An admin has turned off this account, so you can\'t sign in right now.'); ?>
        <?php echo formAlert('statusAlert', 'warning', 'Think this is a mistake?', 'Contact uep-support@tec.rjt.ac.lk and we\'ll look into it.', false); ?>
    <?php } else { ?>
        <span class="flex items-center justify-center w-16 h-16 rounded-full bg-warning-50 text-warning-700"><?php echo icon('clock', 'w-[30px] h-[30px]'); ?></span>
        <?php echo formHead('Your account is awaiting approval', 'An admin usually reviews new sponsor accounts within 2 working days. We\'ll email you when it\'s ready.'); ?>
        <?php echo formAlert('statusAlert', 'warning', 'Account deactivated?', 'If an admin deactivated your account, contact uep-support@tec.rjt.ac.lk.', false); ?>
    <?php } ?>

    <div class="grid grid-cols-2 gap-3">
        <a href="mailto:uep-support@tec.rjt.ac.lk" class="btn btn-outline"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?> Contact support</a>
        <a href="index.php" class="btn btn-primary">Back to home</a>
    </div>

    <?php authLayoutEnd(); ?>
</body>

</html>
