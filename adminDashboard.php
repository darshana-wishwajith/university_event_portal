<?php
    // Admin dashboard (screens 07.01 to 07.17)
    // Each menu item is a separate file, picked with ?page=
    include __DIR__ . '/' . 'database/DBConnection.php';
    include __DIR__ . '/' . 'include/dashboardLayout.php';
    include __DIR__ . '/' . 'include/adminTools.php';
    include __DIR__ . '/' . 'include/sponsorships.php';

    $user = requireRole(['admin']);

    // The pages this dashboard has: page name => file
    $pages = [
        'overview' => 'adminDashboardPages/overview.php',
        'events' => 'adminDashboardPages/events.php',
        'eventForm' => 'adminDashboardPages/eventForm.php',
        'event' => 'adminDashboardPages/eventOverview.php',
        'participants' => 'adminDashboardPages/participants.php',
        'feedback' => 'adminDashboardPages/feedback.php',
        'sponsorships' => 'adminDashboardPages/sponsorships.php',
        'messages' => 'adminDashboardPages/messages.php',
        'gallery' => 'adminDashboardPages/gallery.php',
        'announcements' => 'adminDashboardPages/announcements.php',
        'settings' => 'dashboardPages/settings.php',
    ];

    // Unknown page names show the overview
    $page = $_GET['page'] ?? 'overview';
    if (!isset($pages[$page])) {
        $page = 'overview';
    }
    $menuKey = 'admin';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include __DIR__ . '/' . 'include/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/' . $pages[$page]; ?>

    <script src="<?php echo assetUrl('script.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/dashboard.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/admin.js'); ?>"></script>
</body>

</html>
