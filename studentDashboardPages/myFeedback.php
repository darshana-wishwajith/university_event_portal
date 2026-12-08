<?php
    // My feedback (screen 04.06): feedback the user shared and its review status
    $email = $user['email'];
    $tab = $_GET['tab'] ?? 'all';

    // Tab name => approval_status id (1 pending, 2 approved, 3 rejected)
    $tabStatus = ['pending' => 1, 'approved' => 2, 'rejected' => 3];

    $counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
    $count_rs = Database::prepared("SELECT `approval_status`, COUNT(*) AS `total` FROM `event_feedback` WHERE `user` = ? GROUP BY `approval_status`", "s", [$email]);
    while ($row = $count_rs->fetch_assoc()) {
        $name = array_search($row['approval_status'], $tabStatus);
        $counts[$name] = $row['total'];
        $counts['all'] += $row['total'];
    }

    $query = "SELECT `event_feedback`.*, `event`.`event_name`, `event`.`event_date`, `approval_status`.`approval_status_name`
        FROM `event_feedback`
        INNER JOIN `event` ON `event_feedback`.`event` = `event`.`event_id`
        INNER JOIN `approval_status` ON `event_feedback`.`approval_status` = `approval_status`.`approval_status_id`
        WHERE `event_feedback`.`user` = ?";
    $types = "s";
    $values = [$email];
    if (isset($tabStatus[$tab])) {
        $query .= " AND `event_feedback`.`approval_status` = ?";
        $types .= "i";
        $values[] = $tabStatus[$tab];
    } else {
        $tab = 'all';
    }
    $feedback_rs = Database::prepared($query . " ORDER BY `Added_datetime` DESC", $types, $values);

    dashboardStart($menuKey, 'feedback', 'My feedback', 'Feedback you shared and its review status');
?>

<?php echo tabsBar([['all', 'All', $counts['all']], ['pending', 'Pending', $counts['pending']], ['approved', 'Approved', $counts['approved']], ['rejected', 'Rejected', $counts['rejected']]], $tab, dashboardLink('feedback')); ?>

<section class="card overflow-hidden">
    <div class="px-6 py-5">
        <h4 class="text-neutral-900">Submitted feedback</h4>
    </div>

    <?php if ($feedback_rs->num_rows == 0) {
        echo emptyState('No feedback here', 'After an event, open My events → Past and tap "Give feedback".', 'Go to past events', "window.location='" . dashboardLink('events', 'tab=past') . "'", 'message');
    } else { ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left">
                <thead class="bg-neutral-50 text-xs font-semibold text-neutral-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-6 py-3">Event</th>
                        <th class="px-6 py-3">Your feedback</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Visibility</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100">
                    <?php while ($feedback = $feedback_rs->fetch_assoc()) { ?>
                        <tr class="align-top">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-neutral-900"><?php echo e($feedback['event_name']); ?></p>
                                <p class="text-xs text-neutral-500"><?php echo date('j M Y', strtotime($feedback['event_date'])); ?></p>
                            </td>
                            <td class="px-6 py-4 max-w-[360px]">
                                <p class="text-sm text-warning-500 tracking-widest"><?php echo str_repeat('★', (int)$feedback['rating']) . '<span class="text-neutral-300">' . str_repeat('★', 5 - (int)$feedback['rating']) . '</span>'; ?></p>
                                <p class="text-sm text-neutral-700 line-clamp-2"><?php echo e($feedback['feedback_content']); ?></p>
                            </td>
                            <td class="px-6 py-4 text-sm text-neutral-600 whitespace-nowrap"><?php echo date('j M Y', strtotime($feedback['Added_datetime'])); ?></td>
                            <td class="px-6 py-4"><?php echo badge($feedback['visibility'] == 'public' ? 'Public' : 'Private'); ?></td>
                            <td class="px-6 py-4"><?php echo badge($feedback['approval_status_name']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<?php dashboardEnd(); ?>
