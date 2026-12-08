<?php
    // My schedule (screen 05.04): accepted invitations grouped by month
    $email = $user['email'];
    $showPast = ($_GET['tab'] ?? 'upcoming') == 'past';

    $schedule_rs = Database::prepared(invitationSelectQuery() . "
        WHERE `staff_invitation`.`staff_email` = ? AND `staff_invitation`.`status` = 'accepted'
        AND `event`.`event_date` " . ($showPast ? '<' : '>=') . " CURDATE()
        ORDER BY `event`.`event_date` " . ($showPast ? 'DESC' : 'ASC'), "s", [$email]);

    // Put the events into months, like "December 2026" => [events]
    $months = [];
    while ($invitation = $schedule_rs->fetch_assoc()) {
        $months[date('F Y', strtotime($invitation['event_date']))][] = $invitation;
    }

    dashboardStart($menuKey, 'schedule', 'My schedule', 'Events you agreed to help with');
?>

<?php echo tabsBar([['upcoming', 'Upcoming', null], ['past', 'Past', null]], $showPast ? 'past' : 'upcoming', dashboardLink('schedule')); ?>

<?php if (count($months) == 0) { ?>
    <div class="card">
        <?php echo $showPast
            ? emptyState('No past events', 'Events you helped with will be listed here.', null, null, 'calendar')
            : emptyState('Your schedule is empty', 'Accept an invitation and the event will appear here.', 'See invitations', "window.location='" . dashboardLink('invitations') . "'", 'calendar'); ?>
    </div>
<?php } ?>

<?php foreach ($months as $month => $invitations) { ?>
    <section class="card flex flex-col gap-3 p-6">
        <h4 class="text-neutral-900"><?php echo $month; ?></h4>
        <?php foreach ($invitations as $invitation) { ?>
            <a href="eventReview.php?eventId=<?php echo (int)$invitation['event_id']; ?>" class="flex items-center gap-4 p-3 rounded-xl hover:bg-neutral-50">
                <!-- Date box -->
                <span class="flex flex-col items-center justify-center w-14 h-14 shrink-0 rounded-xl bg-primary-50 text-primary-700">
                    <span class="text-[11px] font-semibold uppercase"><?php echo date('M', strtotime($invitation['event_date'])); ?></span>
                    <span class="text-lg font-bold leading-none"><?php echo date('j', strtotime($invitation['event_date'])); ?></span>
                </span>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900 truncate"><?php echo e($invitation['event_name']); ?></span>
                    <span class="block text-xs text-neutral-500"><?php echo e($invitation['role']); ?> &middot; <?php echo e(niceTime($invitation['event_time'])); ?> &middot; <?php echo e($invitation['event_venue']); ?></span>
                </span>
                <?php echo badge($showPast ? 'Completed' : 'Attending'); ?>
            </a>
        <?php } ?>
    </section>
<?php } ?>

<?php dashboardEnd(); ?>
