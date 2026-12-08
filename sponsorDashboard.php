<?php
    // Sponsor dashboard (screens 06.01 to 06.06)
    // Each menu item is a separate file, picked with ?page=
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/dashboardLayout.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/sponsorships.php';

    $user = requireRole(['sponsor']);

    // The pages this dashboard has: page name => file
    $pages = [
        'overview' => 'sponsorDashboardPages/overview.php',
        'opportunities' => 'sponsorDashboardPages/opportunities.php',
        'proposals' => 'sponsorDashboardPages/proposals.php',
        'newProposal' => 'sponsorDashboardPages/proposalForm.php',
        'proposal' => 'sponsorDashboardPages/proposalDetail.php',
        'messages' => 'sponsorDashboardPages/messages.php',
        'profile' => 'dashboardPages/profile.php',
        'settings' => 'dashboardPages/settings.php',
    ];

    // Unknown page names show the overview
    $page = $_GET['page'] ?? 'overview';
    if (!isset($pages[$page])) {
        $page = 'overview';
    }
    $menuKey = 'sponsor';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sponsor Dashboard - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . $pages[$page]; ?>

    <script src="script.js"></script>
    <script src="api/dashboard.js"></script>
</body>

</html>
