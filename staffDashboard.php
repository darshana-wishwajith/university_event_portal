<?php
    // Staff dashboard (screens 05.01 to 05.04)
    // Each menu item is a separate file, picked with ?page=
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/dashboardLayout.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/invitations.php';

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
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $pages[$page]; ?>

    <script src="script.js"></script>
    <script src="api/dashboard.js"></script>
</body>

</html>
