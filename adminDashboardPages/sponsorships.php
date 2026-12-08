<?php
    // Manage sponsorships (screens 07.11 list and 07.12 review popup)
    $eventIds = idList(managedEventIds($user));
    $search = trim($_GET['q'] ?? '');
    $eventFilter = (int)($_GET['event'] ?? 0);

    // Tab name => approval_status id
    $tabStatus = ['pending' => PROPOSAL_PENDING, 'approved' => PROPOSAL_APPROVED, 'rejected' => PROPOSAL_REJECTED, 'withdrawn' => PROPOSAL_WITHDRAWN];
    $tab = $_GET['tab'] ?? 'pending';
    if (!isset($tabStatus[$tab])) {
        $tab = 'pending';
    }

    $counts = [];
    foreach ($tabStatus as $tabName => $status) {
        $counts[$tabName] = Database::prepared("SELECT COUNT(*) AS `total` FROM `sponsorship`
            INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
            WHERE `event_event_id` IN $eventIds AND `approval_status` = ?", "i", [$status])->fetch_assoc()['total'];
    }

    // Build the WHERE part step by step
    $where = " WHERE `event`.`event_id` IN $eventIds AND `sponsorship_request`.`approval_status` = ?";
    $types = "i";
    $values = [$tabStatus[$tab]];
    if ($eventFilter > 0) {
        $where .= " AND `event`.`event_id` = ?";
        $types .= "i";
        $values[] = $eventFilter;
    }
    if ($search != '') {
        $where .= " AND (`user`.`organisation` LIKE ? OR `user`.`f_name` LIKE ? OR `user`.`email` LIKE ?)";
        $types .= "sss";
        array_push($values, '%' . $search . '%', '%' . $search . '%', '%' . $search . '%');
    }
    $proposal_rs = Database::prepared(proposalSelectQuery('admin') . $where . " ORDER BY `sponsorship_request_date_time` DESC", $types, $values);

    // ?id= opens the review popup for one proposal
    $open = null;
    if (isset($_GET['id'])) {
        $open = findProposal((int)$_GET['id'], 'admin');
        if ($open != null && (!canManageEvent($user, $open['event_id']) || $open['approval_status'] == PROPOSAL_DRAFT)) {
            $open = null;
        }
    }

    dashboardStart($menuKey, 'sponsorships', 'Sponsorships', $counts['pending'] . ' request' . ($counts['pending'] == 1 ? '' : 's') . ' waiting');
    $listLink = dashboardLink('sponsorships', 'tab=' . $tab . '&event=' . $eventFilter . '&q=' . urlencode($search));
?>

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <?php echo tabsBar([
        ['pending', 'Pending', $counts['pending']],
        ['approved', 'Approved', $counts['approved']],
        ['rejected', 'Rejected', $counts['rejected']],
        ['withdrawn', 'Withdrawn', $counts['withdrawn']],
    ], $tab, dashboardLink('sponsorships', 'event=' . $eventFilter)); ?>
    <form method="get" class="flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="page" value="sponsorships">
        <input type="hidden" name="tab" value="<?php echo $tab; ?>">
        <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
            <label for="q" class="sr-only">Search sponsors</label>
            <input type="search" id="q" name="q" class="input pl-10" placeholder="Search sponsors" value="<?php echo e($search); ?>">
        </div>
        <label for="event" class="sr-only">Event</label>
        <select id="event" name="event" class="input sm:w-56" onchange="this.form.submit();"><?php echo eventOptions($user, $eventFilter); ?></select>
    </form>
</div>

<section class="card overflow-hidden">
    <div class="px-6 py-5"><h4 class="text-neutral-900">Sponsorship requests</h4></div>
    <?php if ($proposal_rs->num_rows == 0) {
        echo emptyState('Nothing here', 'Sponsorship requests that match will show up in this list.', null, null, 'briefcase');
    } else {
        echo proposalTable($proposal_rs, $listLink . '&id=', true);
    } ?>
</section>

<?php if ($open != null) {
    $event = Database::prepared(eventSelectQuery() . " WHERE `event`.`event_id` = ?", "i", [$open['event_id']])->fetch_assoc();
    $isPending = $open['approval_status'] == PROPOSAL_PENDING; ?>
    <!-- Review popup (07.12). It is open straight away because the page was loaded with ?id= -->
    <div id="sponsorModal" data-modal class="flex fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) window.location='<?php echo e($listLink); ?>';">
        <div class="flex flex-col gap-5 w-full max-w-[620px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-neutral-900"><?php echo e(sponsorName($open)); ?> &middot; <?php echo e(money($open['amount'])); ?></h3>
                    <p class="text-xs text-neutral-500">For <?php echo e($open['event_name']); ?> &middot; submitted <?php echo date('j M Y', strtotime($open['sponsorship_request_date_time'])); ?></p>
                </div>
                <a href="<?php echo e($listLink); ?>" class="icon-btn" aria-label="Close"><?php echo icon('x', 'w-5 h-5'); ?></a>
            </div>

            <div class="flex items-center gap-3">
                <span class="flex items-center justify-center w-10 h-10 shrink-0 rounded-full bg-primary-100 text-primary-700 text-sm font-bold"><?php echo e(initials(sponsorName($open))); ?></span>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-neutral-900"><?php echo e($open['f_name'] . ' ' . $open['l_name']); ?></p>
                    <p class="text-xs text-neutral-500"><?php echo e($open['user_email']); ?></p>
                </div>
                <?php echo badge($open['status']); ?>
            </div>

            <dl class="flex flex-col gap-3 p-4 rounded-xl bg-neutral-50 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-neutral-500 shrink-0">Type</dt><dd class="font-semibold text-neutral-900 text-right"><?php echo e($open['sponsorship_type']); ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-neutral-500 shrink-0">Offer</dt><dd class="text-neutral-900 text-right whitespace-pre-line"><?php echo e($open['sponsorship_request_desc']); ?></dd></div>
                <?php if ($open['return_request']) { ?>
                    <div class="flex justify-between gap-4"><dt class="text-neutral-500 shrink-0">Asks for</dt><dd class="text-neutral-900 text-right whitespace-pre-line"><?php echo e($open['return_request']); ?></dd></div>
                <?php } ?>
                <?php if ($open['attachment_path']) { ?>
                    <div class="flex justify-between gap-4"><dt class="text-neutral-500 shrink-0">Attachment</dt><dd><a href="<?php echo e($open['attachment_path']); ?>" target="_blank" class="font-semibold text-primary-700 hover:underline">Open file</a></dd></div>
                <?php } ?>
            </dl>

            <?php if ($event['budget_goal'] != null) {
                echo budgetProgress($event['sponsored_amount'], $event['budget_goal'], $event['sponsor_count']);
            } ?>

            <?php if ($isPending) { ?>
                <div>
                    <label for="decisionNote" class="field-label">Note to sponsor</label>
                    <textarea id="decisionNote" class="input min-h-[80px]" maxlength="500" placeholder="For example: Approved by the events committee."></textarea>
                    <p class="field-error hidden" id="decisionNoteError"></p>
                </div>
            <?php } else if ($open['admin_note']) { ?>
                <div class="p-4 rounded-xl bg-neutral-50 text-sm">
                    <p class="font-semibold text-neutral-900">Note to sponsor</p>
                    <p class="text-neutral-700"><?php echo e($open['admin_note']); ?></p>
                </div>
            <?php } ?>

            <div class="flex flex-wrap justify-end gap-3">
                <!-- Only the admin dashboard has a Messages page -->
                <?php if ($menuKey == 'admin') { ?>
                    <a href="<?php echo dashboardLink('messages', 'id=' . $open['sponsorship_id']); ?>" class="btn btn-outline"><?php echo icon('message', 'w-[18px] h-[18px]'); ?> Message sponsor</a>
                <?php } ?>
                <?php if ($isPending) { ?>
                    <button class="btn btn-danger" onclick="decideSponsorship(<?php echo (int)$open['sponsorship_id']; ?>, 'reject', this);"><?php echo icon('x', 'w-[18px] h-[18px]'); ?> Reject</button>
                    <button class="btn btn-success" onclick="decideSponsorship(<?php echo (int)$open['sponsorship_id']; ?>, 'approve', this);"><?php echo icon('check', 'w-[18px] h-[18px]'); ?> Approve</button>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>

<?php dashboardEnd(); ?>
