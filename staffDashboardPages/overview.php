<?php
    // Staff overview (screen 05.01)
    $email = $user['email'];

    // Numbers for the 3 tiles
    $countQuery = "SELECT COUNT(*) AS `total` FROM `staff_invitation` WHERE `staff_email` = ? AND `status` = ?";
    $pendingCount = Database::prepared($countQuery, "ss", [$email, 'invited'])->fetch_assoc()['total'];
    $acceptedCount = Database::prepared($countQuery, "ss", [$email, 'accepted'])->fetch_assoc()['total'];

    // Accepted events that happen this month
    $monthCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `staff_invitation`
        INNER JOIN `event` ON `staff_invitation`.`event_id` = `event`.`event_id`
        WHERE `staff_email` = ? AND `status` = 'accepted'
        AND YEAR(`event_date`) = YEAR(CURDATE()) AND MONTH(`event_date`) = MONTH(CURDATE())", "s", [$email])->fetch_assoc()['total'];

    // Invitations that still need an answer (only for events that have not happened yet)
    $waiting_rs = Database::prepared(invitationSelectQuery() . "
        WHERE `staff_invitation`.`staff_email` = ? AND `staff_invitation`.`status` = 'invited' AND `event`.`event_date` >= CURDATE()
        ORDER BY `event`.`event_date` ASC", "s", [$email]);

    $notification_rs = Database::prepared("SELECT * FROM `notification` WHERE `user_email` = ? ORDER BY `created_at` DESC LIMIT 3", "s", [$email]);

    if ($pendingCount == 0) {
        $subtitle = 'You are all caught up';
    } else {
        $subtitle = $pendingCount . ' invitation' . ($pendingCount == 1 ? ' needs' : 's need') . ' your reply';
    }

    dashboardStart($menuKey, 'overview', greeting() . ', ' . e($user['f_name']), $subtitle);
?>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <?php echo statCard('mail-open', 'Pending invitations', $pendingCount); ?>
    <?php echo statCard('check-circle', 'Accepted', $acceptedCount); ?>
    <?php echo statCard('calendar', 'This month', $monthCount); ?>
</div>

<div class="flex flex-col xl:flex-row items-start gap-6">
    <!-- Invitations waiting for an answer -->
    <section class="card flex-1 min-w-0 w-full flex flex-col gap-4 p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h4 class="text-neutral-900">Needs your reply</h4>
                <p class="text-xs text-neutral-500">Organisers are waiting for your answer</p>
            </div>
            <a href="<?php echo dashboardLink('invitations'); ?>" class="btn btn-sm btn-ghost">View all <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
        </div>

        <?php if ($waiting_rs->num_rows == 0) {
            echo emptyState('No invitations waiting', 'New invitations from organisers will show up here.', null, null, 'mail-open');
        } ?>
        <?php while ($invitation = $waiting_rs->fetch_assoc()) {
            echo invitationRow($invitation);
        } ?>
    </section>

    <!-- Latest notifications -->
    <section class="card w-full xl:w-[360px] shrink-0 flex flex-col gap-3 p-6">
        <div class="flex items-center justify-between">
            <h4 class="text-neutral-900">Notifications</h4>
            <a href="<?php echo dashboardLink('notifications'); ?>" class="text-sm font-semibold text-primary-700 hover:underline">See all</a>
        </div>
        <?php if ($notification_rs->num_rows == 0) { ?>
            <p class="text-sm text-neutral-500 py-6 text-center">No notifications yet.</p>
        <?php } ?>
        <?php while ($notification = $notification_rs->fetch_assoc()) {
            echo notificationItem($notification);
        } ?>
    </section>
</div>

<?php dashboardEnd(); ?>
