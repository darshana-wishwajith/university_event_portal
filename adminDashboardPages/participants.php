<?php
    // Participants of one event (screens 07.06 list with export and 07.07 invite popup)
    $managed = managedEventIds($user);

    // The event to show: from ?event=, or the newest event this admin manages
    $eventId = (int)($_GET['event'] ?? 0);
    if (!in_array($eventId, $managed)) {
        $latest = Database::prepared("SELECT `event_id` FROM `event` WHERE `event_id` IN " . idList($managed) . " ORDER BY `event_date` DESC LIMIT 1", "", [])->fetch_assoc();
        $eventId = $latest['event_id'] ?? 0;
    }

    if ($eventId == 0) {
        dashboardStart($menuKey, 'participants', 'Participants');
        echo '<div class="card">' . emptyState('No events yet', 'Create an event and its participants will be listed here.', 'Create event', "window.location='" . dashboardLink('eventForm') . "'", 'users') . '</div>';
        dashboardEnd();
        return; // stop this page here
    }

    $event = Database::prepared("SELECT * FROM `event` WHERE `event_id` = ?", "i", [$eventId])->fetch_assoc();
    $search = trim($_GET['q'] ?? '');
    $type = $_GET['type'] ?? '';

    // Build the WHERE part step by step
    $where = " WHERE `event_registration`.`event_event_id` = ? AND `event_registration`.`status` = 'registered'";
    $types = "i";
    $values = [$eventId];
    if ($search != '') {
        $where .= " AND (`user`.`f_name` LIKE ? OR `user`.`l_name` LIKE ? OR `user`.`email` LIKE ?)";
        $types .= "sss";
        array_push($values, '%' . $search . '%', '%' . $search . '%', '%' . $search . '%');
    }
    if ($type == 'student' || $type == 'external') {
        $where .= " AND `user_role`.`role_name` = ?";
        $types .= "s";
        $values[] = $type == 'student' ? 'internal student' : 'external user';
    }

    $participant_rs = Database::prepared("SELECT `user`.`email`, `user`.`f_name`, `user`.`l_name`, `user`.`registration_number`, `user`.`whatsapp_number`,
            `user_role`.`role_name`, `event_registration`.`registered_date`, `event_registration`.`checked_in`, `event_ticket`.`ticket_code`
        FROM `event_registration`
        INNER JOIN `user` ON `event_registration`.`user_email` = `user`.`email`
        INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
        LEFT JOIN `event_ticket` ON `event_ticket`.`ticket_user_id` = `user`.`email` AND `event_ticket`.`ticket_event_id` = `event_registration`.`event_event_id` AND `event_ticket`.`ticket_validity` = 1
        $where ORDER BY `event_registration`.`registered_date` DESC", $types, $values);

    dashboardStart($menuKey, 'participants', 'Participants', e($event['event_name']) . ' &middot; ' . $participant_rs->num_rows . ' registered');
?>

<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <form method="get" class="flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="page" value="participants">
        <label for="event" class="sr-only">Event</label>
        <select id="event" name="event" class="input sm:w-64" onchange="this.form.submit();"><?php echo eventOptions($user, $eventId, ''); ?></select>
        <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
            <label for="q" class="sr-only">Search participants</label>
            <input type="search" id="q" name="q" class="input pl-10" placeholder="Search participants" value="<?php echo e($search); ?>">
        </div>
        <label for="type" class="sr-only">Type</label>
        <select id="type" name="type" class="input sm:w-40" onchange="this.form.submit();">
            <option value="">All types</option>
            <option value="student" <?php echo $type == 'student' ? 'selected' : ''; ?>>Students</option>
            <option value="external" <?php echo $type == 'external' ? 'selected' : ''; ?>>External</option>
        </select>
    </form>
    <div class="flex gap-3">
        <a href="backend/exportParticipants.php?event=<?php echo $eventId; ?>" class="btn btn-outline"><?php echo icon('download', 'w-[18px] h-[18px]'); ?> Export CSV</a>
        <button class="btn btn-primary" onclick="openModal('inviteModal');"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?> Invite staff</button>
    </div>
</div>

<section class="card overflow-hidden">
    <div class="px-6 py-5">
        <h4 class="text-neutral-900">Registered participants</h4>
        <p class="text-xs text-neutral-500">Ticket status and contact details</p>
    </div>
    <?php if ($participant_rs->num_rows == 0) {
        echo emptyState('No participants found', $search != '' || $type != '' ? 'Try another search or type.' : 'Nobody has registered for this event yet.', null, null, 'users');
    } else { ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-sm">
                <thead>
                    <tr class="bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                        <th class="px-6 py-3">Name</th><th class="px-6 py-3">Type</th><th class="px-6 py-3">Ticket</th><th class="px-6 py-3">Registered</th><th class="px-6 py-3">Attendance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($person = $participant_rs->fetch_assoc()) { ?>
                        <tr class="border-t border-neutral-100 hover:bg-neutral-50">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-neutral-900"><?php echo e($person['f_name'] . ' ' . $person['l_name']); ?></p>
                                <p class="text-xs text-neutral-500"><?php echo e($person['email']); ?> &middot; <?php echo e($person['whatsapp_number']); ?></p>
                            </td>
                            <td class="px-6 py-4 text-neutral-700"><?php echo $person['role_name'] == 'internal student' ? 'Student' . ($person['registration_number'] ? '<br><span class="text-xs text-neutral-500">' . e($person['registration_number']) . '</span>' : '') : 'External'; ?></td>
                            <td class="px-6 py-4 font-mono text-xs text-neutral-700"><?php echo e($person['ticket_code'] ?? '-'); ?></td>
                            <td class="px-6 py-4 text-neutral-600 whitespace-nowrap"><?php echo date('j M Y', strtotime($person['registered_date'])); ?></td>
                            <td class="px-6 py-4">
                                <!-- Click to mark the person as present (or undo it) -->
                                <button class="btn btn-sm <?php echo $person['checked_in'] ? 'btn-success' : 'btn-outline'; ?>" onclick="toggleCheckIn(<?php echo $eventId; ?>, '<?php echo e($person['email']); ?>', this);">
                                    <?php echo $person['checked_in'] ? icon('check', 'w-4 h-4') . ' Checked in' : 'Check in'; ?>
                                </button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</section>

<?php echo inviteStaffModal($eventId, $event['event_name']); ?>

<?php dashboardEnd(); ?>
