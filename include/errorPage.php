<?php
    // Shared layout for the 404 and 403 pages.
    // Set $errorCode (404 or 403) before including this file.
    if ($errorCode == 404) {
        http_response_code(404);
        $errorTitle = "We couldn't find that page";
        $errorText = "The event may have ended or the link is wrong. Try searching or go back home.";
    } else {
        http_response_code(403);
        $errorTitle = "You don't have access to this page";
        $errorText = "This area is for a different role. Sign in with the right account or go back home.";
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $errorCode; ?> - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php'; ?>

    <main class="flex-1 flex flex-col items-center justify-center gap-5 px-5 py-16 text-center">
        <?php if ($errorCode == 404) { ?>
            <img src="<?php echo BASE_URL; ?>assets/Illustrations/404.svg" alt="" class="w-[300px] max-w-full">
        <?php } else { ?>
            <span class="flex items-center justify-center w-[120px] h-[120px] rounded-full bg-primary-50 text-primary-700"><?php echo icon('lock', 'w-[52px] h-[52px]'); ?></span>
        <?php } ?>

        <h2 class="text-neutral-900"><?php echo $errorTitle; ?></h2>
        <p class="text-base text-neutral-600 max-w-[480px]"><?php echo $errorText; ?></p>

        <div class="flex flex-wrap justify-center gap-3 mt-2">
            <?php if ($errorCode == 404) { ?>
                <a href="<?php echo BASE_URL; ?>events.php" class="btn btn-outline"><?php echo icon('search', 'w-[18px] h-[18px]'); ?> Browse events</a>
            <?php } else { ?>
                <a href="<?php echo BASE_URL; ?>logout.php?logout=true&redirect=signin" class="btn btn-outline"><?php echo icon('log-out', 'w-[18px] h-[18px]'); ?> Sign in again</a>
            <?php } ?>
            <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-primary"><?php echo icon('home', 'w-[18px] h-[18px]'); ?> Back to home</a>
        </div>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>script.js"></script>
</body>

</html>
