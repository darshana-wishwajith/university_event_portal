<?php
    // Sponsor overview (screen 06.01)
    $email = $user['email'];

    // Count this sponsor's proposals by status (drafts are not "sent")
    $countQuery = "SELECT COUNT(*) AS `total`, COALESCE(SUM(`amount`), 0) AS `money` FROM `sponsorship`
        INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
        WHERE `user_email` = ? AND `approval_status` ";
    $sentCount = Database::prepared($countQuery . "!= ?", "si", [$email, PROPOSAL_DRAFT])->fetch_assoc()['total'];
    $approved = Database::prepared($countQuery . "= ?", "si", [$email, PROPOSAL_APPROVED])->fetch_assoc();
    $pendingCount = Database::prepared($countQuery . "= ?", "si", [$email, PROPOSAL_PENDING])->fetch_assoc()['total'];

    $proposal_rs = Database::prepared(proposalSelectQuery() . " WHERE `sponsorship`.`user_email` = ?
        ORDER BY `sponsorship_request`.`sponsorship_request_date_time` DESC LIMIT 3", "s", [$email]);

    dashboardStart($menuKey, 'overview', 'Welcome, ' . e($user['organisation'] ?? $user['f_name']), 'Track your proposals and sponsored events');
?>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <?php echo statCard('briefcase', 'Proposals sent', $sentCount); ?>
    <?php echo statCard('check-circle', 'Approved', $approved['total']); ?>
    <?php echo statCard('clock', 'Pending', $pendingCount); ?>
    <?php echo statCard('wallet', 'Total pledged', money($approved['money'])); ?>
</div>

<section class="card overflow-hidden">
    <div class="flex items-center justify-between gap-3 px-6 py-5">
        <h4 class="text-neutral-900">Recent proposals</h4>
        <a href="<?php echo dashboardLink('newProposal'); ?>" class="btn btn-sm btn-primary"><?php echo icon('plus', 'w-4 h-4'); ?> New proposal</a>
    </div>
    <?php if ($proposal_rs->num_rows == 0) {
        echo emptyState('No proposals yet', 'Find an event that needs sponsors and send your first proposal.', 'See opportunities', "window.location='" . dashboardLink('opportunities') . "'", 'briefcase');
    } else {
        echo proposalTable($proposal_rs, dashboardLink('proposal', 'id='));
    } ?>
</section>

<?php dashboardEnd(); ?>
