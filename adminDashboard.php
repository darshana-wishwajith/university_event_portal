<?php
    // Admin dashboard (screens 07.01 to 07.17)
    // Each menu item is a separate file, picked with ?page=
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/dashboardLayout.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/sponsorships.php';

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
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $pages[$page]; ?>

    <script src="script.js"></script>
    <script src="api/dashboard.js"></script>
    <script src="api/admin.js"></script>
</body>

</html>
