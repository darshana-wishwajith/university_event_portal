<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Announcements - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'announcements';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';

    // All announcements, newest first
    $announcement_rs = Database::search("SELECT * FROM `announcement` WHERE `is_draft` = 0 AND `published_at` <= NOW() ORDER BY `published_at` DESC");
    ?>

    <main class="flex-1 w-full px-5 md:px-10 xl:px-[120px] pt-12 pb-16 max-w-[1440px] mx-auto">
        <div class="mb-8">
            <h2 class="text-neutral-900">Announcements</h2>
            <p class="mt-1 text-sm text-neutral-600">Notices from faculties and student bodies. No registration needed.</p>
        </div>

        <?php if ($announcement_rs->num_rows == 0) {
            echo '<div class="card">' . emptyState('No announcements yet', 'Notices from the university will appear here.', null, null, 'megaphone') . '</div>';
        } else { ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php while ($announcement = $announcement_rs->fetch_assoc()) {
                    echo announcementCard($announcement);
                } ?>
            </div>
        <?php } ?>
    </main>

    <?php echo announcementModal(); ?>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
</body>

</html>
