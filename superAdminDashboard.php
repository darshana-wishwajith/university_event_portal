<?php
    // Super admin dashboard (screens 08.01 to 08.07)
    // Users, admins and the activity log have their own pages here.
    // Events, feedback, sponsorships and gallery reuse the admin pages, but show every event.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/dashboardLayout.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/sponsorships.php';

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
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $pages[$page]; ?>

    <script src="script.js"></script>
    <script src="api/dashboard.js"></script>
    <script src="api/admin.js"></script>
    <script src="api/superAdmin.js"></script>
</body>

</html>
