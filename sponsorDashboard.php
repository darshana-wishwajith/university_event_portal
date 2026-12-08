<?php
    // Sponsor dashboard (screens 06.01 to 06.06)
    // Each menu item is a separate file, picked with ?page=
    include __DIR__ . '/' . 'database/DBConnection.php';
    include __DIR__ . '/' . 'include/dashboardLayout.php';
    include __DIR__ . '/' . 'include/sponsorships.php';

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
    <?php include __DIR__ . '/' . 'include/head.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/' . $pages[$page]; ?>

    <script src="<?php echo assetUrl('script.js'); ?>"></script>
    <script src="<?php echo assetUrl('api/dashboard.js'); ?>"></script>
</body>

</html>
