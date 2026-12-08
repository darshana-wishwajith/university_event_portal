<?php
    // Notifications (screen 04.08). Shared by the student, staff and sponsor dashboards.
    $email = $user['email'];
    $tab = $_GET['tab'] ?? 'all';

    $tabWhere = [
        'all' => "",
        'unread' => " AND `is_read` = 0",
        'reminders' => " AND `type` = 'reminder'",
    ];
    if (!isset($tabWhere[$tab])) {
        $tab = 'all';
    }

    $counts = [];
    foreach ($tabWhere as $name => $where) {
        $counts[$name] = Database::prepared("SELECT COUNT(*) AS `total` FROM `notification` WHERE `user_email` = ?" . $where, "s", [$email])->fetch_assoc()['total'];
    }

    $notification_rs = Database::prepared("SELECT * FROM `notification` WHERE `user_email` = ?" . $tabWhere[$tab] . " ORDER BY `created_at` DESC LIMIT 50", "s", [$email]);

    dashboardStart($menuKey, 'notifications', 'Notifications', 'Reminders are sent 24 hours before each event');
?>

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
    <?php echo tabsBar([['all', 'All', $counts['all']], ['unread', 'Unread', $counts['unread']], ['reminders', 'Reminders', $counts['reminders']]], $tab, dashboardLink('notifications')); ?>
    <?php if ($counts['unread'] > 0) { ?>
        <button class="btn btn-sm btn-ghost" onclick="markAllRead(this);"><?php echo icon('check', 'w-4 h-4'); ?> Mark all as read</button>
    <?php } ?>
</div>

<section class="card flex flex-col gap-1 p-3">
    <?php if ($notification_rs->num_rows == 0) {
        echo emptyState('You are all caught up', 'New reminders and updates will show up here.', null, null, 'bell');
    } ?>
    <?php while ($notification = $notification_rs->fetch_assoc()) {
        echo notificationItem($notification);
    } ?>
</section>

<?php dashboardEnd(); ?>
