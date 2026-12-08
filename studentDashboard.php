<?php
    // Student dashboard (screens 04.01 to 04.11). Also used by external users.
    // Each menu item is a separate file in studentDashboardPages, picked with ?page=
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/dashboardLayout.php';

    $user = requireRole(['internal student', 'external user']);

    // The pages this dashboard has: page name => file
    $pages = [
        'overview' => 'studentDashboardPages/overview.php',
        'events' => 'studentDashboardPages/myEvents.php',
        'tickets' => 'studentDashboardPages/myTickets.php',
        'feedback' => 'studentDashboardPages/myFeedback.php',
        'notifications' => 'dashboardPages/notifications.php',
        'profile' => 'dashboardPages/profile.php',
        'settings' => 'dashboardPages/settings.php',
    ];

    // Unknown page names show the overview
    $page = $_GET['page'] ?? 'overview';
    if (!isset($pages[$page])) {
        $page = 'overview';
    }
    $menuKey = 'student';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $pages[$page]; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="script.js"></script>
    <script src="api/dashboard.js"></script>
</body>

</html>
