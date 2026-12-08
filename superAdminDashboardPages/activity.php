<?php
    // Activity log (screen 08.07): every important action, newest first
    $search = trim($_GET['q'] ?? '');
    $actor = $_GET['actor'] ?? '';
    $days = (int)($_GET['days'] ?? 7);
    if (!in_array($days, [1, 7, 30, 0])) {
        $days = 7;
    }

    // Build the WHERE part step by step
    $where = " WHERE 1 = 1";
    $types = "";
    $values = [];
    if ($search != '') {
        $where .= " AND (`action` LIKE ? OR `target` LIKE ?)";
        $types .= "ss";
        array_push($values, '%' . $search . '%', '%' . $search . '%');
    }
    if ($actor != '') {
        $where .= " AND `actor_email` = ?";
        $types .= "s";
        $values[] = $actor;
    }
    if ($days > 0) {
        $where .= " AND `created_at` >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        $types .= "i";
        $values[] = $days;
    }

    $activity_rs = Database::prepared("SELECT * FROM `activity_log`" . $where . " ORDER BY `created_at` DESC LIMIT 200", $types, $values);
    $actor_rs = Database::prepared("SELECT DISTINCT `actor_email`, `actor_name` FROM `activity_log` ORDER BY `actor_name`", "", []);

    dashboardStart($menuKey, 'activity', 'Activity log', 'Every important action, newest first');
?>

<form method="get" class="flex flex-col md:flex-row gap-3">
    <input type="hidden" name="page" value="activity">
    <div class="relative flex-1">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
        <label for="q" class="sr-only">Search activity</label>
        <input type="search" id="q" name="q" class="input pl-10" placeholder="Search activity" value="<?php echo e($search); ?>">
    </div>
    <label for="actor" class="sr-only">User</label>
    <select id="actor" name="actor" class="input md:w-60" onchange="this.form.submit();">
        <option value="">Anyone</option>
        <?php while ($row = $actor_rs->fetch_assoc()) { ?>
            <option value="<?php echo e($row['actor_email']); ?>" <?php echo $actor == $row['actor_email'] ? 'selected' : ''; ?>><?php echo e($row['actor_name']); ?></option>
        <?php } ?>
    </select>
    <label for="days" class="sr-only">Date</label>
    <select id="days" name="days" class="input md:w-44" onchange="this.form.submit();">
        <?php foreach ([1 => 'Today', 7 => 'Last 7 days', 30 => 'Last 30 days', 0 => 'All time'] as $value => $label) { ?>
            <option value="<?php echo $value; ?>" <?php echo $days == $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
        <?php } ?>
    </select>
    <a href="backend/exportActivity.php" class="btn btn-outline"><?php echo icon('download', 'w-[18px] h-[18px]'); ?> Export</a>
</form>

<section class="card flex flex-col px-6 py-2">
    <?php if ($activity_rs->num_rows == 0) {
        echo emptyState('Nothing found', 'Try a longer date range or clear the search.', null, null, 'sliders');
    } ?>
    <?php while ($activity = $activity_rs->fetch_assoc()) {
        // Today shows the time, older days show the date
        $isToday = date('Y-m-d', strtotime($activity['created_at'])) == date('Y-m-d');
        $when = $isToday ? date('H:i', strtotime($activity['created_at'])) : date('j M', strtotime($activity['created_at'])); ?>
        <div class="flex items-center gap-4 py-3 border-b border-neutral-100 last:border-0">
            <span class="w-16 shrink-0 text-sm text-neutral-500"><?php echo $when; ?></span>
            <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-[10px] bg-neutral-50 text-neutral-600"><?php echo icon($activity['icon'], 'w-[18px] h-[18px]'); ?></span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-neutral-900"><?php echo e($activity['actor_name']); ?> &middot; <?php echo e($activity['action']); ?></p>
                <p class="text-sm text-neutral-500 truncate"><?php echo e($activity['target']); ?></p>
            </div>
        </div>
    <?php } ?>
</section>

<?php dashboardEnd(); ?>
