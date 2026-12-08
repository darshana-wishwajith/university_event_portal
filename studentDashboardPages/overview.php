<?php
    // Student overview (screen 04.01)
    $email = $user['email'];

    // Numbers for the 4 tiles
    $registeredCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` WHERE `user_email` = ? AND `status` = 'registered'", "s", [$email])->fetch_assoc()['total'];
    $ticketCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_ticket` INNER JOIN `event` ON `event_ticket`.`ticket_event_id` = `event`.`event_id`
        WHERE `ticket_user_id` = ? AND `ticket_validity` = 1 AND `event`.`event_date` >= CURDATE()", "s", [$email])->fetch_assoc()['total'];
    $feedbackCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_feedback` WHERE `user` = ?", "s", [$email])->fetch_assoc()['total'];
    $reminderCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `notification` WHERE `user_email` = ? AND `type` = 'reminder' AND `is_read` = 0", "s", [$email])->fetch_assoc()['total'];

    // Registered events in the next 14 days
    $upcoming_rs = Database::prepared(eventSelectQuery() . "
        INNER JOIN `event_registration` ON `event_registration`.`event_event_id` = `event`.`event_id`
        WHERE `event_registration`.`user_email` = ? AND `event_registration`.`status` = 'registered'
        AND `event`.`event_date` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 14 DAY)
        ORDER BY `event`.`event_date` ASC", "s", [$email]);

    // How many of them are this week (for the line under the title)
    $thisWeek = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id`
        WHERE `user_email` = ? AND `status` = 'registered' AND `event_date` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)", "s", [$email])->fetch_assoc()['total'];

    $notification_rs = Database::prepared("SELECT * FROM `notification` WHERE `user_email` = ? ORDER BY `created_at` DESC LIMIT 3", "s", [$email]);

    if ($thisWeek == 0) {
        $subtitle = 'No events this week. Find something new!';
    } else {
        $subtitle = 'You have ' . $thisWeek . ' event' . ($thisWeek == 1 ? '' : 's') . ' this week';
    }

    dashboardStart($menuKey, 'overview', greeting() . ', ' . e($user['f_name']), $subtitle);
?>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <?php echo statCard('calendar', 'Registered events', $registeredCount); ?>
    <?php echo statCard('ticket', 'Tickets', $ticketCount); ?>
    <?php echo statCard('message', 'Feedback given', $feedbackCount); ?>
    <?php echo statCard('bell', 'Reminders', $reminderCount); ?>
</div>

<div class="flex flex-col xl:flex-row items-start gap-6">
    <!-- Upcoming events -->
    <section class="card flex-1 min-w-0 w-full flex flex-col gap-5 p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h4 class="text-neutral-900">Upcoming events</h4>
                <p class="text-xs text-neutral-500">Next 14 days</p>
            </div>
            <a href="<?php echo dashboardLink('events'); ?>" class="btn btn-sm btn-ghost">View all <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
        </div>

        <?php if ($upcoming_rs->num_rows == 0) {
            echo emptyState('Nothing in the next 14 days', 'Browse events and register for something you like.', 'Browse events', "window.location='events.php'", 'calendar');
        } else { ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php while ($event = $upcoming_rs->fetch_assoc()) {
                    echo eventCard($event, 'View ticket', 'ticket.php?event=' . $event['event_id']);
                } ?>
            </div>
        <?php } ?>
    </section>

    <!-- Latest notifications -->
    <section class="card w-full xl:w-[360px] shrink-0 flex flex-col gap-3 p-6">
        <div class="flex items-center justify-between">
            <h4 class="text-neutral-900">Reminders</h4>
            <a href="<?php echo dashboardLink('notifications'); ?>" class="text-sm font-semibold text-primary-700 hover:underline">See all</a>
        </div>
        <?php if ($notification_rs->num_rows == 0) { ?>
            <p class="text-sm text-neutral-500 py-6 text-center">No reminders yet.</p>
        <?php } ?>
        <?php while ($notification = $notification_rs->fetch_assoc()) {
            echo notificationItem($notification);
        } ?>
    </section>
</div>

<?php dashboardEnd(); ?>
