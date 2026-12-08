<?php
    // One event for the admin (screen 07.05): numbers, sponsors, invited staff and the invite popup
    $eventId = (int)($_GET['id'] ?? 0);
    $event = null;
    if (canManageEvent($user, $eventId)) {
        $event = Database::prepared(eventSelectQuery() . " WHERE `event`.`event_id` = ?", "i", [$eventId])->fetch_assoc();
    }
    if ($event == null) {
        dashboardStart($menuKey, 'events', 'Event not found');
        echo '<div class="card">' . emptyState('Event not found', 'It may have been deleted, or it is managed by another admin.', 'Back to events', "window.location='" . dashboardLink('events') . "'", 'calendar') . '</div>';
        dashboardEnd();
        return; // stop this page here
    }

    $revenue = Database::prepared("SELECT COALESCE(SUM(`ticket_price`), 0) AS `total` FROM `payment` WHERE `event_id` = ? AND `status` = 'paid'", "i", [$eventId])->fetch_assoc()['total'];
    $checkedIn = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` WHERE `event_event_id` = ? AND `status` = 'registered' AND `checked_in` = 1", "i", [$eventId])->fetch_assoc()['total'];
    $feedbackCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_feedback` WHERE `event` = ?", "i", [$eventId])->fetch_assoc()['total'];

    $sponsor_rs = Database::prepared(proposalSelectQuery('admin') . " WHERE `event`.`event_id` = ? AND `sponsorship_request`.`approval_status` != ?
        ORDER BY `sponsorship_request_date_time` DESC", "ii", [$eventId, PROPOSAL_DRAFT]);
    $invitation_rs = Database::prepared("SELECT `staff_invitation`.*, `user`.`f_name`, `user`.`l_name` FROM `staff_invitation`
        INNER JOIN `user` ON `staff_invitation`.`staff_email` = `user`.`email`
        WHERE `event_id` = ? ORDER BY `invited_at` DESC", "i", [$eventId]);

    $capacityText = $event['capacity'] ? $event['registered_count'] . ' / ' . $event['capacity'] : $event['registered_count'];
    dashboardStart($menuKey, 'events', e($event['event_name']), e(niceDate($event['event_date'])) . ' &middot; ' . e($event['event_venue']) . ($event['is_published'] ? '' : ' &middot; Draft'));
?>

<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <!-- These tabs open the other admin pages, filtered to this event -->
    <div class="flex gap-6 border-b border-neutral-200 overflow-x-auto overflow-y-hidden text-sm">
        <span class="pt-2.5 pb-2.5 px-1 -mb-px border-b-2 border-primary-500 font-semibold text-primary-700">Overview</span>
        <a href="<?php echo dashboardLink('participants', 'event=' . $eventId); ?>" class="flex items-center gap-2 pt-2.5 pb-2.5 px-1 font-medium text-neutral-500 hover:text-neutral-800">Participants <span class="px-2 py-px rounded-full text-xs bg-neutral-100"><?php echo $event['registered_count']; ?></span></a>
        <a href="<?php echo dashboardLink('sponsorships', 'event=' . $eventId . '&tab=approved'); ?>" class="flex items-center gap-2 pt-2.5 pb-2.5 px-1 font-medium text-neutral-500 hover:text-neutral-800">Sponsors <span class="px-2 py-px rounded-full text-xs bg-neutral-100"><?php echo $event['sponsor_count']; ?></span></a>
        <a href="<?php echo dashboardLink('feedback', 'event=' . $eventId . '&tab=approved'); ?>" class="flex items-center gap-2 pt-2.5 pb-2.5 px-1 font-medium text-neutral-500 hover:text-neutral-800">Feedback <span class="px-2 py-px rounded-full text-xs bg-neutral-100"><?php echo $feedbackCount; ?></span></a>
    </div>
    <div class="flex gap-3">
        <button class="btn btn-outline" onclick="openModal('inviteModal');"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?> Invite staff</button>
        <a href="<?php echo dashboardLink('eventForm', 'id=' . $eventId); ?>" class="btn btn-primary"><?php echo icon('edit', 'w-[18px] h-[18px]'); ?> Edit event</a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <?php echo statCard('users', 'Registered', $capacityText); ?>
    <?php echo statCard('wallet', 'Ticket revenue', money($revenue)); ?>
    <?php echo statCard('briefcase', 'Sponsorship', money($event['sponsored_amount'])); ?>
    <?php echo statCard('check-circle', 'Checked in', $checkedIn); ?>
</div>

<div class="flex flex-col lg:flex-row items-start gap-6">
    <div class="flex-1 min-w-0 w-full flex flex-col gap-6">
        <!-- Sponsors -->
        <section class="card overflow-hidden">
            <div class="px-6 py-5"><h4 class="text-neutral-900">Sponsors</h4></div>
            <?php if ($sponsor_rs->num_rows == 0) {
                echo '<p class="px-6 pb-6 text-sm text-neutral-500">No sponsorship requests for this event yet.</p>';
            } else {
                echo proposalTable($sponsor_rs, dashboardLink('sponsorships', 'id='), true, false);
            } ?>
        </section>

        <!-- Invited staff -->
        <section class="card flex flex-col gap-3 p-6">
            <h4 class="text-neutral-900">Invited staff</h4>
            <?php if ($invitation_rs->num_rows == 0) { ?>
                <p class="text-sm text-neutral-500">Nobody was invited yet. Use "Invite staff" to ask lecturers to join as speakers or judges.</p>
            <?php } ?>
            <?php while ($invitation = $invitation_rs->fetch_assoc()) { ?>
                <div class="flex items-center gap-3 p-2">
                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-primary-100 text-primary-700 text-xs font-bold"><?php echo e(initials($invitation['f_name'] . ' ' . $invitation['l_name'])); ?></span>
                    <span class="flex-1 min-w-0">
                        <span class="block text-sm font-semibold text-neutral-900"><?php echo e($invitation['f_name'] . ' ' . $invitation['l_name']); ?></span>
                        <span class="block text-xs text-neutral-500"><?php echo e($invitation['role']); ?><?php echo $invitation['staff_note'] ? ' &middot; "' . e($invitation['staff_note']) . '"' : ''; ?></span>
                    </span>
                    <?php echo badge($invitation['status']); ?>
                </div>
            <?php } ?>
        </section>
    </div>

    <aside class="w-full lg:w-[340px] shrink-0 flex flex-col gap-4">
        <?php if ($event['budget_goal'] != null) {
            echo budgetProgress($event['sponsored_amount'], $event['budget_goal'], $event['sponsor_count']);
        } ?>
        <?php echo eventCard($event, 'View public page'); ?>
    </aside>
</div>

<?php echo inviteStaffModal($eventId, $event['event_name']); ?>

<?php dashboardEnd(); ?>
