<?php
    // My proposals (screen 06.04)
    $email = $user['email'];

    // Tab name => approval_status id (0 = every proposal)
    $tabStatus = ['all' => 0, 'pending' => PROPOSAL_PENDING, 'approved' => PROPOSAL_APPROVED, 'rejected' => PROPOSAL_REJECTED, 'drafts' => PROPOSAL_DRAFT];
    $tab = $_GET['tab'] ?? 'all';
    if (!isset($tabStatus[$tab])) {
        $tab = 'all';
    }

    // How many proposals each tab has
    $counts = [];
    foreach ($tabStatus as $tabName => $status) {
        $countQuery = "SELECT COUNT(*) AS `total` FROM `sponsorship`
            INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
            WHERE `user_email` = ?";
        if ($status == 0) {
            $counts[$tabName] = Database::prepared($countQuery, "s", [$email])->fetch_assoc()['total'];
        } else {
            $counts[$tabName] = Database::prepared($countQuery . " AND `approval_status` = ?", "si", [$email, $status])->fetch_assoc()['total'];
        }
    }

    $query = proposalSelectQuery() . " WHERE `sponsorship`.`user_email` = ?";
    if ($tabStatus[$tab] == 0) {
        $proposal_rs = Database::prepared($query . " ORDER BY `sponsorship_request_date_time` DESC", "s", [$email]);
    } else {
        $proposal_rs = Database::prepared($query . " AND `sponsorship_request`.`approval_status` = ? ORDER BY `sponsorship_request_date_time` DESC", "si", [$email, $tabStatus[$tab]]);
    }

    dashboardStart($menuKey, 'proposals', 'My proposals', 'All sponsorship requests you sent');
?>

<?php echo tabsBar([
    ['all', 'All', $counts['all']],
    ['pending', 'Pending', $counts['pending']],
    ['approved', 'Approved', $counts['approved']],
    ['rejected', 'Rejected', $counts['rejected']],
    ['drafts', 'Drafts', $counts['drafts']],
], $tab, dashboardLink('proposals')); ?>

<section class="card overflow-hidden">
    <div class="flex items-center justify-between gap-3 px-6 py-5">
        <div>
            <h4 class="text-neutral-900">Proposals</h4>
            <p class="text-xs text-neutral-500">Showing <?php echo $proposal_rs->num_rows; ?> of <?php echo $counts['all']; ?></p>
        </div>
        <a href="<?php echo dashboardLink('newProposal'); ?>" class="btn btn-sm btn-primary"><?php echo icon('plus', 'w-4 h-4'); ?> New proposal</a>
    </div>
    <?php if ($proposal_rs->num_rows == 0) {
        echo emptyState('Nothing here', 'You have no proposals in this list.', null, null, 'briefcase');
    } else {
        echo proposalTable($proposal_rs, dashboardLink('proposal', 'id='));
    } ?>
</section>

<?php dashboardEnd(); ?>
