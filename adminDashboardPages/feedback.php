<?php
    // Manage feedback (screens 07.09 list and 07.10 review popup)
    $eventIds = idList(managedEventIds($user));
    $search = trim($_GET['q'] ?? '');
    $eventFilter = (int)($_GET['event'] ?? 0);

    // Tab name => approval_status id
    $tabStatus = ['pending' => 1, 'approved' => 2, 'rejected' => 3];
    $tab = $_GET['tab'] ?? 'pending';
    if (!isset($tabStatus[$tab])) {
        $tab = 'pending';
    }

    $counts = [];
    foreach ($tabStatus as $tabName => $status) {
        $counts[$tabName] = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_feedback` WHERE `event` IN $eventIds AND `approval_status` = ?", "i", [$status])->fetch_assoc()['total'];
    }

    // Build the WHERE part step by step
    $where = " WHERE `event_feedback`.`event` IN $eventIds AND `event_feedback`.`approval_status` = ?";
    $types = "i";
    $values = [$tabStatus[$tab]];
    if ($eventFilter > 0) {
        $where .= " AND `event_feedback`.`event` = ?";
        $types .= "i";
        $values[] = $eventFilter;
    }
    if ($search != '') {
        $where .= " AND (`event_feedback`.`feedback_content` LIKE ? OR `user`.`f_name` LIKE ? OR `event`.`event_name` LIKE ?)";
        $types .= "sss";
        array_push($values, '%' . $search . '%', '%' . $search . '%', '%' . $search . '%');
    }

    $feedback_rs = Database::prepared("SELECT `event_feedback`.*, `event`.`event_name`, `event_categories`.`category_name`, `user`.`f_name`, `user`.`l_name`, `user_role`.`role_name`,
            (SELECT `checked_in` FROM `event_registration` r WHERE r.`user_email` = `event_feedback`.`user` AND r.`event_event_id` = `event_feedback`.`event`) AS `checked_in`
        FROM `event_feedback`
        INNER JOIN `event` ON `event_feedback`.`event` = `event`.`event_id`
        LEFT JOIN `event_categories` ON `event`.`category_id` = `event_categories`.`category_id`
        INNER JOIN `user` ON `event_feedback`.`user` = `user`.`email`
        INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
        $where ORDER BY `event_feedback`.`Added_datetime` DESC", $types, $values);

    dashboardStart($menuKey, 'feedback', 'Feedback', $counts['pending'] . ' waiting for review');
?>

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <?php echo tabsBar([['pending', 'Pending', $counts['pending']], ['approved', 'Approved', $counts['approved']], ['rejected', 'Rejected', $counts['rejected']]], $tab, dashboardLink('feedback', 'event=' . $eventFilter)); ?>
    <form method="get" class="flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="page" value="feedback">
        <input type="hidden" name="tab" value="<?php echo $tab; ?>">
        <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
            <label for="q" class="sr-only">Search feedback</label>
            <input type="search" id="q" name="q" class="input pl-10" placeholder="Search feedback" value="<?php echo e($search); ?>">
        </div>
        <label for="event" class="sr-only">Event</label>
        <select id="event" name="event" class="input sm:w-56" onchange="this.form.submit();"><?php echo eventOptions($user, $eventFilter); ?></select>
    </form>
</div>

<section class="card overflow-hidden">
    <?php if ($feedback_rs->num_rows == 0) {
        echo emptyState('No feedback here', 'Feedback that matches will show up in this list.', null, null, 'message');
    } else { ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-sm">
                <thead>
                    <tr class="bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                        <th class="px-6 py-3">Event</th><th class="px-6 py-3">From</th><th class="px-6 py-3">Date</th><th class="px-6 py-3">Visibility</th><th class="px-6 py-3">Status</th><th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($feedback = $feedback_rs->fetch_assoc()) {
                        $name = $feedback['f_name'] . ' ' . $feedback['l_name'];
                        $statusName = array_search($feedback['approval_status'], $tabStatus);
                        // Data for the review popup
                        $data = [
                            'id' => $feedback['event_feedback_id'],
                            'event' => $feedback['event_name'],
                            'date' => date('j M Y', strtotime($feedback['Added_datetime'])),
                            'name' => $name,
                            'role' => roleLabel($feedback['role_name']),
                            'rating' => (int)$feedback['rating'],
                            'content' => $feedback['feedback_content'],
                            'visibility' => ucfirst($feedback['visibility']),
                            'attendance' => $feedback['checked_in'] ? 'Checked in' : 'Not checked in',
                            'status' => $statusName,
                        ]; ?>
                        <tr class="border-t border-neutral-100 hover:bg-neutral-50">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-neutral-900"><?php echo e($feedback['event_name']); ?></p>
                                <p class="text-xs text-neutral-500"><?php echo e($feedback['category_name']); ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-neutral-900"><?php echo e($name); ?></p>
                                <p class="text-xs text-neutral-500"><?php echo e(roleLabel($feedback['role_name'])); ?></p>
                            </td>
                            <td class="px-6 py-4 text-neutral-600 whitespace-nowrap"><?php echo date('j M Y', strtotime($feedback['Added_datetime'])); ?></td>
                            <td class="px-6 py-4"><?php echo badge($feedback['visibility']); ?></td>
                            <td class="px-6 py-4"><?php echo badge($statusName); ?></td>
                            <td class="px-6 py-4 text-right"><button class="btn btn-sm btn-outline" data-feedback="<?php echo e(json_encode($data)); ?>" onclick="openFeedbackReview(this);">Review</button></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<!-- Review popup (07.10). Filled by openFeedbackReview() in api/admin.js -->
<div id="reviewModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('reviewModal');">
    <div class="flex flex-col gap-5 w-full max-w-[560px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-neutral-900">Review feedback</h3>
                <p class="text-xs text-neutral-500" id="reviewSub"></p>
            </div>
            <button class="icon-btn" onclick="closeModal('reviewModal');" aria-label="Close"><?php echo icon('x', 'w-5 h-5'); ?></button>
        </div>
        <div class="flex flex-col gap-3 p-5 rounded-2xl border border-neutral-100">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-neutral-900" id="reviewName"></p>
                    <p class="text-xs text-neutral-500" id="reviewRole"></p>
                </div>
                <p class="text-primary-500 text-lg tracking-wider" id="reviewStars" aria-label="Rating"></p>
            </div>
            <p class="text-sm text-neutral-700 whitespace-pre-line" id="reviewContent"></p>
        </div>
        <dl class="grid grid-cols-2 gap-3 p-4 rounded-xl bg-neutral-50 text-sm">
            <div><dt class="text-neutral-500">Visibility requested</dt><dd class="font-semibold text-neutral-900" id="reviewVisibility"></dd></div>
            <div><dt class="text-neutral-500">Attendance</dt><dd class="font-semibold text-neutral-900" id="reviewAttendance"></dd></div>
        </dl>
        <div class="grid grid-cols-2 gap-3">
            <button class="btn btn-danger" id="rejectFeedbackBtn" onclick="moderateFeedback('reject', this);"><?php echo icon('x', 'w-[18px] h-[18px]'); ?> Reject</button>
            <button class="btn btn-success" id="approveFeedbackBtn" onclick="moderateFeedback('approve', this);"><?php echo icon('check', 'w-[18px] h-[18px]'); ?> Approve</button>
        </div>
    </div>
</div>

<?php dashboardEnd(); ?>
