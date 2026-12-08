<?php
    // Sponsorship opportunities (screen 06.02): upcoming events that have a sponsorship goal
    $search = trim($_GET['q'] ?? '');
    $faculty = (int)($_GET['faculty'] ?? 0);
    $budget = $_GET['budget'] ?? '';

    // Build the WHERE part step by step, with a "?" for every value
    $where = " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() AND `event`.`budget_goal` IS NOT NULL";
    $types = "";
    $values = [];

    if ($search != '') {
        $where .= " AND `event`.`event_name` LIKE ?";
        $types .= "s";
        $values[] = '%' . $search . '%';
    }
    if ($faculty > 0) {
        $where .= " AND `event`.`faculty_id` = ?";
        $types .= "i";
        $values[] = $faculty;
    }

    // Filter by the size of the goal
    $budgetRanges = [
        'small' => ['Up to LKR 100,000', 0, 100000],
        'medium' => ['LKR 100,000 to 250,000', 100000, 250000],
        'large' => ['Over LKR 250,000', 250000, 1000000000],
    ];
    if (isset($budgetRanges[$budget])) {
        $where .= " AND `event`.`budget_goal` > ? AND `event`.`budget_goal` <= ?";
        $types .= "dd";
        $values[] = $budgetRanges[$budget][1];
        $values[] = $budgetRanges[$budget][2];
    }

    $event_rs = Database::prepared(eventSelectQuery() . $where . " ORDER BY `event`.`event_date` ASC", $types, $values);
    $faculty_rs = Database::prepared("SELECT * FROM `faculty` ORDER BY `faculty_name`", "", []);

    dashboardStart($menuKey, 'opportunities', 'Opportunities', 'Events looking for sponsors');
?>

<!-- Search and filters. Sent as a normal GET form, so the page reloads with the results -->
<form method="get" class="flex flex-col md:flex-row gap-3">
    <input type="hidden" name="page" value="opportunities">
    <div class="relative flex-1">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
        <label for="q" class="sr-only">Search events</label>
        <input type="search" id="q" name="q" class="input pl-10" placeholder="Search events" value="<?php echo e($search); ?>">
    </div>
    <label for="faculty" class="sr-only">Faculty</label>
    <select id="faculty" name="faculty" class="input md:w-56" onchange="this.form.submit();">
        <option value="0">All faculties</option>
        <?php while ($row = $faculty_rs->fetch_assoc()) { ?>
            <option value="<?php echo $row['faculty_id']; ?>" <?php echo $faculty == $row['faculty_id'] ? 'selected' : ''; ?>><?php echo e(ucwords($row['faculty_name'])); ?></option>
        <?php } ?>
    </select>
    <label for="budget" class="sr-only">Budget</label>
    <select id="budget" name="budget" class="input md:w-56" onchange="this.form.submit();">
        <option value="">Any amount</option>
        <?php foreach ($budgetRanges as $key => $range) { ?>
            <option value="<?php echo $key; ?>" <?php echo $budget == $key ? 'selected' : ''; ?>><?php echo $range[0]; ?></option>
        <?php } ?>
    </select>
</form>

<?php if ($event_rs->num_rows == 0) { ?>
    <div class="card">
        <?php echo emptyState('No events found', 'Try another search or clear the filters.', 'Clear filters', "window.location='" . dashboardLink('opportunities') . "'"); ?>
    </div>
<?php } else { ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        <?php while ($event = $event_rs->fetch_assoc()) { ?>
            <div class="flex flex-col gap-3">
                <?php echo eventCard($event, 'Sponsor', dashboardLink('newProposal', 'event=' . $event['event_id'])); ?>
                <?php echo budgetProgress($event['sponsored_amount'], $event['budget_goal'], $event['sponsor_count']); ?>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php dashboardEnd(); ?>
