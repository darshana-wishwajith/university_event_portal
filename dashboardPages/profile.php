<?php
    // Profile (screen 04.09). Shared by the student, staff and sponsor dashboards.
    $email = $user['email'];

    $profile = Database::prepared("SELECT `user`.*, `gender`.`gender_name`, `faculty`.`faculty_name`, `department`.`department_name`, `user_status`.`user_status_name`
        FROM `user`
        INNER JOIN `gender` ON `user`.`gender_id` = `gender`.`gender_id`
        INNER JOIN `user_status` ON `user`.`status_id` = `user_status`.`user_status_id`
        LEFT JOIN `faculty` ON `user`.`faculty_id` = `faculty`.`faculty_id`
        LEFT JOIN `department` ON `user`.`department_id` = `department`.`department_id`
        WHERE `user`.`email` = ?", "s", [$email])->fetch_assoc();

    $name = $profile['f_name'] . ' ' . $profile['l_name'];

    // Line under the name: registration number, faculty and department for students
    $details = [];
    if ($profile['organisation']) {
        $details[] = $profile['organisation'];
    }
    if ($profile['registration_number']) {
        $details[] = $profile['registration_number'];
    }
    if ($profile['faculty_name']) {
        $details[] = ucwords($profile['faculty_name']);
    }
    if ($profile['department_name']) {
        $details[] = ucwords($profile['department_name']);
    }
    if (count($details) == 0) {
        $details[] = roleLabel($user['role_name']);
    }

    // Two numbers that fit each role
    if ($user['role_name'] == 'sponsor') {
        $stat1 = ['briefcase', 'Proposals sent', Database::prepared("SELECT COUNT(*) AS `total` FROM `sponsorship` WHERE `user_email` = ?", "s", [$email])->fetch_assoc()['total']];
        $stat2 = ['check-circle', 'Approved', Database::prepared("SELECT COUNT(*) AS `total` FROM `sponsorship` INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id` WHERE `user_email` = ? AND `approval_status` = 2", "s", [$email])->fetch_assoc()['total']];
    } else {
        $stat1 = ['calendar', 'Events attended', Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id` WHERE `user_email` = ? AND `status` = 'registered' AND `event_date` < CURDATE()", "s", [$email])->fetch_assoc()['total']];
        $stat2 = ['message', 'Reviews', Database::prepared("SELECT COUNT(*) AS `total` FROM `event_feedback` WHERE `user` = ?", "s", [$email])->fetch_assoc()['total']];
    }

    dashboardStart($menuKey, 'profile', 'Profile', 'Your public details');
?>

<section class="card flex flex-col sm:flex-row sm:items-center gap-6 p-7">
    <span class="flex items-center justify-center w-24 h-24 shrink-0 rounded-full bg-primary-100 text-primary-700 text-3xl font-bold"><?php echo e(initials($name)); ?></span>
    <div class="flex-1 flex flex-col gap-2">
        <h2 class="text-neutral-900"><?php echo e($name); ?></h2>
        <p class="text-sm text-neutral-500"><?php echo e(implode(' · ', $details)); ?></p>
        <div class="flex gap-2"><?php echo badge($profile['user_status_name'] == 'active' ? 'Active' : 'Inactive'); ?> <?php echo badge(roleLabel($user['role_name'])); ?></div>
    </div>
    <a href="<?php echo dashboardLink('settings'); ?>" class="btn btn-outline"><?php echo icon('edit', 'w-[18px] h-[18px]'); ?> Edit profile</a>
</section>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <section class="card flex flex-col gap-5 p-6">
        <h4 class="text-neutral-900">Personal details</h4>
        <dl class="flex flex-col gap-3 text-sm">
            <?php
            $rows = [
                'Email' => $profile['email'],
                'Phone' => $profile['whatsapp_number'],
                'Date of birth' => date('j M Y', strtotime($profile['dob'])),
                'Gender' => ucfirst($profile['gender_name']),
                'Member since' => date('M Y', strtotime($profile['created_at'])),
            ];
            foreach ($rows as $label => $value) { ?>
                <div class="flex justify-between gap-3">
                    <dt class="text-neutral-500"><?php echo $label; ?></dt>
                    <dd class="font-semibold text-neutral-900 text-right break-all"><?php echo e($value); ?></dd>
                </div>
            <?php } ?>
        </dl>
    </section>

    <section class="card flex flex-col gap-5 p-6">
        <h4 class="text-neutral-900">Activity</h4>
        <div class="grid grid-cols-2 gap-4">
            <?php echo statCard($stat1[0], $stat1[1], $stat1[2]); ?>
            <?php echo statCard($stat2[0], $stat2[1], $stat2[2]); ?>
        </div>
    </section>
</div>

<?php dashboardEnd(); ?>
