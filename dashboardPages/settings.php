<?php
    // Settings (screen 04.10): edit profile, change password and email choices.
    // Shared by every dashboard. Admins only have a name and a password.
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php';

    $isAdmin = in_array($user['role_name'], ['admin', 'super admin']);

    if ($isAdmin) {
        $profile = Database::prepared("SELECT * FROM `admin` WHERE `email` = ?", "s", [$user['email']])->fetch_assoc();
    } else {
        $profile = Database::prepared("SELECT * FROM `user` WHERE `email` = ?", "s", [$user['email']])->fetch_assoc();

        // Students can move to another department of their faculty
        if ($profile['faculty_id']) {
            $department_rs = Database::prepared("SELECT * FROM `department` WHERE `faculty` = ?", "i", [$profile['faculty_id']]);
        }
    }

    dashboardStart($menuKey, 'settings', 'Settings', 'Manage your profile, password and notifications');
?>

<?php echo formAlert('settingsAlert', 'success'); ?>

<div class="grid grid-cols-1 lg:grid-cols-2 items-start gap-6">
    <!-- Edit profile -->
    <section class="card flex flex-col gap-5 p-6">
        <div>
            <h4 class="text-neutral-900">Edit profile</h4>
            <p class="text-xs text-neutral-500"><?php echo $isAdmin ? 'Your name is shown to other admins.' : 'This information appears on your tickets.'; ?></p>
        </div>

        <?php if ($isAdmin) { ?>
            <div>
                <label for="adminName" class="field-label">Name</label>
                <input type="text" id="adminName" class="input" value="<?php echo e($profile['name']); ?>">
                <p class="field-error hidden" id="adminNameError"></p>
            </div>
        <?php } else { ?>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="fname" class="field-label">First name</label>
                    <input type="text" id="fname" class="input" value="<?php echo e($profile['f_name']); ?>">
                    <p class="field-error hidden" id="fnameError"></p>
                </div>
                <div>
                    <label for="lname" class="field-label">Last name</label>
                    <input type="text" id="lname" class="input" value="<?php echo e($profile['l_name']); ?>">
                    <p class="field-error hidden" id="lnameError"></p>
                </div>
            </div>
            <div>
                <label for="phone" class="field-label">Phone</label>
                <input type="tel" id="phone" class="input" maxlength="10" value="<?php echo e($profile['whatsapp_number']); ?>">
                <p class="field-error hidden" id="phoneError"></p>
            </div>
            <?php if ($user['role_name'] == 'sponsor') { ?>
                <div>
                    <label for="organisation" class="field-label">Organisation</label>
                    <input type="text" id="organisation" class="input" maxlength="100" value="<?php echo e($profile['organisation']); ?>">
                    <p class="field-error hidden" id="organisationError"></p>
                </div>
            <?php } ?>
            <?php if (isset($department_rs)) { ?>
                <div>
                    <label for="department" class="field-label">Department</label>
                    <select id="department" class="input">
                        <?php while ($department = $department_rs->fetch_assoc()) { ?>
                            <option value="<?php echo $department['department_id']; ?>" <?php echo $department['department_id'] == $profile['department_id'] ? 'selected' : ''; ?>><?php echo ucwords($department['department_name']); ?><?php echo $department['short_name'] ? ' (' . $department['short_name'] . ')' : ''; ?></option>
                        <?php } ?>
                    </select>
                </div>
            <?php } ?>
        <?php } ?>

        <div class="flex justify-end gap-3">
            <button class="btn btn-ghost" onclick="location.reload();">Cancel</button>
            <button class="btn btn-primary" id="saveProfileBtn" onclick="saveProfile();">Save changes</button>
        </div>
    </section>

    <!-- Change password -->
    <section class="card flex flex-col gap-5 p-6">
        <div>
            <h4 class="text-neutral-900">Change password</h4>
            <p class="text-xs text-neutral-500">Use at least 8 characters with a number and a symbol.</p>
        </div>
        <?php echo passwordField('currentPassword', 'Current password', 'Your current password'); ?>
        <?php echo passwordField('newPassword', 'New password', 'Enter a new password', 'At least 8 characters with a number and a symbol.', true); ?>
        <?php echo passwordField('confirmPassword', 'Confirm new password', 'Type the new password again'); ?>
        <button class="btn btn-primary" id="changePasswordBtn" onclick="changePassword();">Update password</button>
    </section>
</div>

<?php if (!$isAdmin) { ?>
    <!-- Email choices -->
    <section class="card flex flex-col gap-4 p-6">
        <h4 class="text-neutral-900">Notifications</h4>
        <?php
        $choices = [
            'email_reminders' => 'Email reminders 24 h before events',
            'new_event_alerts' => 'New events in my faculty',
        ];
        foreach ($choices as $column => $label) { ?>
            <label class="flex items-center justify-between gap-3 cursor-pointer">
                <span class="text-sm text-neutral-800"><?php echo $label; ?></span>
                <!-- A checkbox styled as an on/off switch -->
                <input type="checkbox" id="<?php echo $column; ?>" class="peer sr-only" onchange="savePreference('<?php echo $column; ?>', this.checked);" <?php echo $profile[$column] == 1 ? 'checked' : ''; ?>>
                <span class="relative w-11 h-6 rounded-full bg-neutral-200 transition-colors peer-checked:bg-primary-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:after:translate-x-5"></span>
            </label>
        <?php } ?>
    </section>
<?php } ?>

<script>
    // Save the profile card
    function saveProfile() {
        const button = document.getElementById("saveProfileBtn");
        const data = { action: "profile" };

        <?php if ($isAdmin) { ?>
            clearFieldError("adminName");
            data.name = document.getElementById("adminName").value;
        <?php } else { ?>
            ["fname", "lname", "phone", "organisation"].forEach(clearFieldError);
            data.fname = document.getElementById("fname").value;
            data.lname = document.getElementById("lname").value;
            data.phone = document.getElementById("phone").value;
            if (document.getElementById("organisation")) {
                data.organisation = document.getElementById("organisation").value;
            }
            if (document.getElementById("department")) {
                data.department = document.getElementById("department").value;
            }
        <?php } ?>

        setButtonLoading(button, true, "Saving...");
        sendToServer("backend/profileProcess.php", data, function (result) {
            setButtonLoading(button, false);
            showSettingsResult(result);
        });
    }

    // Save a new password
    function changePassword() {
        const button = document.getElementById("changePasswordBtn");
        ["currentPassword", "newPassword", "confirmPassword"].forEach(clearFieldError);

        if (document.getElementById("newPassword").value != document.getElementById("confirmPassword").value) {
            setFieldError("confirmPassword", "Passwords do not match.");
            return;
        }

        const data = {
            action: "password",
            currentPassword: document.getElementById("currentPassword").value,
            newPassword: document.getElementById("newPassword").value,
        };

        setButtonLoading(button, true, "Saving...");
        sendToServer("backend/profileProcess.php", data, function (result) {
            setButtonLoading(button, false);
            showSettingsResult(result);
            if (result.success) {
                ["currentPassword", "newPassword", "confirmPassword"].forEach(function (id) {
                    document.getElementById(id).value = "";
                });
                passwordStrength("newPassword");
            }
        });
    }

    // Save one on/off email choice as soon as it changes
    function savePreference(column, isOn) {
        sendToServer("backend/profileProcess.php", { action: "preference", column: column, value: isOn ? 1 : 0 }, showSettingsResult);
    }

    // Show the green message, or the errors under the fields
    function showSettingsResult(result) {
        if (result.success) {
            showFormAlert("settingsAlert", "Saved", result.message);
            window.scrollTo({ top: 0, behavior: "smooth" });
        } else if (result.errors) {
            for (const field in result.errors) {
                setFieldError(field, result.errors[field]);
            }
        } else {
            alert(result.message);
        }
    }
</script>

<?php dashboardEnd(); ?>
