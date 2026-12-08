<?php
    // Admins (screens 08.05 list and 08.06 add admin popup)
    $search = trim($_GET['q'] ?? '');

    $query = "SELECT `admin`.`email`, `admin`.`name`, `admin`.`organising_unit`, `admin`.`is_active`, `user_role`.`role_name`,
            (SELECT COUNT(*) FROM `event` WHERE `event`.`created_by` = `admin`.`email`) AS `event_count`
        FROM `admin` INNER JOIN `user_role` ON `admin`.`user_role_id` = `user_role`.`role_id`";
    if ($search != '') {
        $admin_rs = Database::prepared($query . " WHERE `admin`.`name` LIKE ? OR `admin`.`organising_unit` LIKE ? ORDER BY `admin`.`name`", "ss", ['%' . $search . '%', '%' . $search . '%']);
    } else {
        $admin_rs = Database::prepared($query . " ORDER BY `user_role`.`role_name` DESC, `admin`.`name`", "", []);
    }

    $unitCount = Database::prepared("SELECT COUNT(DISTINCT `organising_unit`) AS `total` FROM `admin` WHERE `is_active` = 1", "", [])->fetch_assoc()['total'];
    $activeCount = Database::prepared("SELECT COUNT(*) AS `total` FROM `admin` WHERE `is_active` = 1", "", [])->fetch_assoc()['total'];

    dashboardStart($menuKey, 'admins', 'Admins', $activeCount . ' admins across ' . $unitCount . ' organising units');
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form method="get" class="relative">
        <input type="hidden" name="page" value="admins">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('search', 'w-[18px] h-[18px]'); ?></span>
        <label for="q" class="sr-only">Search admins</label>
        <input type="search" id="q" name="q" class="input pl-10 sm:w-72" placeholder="Search admins" value="<?php echo e($search); ?>">
    </form>
    <button class="btn btn-primary" onclick="openModal('addAdminModal');"><?php echo icon('plus', 'w-[18px] h-[18px]'); ?> Add admin</button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php while ($admin = $admin_rs->fetch_assoc()) {
        $isSuper = $admin['role_name'] == 'super admin'; ?>
        <div class="card flex flex-col gap-4 p-5">
            <div class="flex items-center gap-3">
                <span class="flex items-center justify-center w-11 h-11 shrink-0 rounded-full bg-primary-100 text-primary-700 text-sm font-bold"><?php echo e(initials($admin['name'])); ?></span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-neutral-900 truncate"><?php echo e($admin['name']); ?></p>
                    <p class="text-xs text-neutral-500 truncate"><?php echo e($admin['organising_unit'] ?? 'No unit yet'); ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <?php echo badge($admin['is_active'] ? 'Active' : 'Inactive'); ?>
                    <span class="text-xs text-neutral-500"><?php echo $isSuper ? 'All events' : $admin['event_count'] . ' event' . ($admin['event_count'] == 1 ? '' : 's'); ?></span>
                </div>
                <!-- The super admin can't switch off their own account -->
                <?php if (!$isSuper) { ?>
                    <button class="btn btn-sm <?php echo $admin['is_active'] ? 'btn-ghost text-danger-700' : 'btn-outline'; ?>" onclick="setAdminActive('<?php echo e($admin['email']); ?>', <?php echo $admin['is_active'] ? 0 : 1; ?>, this);">
                        <?php echo $admin['is_active'] ? 'Switch off' : 'Switch on'; ?>
                    </button>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>

<!-- Add admin popup (08.06) -->
<div id="addAdminModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('addAdminModal');">
    <div class="flex flex-col gap-5 w-full max-w-[560px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
        <div>
            <h3 class="text-neutral-900">Add admin</h3>
            <p class="text-sm text-neutral-500">Admins manage events for their unit. They can't manage user accounts. We email them a temporary password.</p>
        </div>
        <div>
            <label for="adminName" class="field-label">Full name</label>
            <input type="text" id="adminName" class="input" maxlength="45" placeholder="e.g. Navodya Herath">
            <p class="field-error hidden" id="adminNameError"></p>
        </div>
        <div>
            <label for="adminEmail" class="field-label">Email</label>
            <input type="email" id="adminEmail" class="input" maxlength="100" placeholder="name@rjt.ac.lk">
            <p class="field-error hidden" id="adminEmailError"></p>
        </div>
        <div>
            <label for="adminUnit" class="field-label">Organising unit</label>
            <input type="text" id="adminUnit" class="input" maxlength="80" placeholder="e.g. Sports Council" list="unitList">
            <!-- Suggestions while typing -->
            <datalist id="unitList">
                <option value="Faculty of Technology"><option value="Faculty of Management"><option value="Faculty of Applied Sciences">
                <option value="Sports Council"><option value="Film Society"><option value="Career Guidance Unit"><option value="Art Circle">
            </datalist>
            <p class="field-error hidden" id="adminUnitError"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button class="btn btn-outline" onclick="closeModal('addAdminModal');">Cancel</button>
            <button class="btn btn-primary" onclick="addAdmin(this);"><?php echo icon('check', 'w-[18px] h-[18px]'); ?> Make admin</button>
        </div>
    </div>
</div>

<?php dashboardEnd(); ?>
