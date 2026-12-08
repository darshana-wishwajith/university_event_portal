<?php
    // System overview (screen 08.01)
    $totalUsers = Database::prepared("SELECT COUNT(*) AS `total` FROM `user`", "", [])->fetch_assoc()['total'];
    $newThisMonth = Database::prepared("SELECT COUNT(*) AS `total` FROM `user` WHERE `created_at` >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)", "", [])->fetch_assoc()['total'];
    $adminCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `admin` WHERE `is_active` = 1", "", [])->fetch_assoc()['total'];
    $deactivated = Database::prepared("SELECT COUNT(*) AS `total` FROM `user` WHERE `status_id` = 2", "", [])->fetch_assoc()['total'];
    $pendingSponsors = Database::prepared("SELECT COUNT(*) AS `total` FROM `user` WHERE `status_id` = 3", "", [])->fetch_assoc()['total'];

    // "This term" = the last 6 months and the next 6 months
    $termEvents = Database::prepared("SELECT COUNT(*) AS `total` FROM `event`
        WHERE `event_date` BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 MONTH) AND DATE_ADD(CURDATE(), INTERVAL 6 MONTH)", "", [])->fetch_assoc()['total'];

    // How many people have each role, for the bars
    $roles = [
        ['Students', 'internal student', 'bg-primary-500'],
        ['External users', 'external user', 'bg-info-500'],
        ['Staff', 'staff member', 'bg-success-500'],
        ['Sponsors', 'sponsor', 'bg-warning-500'],
    ];
    $roleCounts = [];
    foreach ($roles as $role) {
        $roleCounts[] = Database::prepared("SELECT COUNT(*) AS `total` FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id` WHERE `role_name` = ?", "s", [$role[1]])->fetch_assoc()['total'];
    }
    $roles[] = ['Admins', '', 'bg-neutral-700'];
    $roleCounts[] = $adminCount;
    $highest = max(1, max($roleCounts));

    $activity_rs = Database::prepared("SELECT * FROM `activity_log` ORDER BY `created_at` DESC LIMIT 4", "", []);

    dashboardStart($menuKey, 'overview', 'System overview', 'All faculties &middot; all roles');
?>

<?php if ($pendingSponsors > 0) { ?>
    <!-- Reminder about sponsor accounts that wait for approval -->
    <a href="<?php echo dashboardLink('users', 'tab=pending'); ?>" class="flex items-center gap-3 p-4 rounded-2xl border border-warning-100 bg-warning-50 text-sm hover:shadow-sm">
        <span class="text-warning-700"><?php echo icon('clock', 'w-5 h-5'); ?></span>
        <span class="flex-1 text-neutral-800"><strong><?php echo $pendingSponsors; ?> sponsor account<?php echo $pendingSponsors == 1 ? '' : 's'; ?></strong> waiting for approval</span>
        <span class="font-semibold text-warning-700">Review</span>
    </a>
<?php } ?>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <?php echo statCard('users', 'Total users', number_format($totalUsers), $newThisMonth > 0 ? '+' . $newThisMonth : ''); ?>
    <?php echo statCard('calendar', 'Events this term', $termEvents); ?>
    <?php echo statCard('lock', 'Admins', $adminCount); ?>
    <?php echo statCard('alert-triangle', 'Deactivated', $deactivated); ?>
</div>

<div class="flex flex-col xl:flex-row items-start gap-6">
    <!-- Users by role: each bar's width is a percentage of the biggest group -->
    <section class="card flex-1 min-w-0 w-full flex flex-col gap-5 p-6">
        <h4 class="text-neutral-900">Users by role</h4>
        <?php foreach ($roles as $index => $role) { ?>
            <div class="flex flex-col gap-1.5">
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-700"><?php echo $role[0]; ?></span>
                    <span class="font-semibold text-neutral-900"><?php echo $roleCounts[$index]; ?></span>
                </div>
                <div class="h-2 rounded-full bg-neutral-100 overflow-hidden">
                    <div class="h-full rounded-full <?php echo $role[2]; ?>" style="width: <?php echo max(2, round($roleCounts[$index] / $highest * 100)); ?>%"></div>
                </div>
            </div>
        <?php } ?>
    </section>

    <!-- Latest actions -->
    <section class="card w-full xl:w-[420px] shrink-0 flex flex-col gap-3 p-6">
        <div class="flex items-center justify-between">
            <h4 class="text-neutral-900">Recent activity</h4>
            <a href="<?php echo dashboardLink('activity'); ?>" class="btn btn-sm btn-ghost">Activity log <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
        </div>
        <?php if ($activity_rs->num_rows == 0) { ?>
            <p class="py-6 text-center text-sm text-neutral-500">Nothing has happened yet.</p>
        <?php } ?>
        <?php while ($activity = $activity_rs->fetch_assoc()) { ?>
            <div class="flex items-start gap-3 p-3">
                <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-primary-50 text-primary-600"><?php echo icon($activity['icon'], 'w-[18px] h-[18px]'); ?></span>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900"><?php echo e($activity['action']); ?>: <?php echo e($activity['target']); ?></span>
                    <span class="block text-sm text-neutral-600">by <?php echo e($activity['actor_name']); ?></span>
                    <span class="block text-xs text-neutral-400 mt-0.5"><?php echo timeAgo($activity['created_at']); ?></span>
                </span>
            </div>
        <?php } ?>
    </section>
</div>

<?php dashboardEnd(); ?>
