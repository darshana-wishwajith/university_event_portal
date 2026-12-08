<?php
    // Manage events (screens 07.02 list and 07.08 delete popup)
    $eventIds = idList(managedEventIds($user));
    $search = trim($_GET['q'] ?? '');

    // Tab name => extra WHERE condition
    $tabWhere = [
        'active' => "`event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE()",
        'drafts' => "`event`.`is_published` = 0",
        'past' => "`event`.`is_published` = 1 AND `event`.`event_date` < CURDATE()",
    ];
    $tab = $_GET['tab'] ?? 'active';
    if (!isset($tabWhere[$tab])) {
        $tab = 'active';
    }

    $counts = [];
    foreach ($tabWhere as $tabName => $condition) {
        $counts[$tabName] = Database::prepared("SELECT COUNT(*) AS `total` FROM `event` WHERE `event_id` IN $eventIds AND $condition", "", [])->fetch_assoc()['total'];
    }

    $query = eventSelectQuery() . " WHERE `event`.`event_id` IN $eventIds AND " . $tabWhere[$tab];
    if ($search != '') {
        $event_rs = Database::prepared($query . " AND `event`.`event_name` LIKE ? ORDER BY `event`.`event_date` " . ($tab == 'past' ? 'DESC' : 'ASC'), "s", ['%' . $search . '%']);
    } else {
        $event_rs = Database::prepared($query . " ORDER BY `event`.`event_date` " . ($tab == 'past' ? 'DESC' : 'ASC'), "", []);
    }

    dashboardStart($menuKey, 'events', 'Events', $counts['active'] . ' active &middot; ' . $counts['past'] . ' past');
?>

<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <?php echo tabsBar([['active', 'Active', $counts['active']], ['drafts', 'Drafts', $counts['drafts']], ['past', 'Past', $counts['past']]], $tab, dashboardLink('events')); ?>
    <div class="flex gap-3">
        <form method="get" class="relative">
            <input type="hidden" name="page" value="events">
            <input type="hidden" name="tab" value="<?php echo $tab; ?>">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
            <label for="q" class="sr-only">Search events</label>
            <input type="search" id="q" name="q" class="input pl-10" placeholder="Search events" value="<?php echo e($search); ?>">
        </form>
        <a href="<?php echo dashboardLink('eventForm'); ?>" class="btn btn-primary whitespace-nowrap"><?php echo icon('plus', 'w-[18px] h-[18px]'); ?> Create event</a>
    </div>
</div>

<?php if ($event_rs->num_rows == 0) { ?>
    <div class="card">
        <?php echo emptyState('No events here', $search != '' ? 'Try another search.' : 'Create an event and it will show up here.', 'Create event', "window.location='" . dashboardLink('eventForm') . "'", 'calendar'); ?>
    </div>
<?php } else { ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        <?php while ($event = $event_rs->fetch_assoc()) { ?>
            <div class="flex flex-col gap-2">
                <?php echo eventCard($event, 'Manage', dashboardLink('event', 'id=' . $event['event_id'])); ?>
                <div class="flex justify-end gap-2">
                    <a href="<?php echo dashboardLink('eventForm', 'id=' . $event['event_id']); ?>" class="btn btn-sm btn-ghost"><?php echo icon('edit', 'w-4 h-4'); ?> Edit</a>
                    <button class="btn btn-sm btn-ghost text-danger-700" onclick="askDeleteEvent(<?php echo (int)$event['event_id']; ?>, '<?php echo e(addslashes($event['event_name'])); ?>');"><?php echo icon('trash', 'w-4 h-4'); ?> Delete</button>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php echo confirmModal('deleteEventModal', 'Delete this event?', '', 'Delete event', 'deleteEvent();'); ?>

<?php dashboardEnd(); ?>
