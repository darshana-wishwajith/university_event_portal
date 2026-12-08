<?php
    // Manage users (screens 08.02 list, 08.03 details drawer and 08.04 deactivate popup)
    $search = trim($_GET['q'] ?? '');

    // Tab name => [label, extra WHERE condition]
    $tabs = [
        'all' => ['All', "1 = 1"],
        'students' => ['Students', "`user_role`.`role_name` = 'internal student'"],
        'external' => ['External', "`user_role`.`role_name` = 'external user'"],
        'staff' => ['Staff', "`user_role`.`role_name` = 'staff member'"],
        'sponsors' => ['Sponsors', "`user_role`.`role_name` = 'sponsor'"],
        'pending' => ['Pending approval', "`user`.`status_id` = 3"],
    ];
    $tab = $_GET['tab'] ?? 'all';
    if (!isset($tabs[$tab])) {
        $tab = 'all';
    }

    $fromSql = " FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`";
    $tabBar = [];
    foreach ($tabs as $tabName => $info) {
        $count = Database::prepared("SELECT COUNT(*) AS `total`" . $fromSql . " WHERE " . $info[1], "", [])->fetch_assoc()['total'];
        $tabBar[] = [$tabName, $info[0], $count];
    }
    $activeCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `user` WHERE `status_id` = 1", "", [])->fetch_assoc()['total'];

    // Search by name, email or registration number
    $where = " WHERE " . $tabs[$tab][1];
    $types = "";
    $values = [];
    if ($search != '') {
        $where .= " AND (CONCAT(`user`.`f_name`, ' ', `user`.`l_name`) LIKE ? OR `user`.`email` LIKE ? OR `user`.`registration_number` LIKE ?)";
        $types = "sss";
        $values = ['%' . $search . '%', '%' . $search . '%', '%' . $search . '%'];
    }

    // 20 people on each page
    $perPage = 20;
    $total = Database::prepared("SELECT COUNT(*) AS `total`" . $fromSql . $where, $types, $values)->fetch_assoc()['total'];
    $pageNumber = max(1, (int)($_GET['p'] ?? 1));
    $offset = ($pageNumber - 1) * $perPage;

    $user_rs = Database::prepared("SELECT `user`.`email`, `user`.`f_name`, `user`.`l_name`, `user`.`organisation`, `user`.`registration_number`, `user`.`whatsapp_number`,
            `user`.`status_id`, `user`.`created_at`, `user_role`.`role_name`, `faculty`.`faculty_name`, `department`.`department_name`,
            (SELECT COUNT(*) FROM `event_registration` r WHERE r.`user_email` = `user`.`email` AND r.`status` = 'registered') AS `event_count`,
            (SELECT COUNT(*) FROM `event_feedback` f WHERE f.`user` = `user`.`email`) AS `feedback_count`"
        . $fromSql . "
        LEFT JOIN `faculty` ON `user`.`faculty_id` = `faculty`.`faculty_id`
        LEFT JOIN `department` ON `user`.`department_id` = `department`.`department_id`"
        . $where . " ORDER BY `user`.`created_at` DESC LIMIT $perPage OFFSET $offset", $types, $values);

    $statusNames = [1 => 'Active', 2 => 'Inactive', 3 => 'Pending'];
    $faculty_rs = Database::prepared("SELECT * FROM `faculty` ORDER BY `faculty_id`", "", []);

    dashboardStart($menuKey, 'users', 'Users', number_format($total) . ' accounts &middot; ' . number_format($activeCount) . ' active');
    $listLink = dashboardLink('users', 'tab=' . $tab . '&q=' . urlencode($search));
?>

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <?php echo tabsBar($tabBar, $tab, dashboardLink('users', 'q=' . urlencode($search))); ?>
    <div class="flex gap-3">
        <a href="backend/exportUsers.php?tab=<?php echo $tab; ?>" class="btn btn-outline"><?php echo icon('download', 'w-[18px] h-[18px]'); ?> Export</a>
        <button class="btn btn-primary" onclick="openModal('addUserModal');"><?php echo icon('plus', 'w-[18px] h-[18px]'); ?> Add staff</button>
    </div>
</div>

<section class="card overflow-hidden">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-5">
        <h4 class="text-neutral-900">All users</h4>
        <form method="get" class="relative">
            <input type="hidden" name="page" value="users">
            <input type="hidden" name="tab" value="<?php echo $tab; ?>">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
            <label for="q" class="sr-only">Search users</label>
            <input type="search" id="q" name="q" class="input pl-10 sm:w-72" placeholder="Search name, email or ID" value="<?php echo e($search); ?>">
        </form>
    </div>

    <?php if ($user_rs->num_rows == 0) {
        echo emptyState('No users found', 'Try another search or tab.', null, null, 'users');
    } else { ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-sm">
                <thead>
                    <tr class="bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">
                        <th class="px-6 py-3">Name</th><th class="px-6 py-3">Department</th><th class="px-6 py-3">Role</th><th class="px-6 py-3">Status</th><th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($person = $user_rs->fetch_assoc()) {
                        $name = $person['f_name'] . ' ' . $person['l_name'];
                        if ($person['role_name'] == 'sponsor') {
                            $unit = $person['organisation'] ?? 'Sponsor';
                        } else if ($person['department_name']) {
                            $unit = ucwords($person['department_name']);
                        } else if ($person['role_name'] == 'external user') {
                            $unit = 'External';
                        } else {
                            $unit = '-';
                        }
                        // Data for the details drawer
                        $data = [
                            'email' => $person['email'],
                            'name' => $name,
                            'role' => $person['role_name'],
                            'roleLabel' => roleLabel($person['role_name']),
                            'status' => $person['status_id'],
                            'statusName' => $statusNames[$person['status_id']],
                            'facts' => [
                                'Role' => roleLabel($person['role_name']),
                                'Registration no.' => $person['registration_number'] ?? '-',
                                'Faculty' => $person['faculty_name'] ? ucwords($person['faculty_name']) : ($person['organisation'] ?? '-'),
                                'Phone' => $person['whatsapp_number'],
                                'Joined' => date('j M Y', strtotime($person['created_at'])),
                                'Events registered' => $person['event_count'],
                                'Feedback given' => $person['feedback_count'],
                            ],
                        ]; ?>
                        <tr class="border-t border-neutral-100 hover:bg-neutral-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-primary-100 text-primary-700 text-xs font-bold"><?php echo e(initials($name)); ?></span>
                                    <div>
                                        <p class="font-semibold text-neutral-900"><?php echo e($name); ?></p>
                                        <p class="text-xs text-neutral-500"><?php echo e($person['email']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-neutral-700"><?php echo e($unit); ?></td>
                            <td class="px-6 py-4 text-neutral-700"><?php echo e(roleLabel($person['role_name'])); ?></td>
                            <td class="px-6 py-4"><?php echo badge($statusNames[$person['status_id']]); ?></td>
                            <td class="px-6 py-4 text-right"><button class="btn btn-sm btn-outline" data-user="<?php echo e(json_encode($data)); ?>" onclick="openUserDrawer(this);">View</button></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Page numbers -->
        <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-neutral-100 text-sm">
            <span class="text-neutral-500">Showing <?php echo $offset + 1; ?>&ndash;<?php echo $offset + $user_rs->num_rows; ?> of <?php echo $total; ?></span>
            <div class="flex gap-2">
                <?php if ($pageNumber > 1) { ?>
                    <a href="<?php echo e($listLink . '&p=' . ($pageNumber - 1)); ?>" class="btn btn-sm btn-outline"><?php echo icon('chevron-left', 'w-4 h-4'); ?> Previous</a>
                <?php } ?>
                <?php if ($offset + $perPage < $total) { ?>
                    <a href="<?php echo e($listLink . '&p=' . ($pageNumber + 1)); ?>" class="btn btn-sm btn-outline">Next <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</section>

<!-- Details drawer (08.03). It slides in from the right and is filled by openUserDrawer() in api/superAdmin.js -->
<div id="userDrawer" data-modal class="hidden fixed inset-0 z-50 justify-end bg-neutral-900/50" onclick="if (event.target === this) closeModal('userDrawer');">
    <aside class="flex flex-col gap-6 w-full max-w-[460px] h-full overflow-y-auto p-7 bg-white shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-neutral-900">User details</h3>
            <button class="icon-btn" onclick="closeModal('userDrawer');" aria-label="Close"><?php echo icon('x', 'w-5 h-5'); ?></button>
        </div>
        <div class="flex items-center gap-4">
            <span class="flex items-center justify-center w-16 h-16 shrink-0 rounded-full bg-primary-100 text-primary-700 text-xl font-bold" id="drawerInitials"></span>
            <div class="min-w-0">
                <h4 class="text-neutral-900" id="drawerName"></h4>
                <p class="text-sm text-neutral-500 break-all" id="drawerEmail"></p>
                <div class="mt-1" id="drawerBadge"></div>
            </div>
        </div>
        <dl class="flex flex-col gap-3 text-sm" id="drawerFacts"></dl>
        <div>
            <label for="drawerRole" class="field-label">Change role</label>
            <div class="flex gap-2">
                <select id="drawerRole" class="input">
                    <option value="internal student">Student</option>
                    <option value="external user">External user</option>
                    <option value="staff member">Academic staff</option>
                    <option value="sponsor">Sponsor</option>
                </select>
                <button class="btn btn-outline" onclick="changeUserRole(this);">Save</button>
            </div>
        </div>
        <div class="flex-1"></div>
        <!-- Pending sponsors get Approve, others get Reset password and Deactivate / Activate -->
        <div class="grid grid-cols-2 gap-3">
            <button class="btn btn-outline" id="resetPasswordBtn" onclick="resetUserPassword(this);"><?php echo icon('lock', 'w-[18px] h-[18px]'); ?> Reset password</button>
            <button class="btn btn-danger" id="deactivateBtn" onclick="openModal('deactivateModal');"><?php echo icon('x', 'w-[18px] h-[18px]'); ?> Deactivate</button>
            <button class="btn btn-success hidden" id="activateBtn" onclick="setUserStatus(1, this);"><?php echo icon('check', 'w-[18px] h-[18px]'); ?> <span id="activateText">Activate</span></button>
        </div>
    </aside>
</div>

<!-- Deactivate popup (08.04) -->
<div id="deactivateModal" data-modal class="hidden fixed inset-0 z-[60] items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('deactivateModal');">
    <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
        <span class="flex items-center justify-center w-14 h-14 rounded-full bg-danger-50 text-danger-600"><?php echo icon('alert-triangle', 'w-[26px] h-[26px]'); ?></span>
        <h3 class="text-neutral-900" id="deactivateTitle">Deactivate this user?</h3>
        <p class="text-sm text-neutral-600">They won't be able to sign in or register for events. Their tickets and feedback stay on record. You can reactivate the account later.</p>
        <div class="grid grid-cols-2 gap-3 w-full">
            <button class="btn btn-outline" onclick="closeModal('deactivateModal');">Cancel</button>
            <button class="btn btn-danger" onclick="setUserStatus(2, this);">Deactivate account</button>
        </div>
    </div>
</div>

<!-- Add staff popup. Staff can't sign up themselves, so the super admin makes their account. -->
<div id="addUserModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('addUserModal');">
    <div class="flex flex-col gap-5 w-full max-w-[560px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
        <div>
            <h3 class="text-neutral-900">Add a staff member</h3>
            <p class="text-sm text-neutral-500">We email them a temporary password. They can change it in Settings.</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="newFname" class="field-label">First name</label>
                <input type="text" id="newFname" class="input" maxlength="45">
                <p class="field-error hidden" id="newFnameError"></p>
            </div>
            <div>
                <label for="newLname" class="field-label">Last name</label>
                <input type="text" id="newLname" class="input" maxlength="45">
                <p class="field-error hidden" id="newLnameError"></p>
            </div>
        </div>
        <div>
            <label for="newEmail" class="field-label">University email</label>
            <input type="email" id="newEmail" class="input" maxlength="100" placeholder="name@rjt.ac.lk">
            <p class="field-error hidden" id="newEmailError"></p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="newPhone" class="field-label">Phone</label>
                <input type="tel" id="newPhone" class="input" maxlength="10" placeholder="0712345678">
                <p class="field-error hidden" id="newPhoneError"></p>
            </div>
            <div>
                <label for="newDob" class="field-label">Date of birth</label>
                <input type="date" id="newDob" class="input">
                <p class="field-error hidden" id="newDobError"></p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="newGender" class="field-label">Gender</label>
                <select id="newGender" class="input"><option value="1">Male</option><option value="2">Female</option></select>
            </div>
            <div>
                <label for="newFaculty" class="field-label">Faculty</label>
                <select id="newFaculty" class="input">
                    <?php while ($faculty = $faculty_rs->fetch_assoc()) { ?>
                        <option value="<?php echo $faculty['faculty_id']; ?>"><?php echo e(ucwords($faculty['faculty_name'])); ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <button class="btn btn-outline" onclick="closeModal('addUserModal');">Cancel</button>
            <button class="btn btn-primary" onclick="addStaffUser(this);"><?php echo icon('plus', 'w-[18px] h-[18px]'); ?> Create account</button>
        </div>
    </div>
</div>

<?php dashboardEnd(); ?>
