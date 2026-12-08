<?php
    // Admin overview (screen 07.01). Also used by the super admin dashboard.
    $eventIds = idList(managedEventIds($user));

    // Numbers for the 4 tiles
    $activeEvents = Database::prepared("SELECT COUNT(*) AS `total` FROM `event` WHERE `event_id` IN $eventIds AND `is_published` = 1 AND `event_date` >= CURDATE()", "", [])->fetch_assoc()['total'];
    $registrations = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` WHERE `event_event_id` IN $eventIds AND `status` = 'registered'", "", [])->fetch_assoc()['total'];
    $revenue = Database::prepared("SELECT COALESCE(SUM(`ticket_price`), 0) AS `total` FROM `payment` WHERE `event_id` IN $eventIds AND `status` = 'paid'", "", [])->fetch_assoc()['total'];
    $pendingFeedback = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_feedback` WHERE `event` IN $eventIds AND `approval_status` = 1", "", [])->fetch_assoc()['total'];

    // Registrations of each of the last 8 weeks, for the bar chart (oldest week first)
    $weeks = [];
    for ($i = 7; $i >= 0; $i--) {
        $start = date('Y-m-d', strtotime('-' . ($i * 7 + 6) . ' days'));
        $end = date('Y-m-d', strtotime('-' . ($i * 7) . ' days'));
        $count = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` WHERE `event_event_id` IN $eventIds AND `registered_date` BETWEEN ? AND ?", "ss", [$start, $end])->fetch_assoc()['total'];
        $weeks[] = ['label' => date('j M', strtotime($start)), 'count' => $count];
    }
    $highest = max(1, max(array_column($weeks, 'count')));

    // Things waiting for this admin
    $pendingSponsors = Database::prepared("SELECT COUNT(*) AS `total` FROM `sponsorship`
        INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
        WHERE `event_event_id` IN $eventIds AND `approval_status` = 1", "", [])->fetch_assoc()['total'];
    $pendingMedia = Database::prepared("SELECT COUNT(*) AS `total` FROM `media_album`
        INNER JOIN `media_gallery` ON `media_album`.`media_gallery` = `media_gallery`.`media_gallery_id`
        WHERE `media_gallery`.`event` IN $eventIds AND `media_album`.`approval_status` = 1", "", [])->fetch_assoc()['total'];

    $todo = [
        ['message', $pendingFeedback . ' feedback review' . ($pendingFeedback == 1 ? '' : 's') . ' waiting', 'Approve or reject what people wrote', 'feedback', $pendingFeedback],
        ['briefcase', $pendingSponsors . ' sponsorship request' . ($pendingSponsors == 1 ? '' : 's'), 'Sponsors are waiting for your answer', 'sponsorships', $pendingSponsors],
        ['image', $pendingMedia . ' gallery upload' . ($pendingMedia == 1 ? '' : 's') . ' to approve', 'Photos and videos from attendees', 'gallery', $pendingMedia],
    ];

    dashboardStart($menuKey, 'overview', 'Admin overview', isSuperAdmin($user) ? 'All university events' : 'Events you manage');
?>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <?php echo statCard('calendar', 'Active events', $activeEvents); ?>
    <?php echo statCard('users', 'Registrations', number_format($registrations)); ?>
    <?php echo statCard('wallet', 'Ticket revenue', money($revenue)); ?>
    <?php echo statCard('message', 'Pending reviews', $pendingFeedback); ?>
</div>

<div class="flex flex-col xl:flex-row items-start gap-6">
    <!-- Bar chart made with plain divs: the height of each bar is a percentage of the highest week -->
    <section class="card flex-1 min-w-0 w-full flex flex-col gap-5 p-6">
        <div>
            <h4 class="text-neutral-900">Registrations</h4>
            <p class="text-xs text-neutral-500">Last 8 weeks</p>
        </div>
        <div class="flex items-end gap-3 h-[220px]" role="img" aria-label="Registrations per week for the last 8 weeks">
            <?php foreach ($weeks as $index => $week) { ?>
                <div class="flex-1 h-full flex flex-col items-center justify-end gap-2">
                    <span class="text-xs font-semibold text-neutral-700"><?php echo $week['count']; ?></span>
                    <div class="w-full max-w-[44px] rounded-md <?php echo $index == 7 ? 'bg-primary-500' : 'bg-primary-200'; ?>" style="height: <?php echo max(4, round($week['count'] / $highest * 170)); ?>px"></div>
                    <span class="text-[11px] text-neutral-500 whitespace-nowrap"><?php echo $week['label']; ?></span>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- To-do list -->
    <section class="card w-full xl:w-[380px] shrink-0 flex flex-col gap-3 p-6">
        <h4 class="text-neutral-900">Needs attention</h4>
        <?php foreach ($todo as $item) { ?>
            <a href="<?php echo dashboardLink($item[3]); ?>" class="flex items-start gap-3 p-3 rounded-xl <?php echo $item[4] > 0 ? 'bg-primary-50/60' : ''; ?> hover:bg-neutral-50">
                <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-primary-50 text-primary-600"><?php echo icon($item[0], 'w-[18px] h-[18px]'); ?></span>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900"><?php echo $item[1]; ?></span>
                    <span class="block text-sm text-neutral-600"><?php echo $item[2]; ?></span>
                </span>
                <?php if ($item[4] > 0) { ?><span class="w-2 h-2 mt-2 shrink-0 rounded-full bg-primary-500"></span><?php } ?>
            </a>
        <?php } ?>
    </section>
</div>

<?php dashboardEnd(); ?>
