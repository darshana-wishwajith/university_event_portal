<?php
    // Staff dashboard (screens 05.01 to 05.04)
    // Each menu item is a separate file, picked with ?page=
    include __DIR__ . '/' . 'database/DBConnection.php';
    include __DIR__ . '/' . 'include/dashboardLayout.php';
    include __DIR__ . '/' . 'include/invitations.php';

    $user = requireRole(['staff member']);

    // The pages this dashboard has: page name => file
    $pages = [
        'overview' => 'staffDashboardPages/overview.php',
        'invitations' => 'staffDashboardPages/invitations.php',
        'schedule' => 'staffDashboardPages/schedule.php',
        'notifications' => 'dashboardPages/notifications.php',
        'profile' => 'dashboardPages/profile.php',
        'settings' => 'dashboardPages/settings.php',
    ];

    // Unknown page names show the overview
    $page = $_GET['page'] ?? 'overview';
    if (!isset($pages[$page])) {
        $page = 'overview';
    }
    $menuKey = 'staff';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include __DIR__ . '/' . 'include/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/' . $pages[$page]; ?>

    <script src="<?php echo assetUrl('script.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/dashboard.js'); ?>"></script>
</body>

</html>
