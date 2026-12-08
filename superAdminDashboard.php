<?php
    // Super admin dashboard (screens 08.01 to 08.07)
    // Users, admins and the activity log have their own pages here.
    // Events, feedback, sponsorships and gallery reuse the admin pages, but show every event.
    include __DIR__ . '/' . 'database/DBConnection.php';
    include __DIR__ . '/' . 'include/dashboardLayout.php';
    include __DIR__ . '/' . 'include/adminTools.php';
    include __DIR__ . '/' . 'include/sponsorships.php';

    $user = requireRole(['super admin']);

    // The pages this dashboard has: page name => file
    $pages = [
        'overview' => 'superAdminDashboardPages/overview.php',
        'users' => 'superAdminDashboardPages/users.php',
        'admins' => 'superAdminDashboardPages/admins.php',
        'activity' => 'superAdminDashboardPages/activity.php',
        'events' => 'adminDashboardPages/events.php',
        'eventForm' => 'adminDashboardPages/eventForm.php',
        'event' => 'adminDashboardPages/eventOverview.php',
        'participants' => 'adminDashboardPages/participants.php',
        'feedback' => 'adminDashboardPages/feedback.php',
        'sponsorships' => 'adminDashboardPages/sponsorships.php',
        'gallery' => 'adminDashboardPages/gallery.php',
        'settings' => 'dashboardPages/settings.php',
    ];

    // Unknown page names show the overview
    $page = $_GET['page'] ?? 'overview';
    if (!isset($pages[$page])) {
        $page = 'overview';
    }
    $menuKey = 'superadmin';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Super Admin Dashboard - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include __DIR__ . '/' . 'include/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/' . $pages[$page]; ?>

    <script src="<?php echo assetUrl('script.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/dashboard.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/admin.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/superAdmin.js'); ?>"></script>
</body>

</html>
