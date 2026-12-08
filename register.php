<?php
// Already signed in: go straight to the dashboard
include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';
if (currentUser() != null) {
    header('Location: ' . dashboardFor(currentUser()['role_name']));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php'; ?>
</head>

<body>
    <?php
    // The 3 kinds of account people can create themselves (staff accounts are made by admins)
    // [role id, title, icon]
    $accountTypes = [
        [2, 'Student', 'user'],
        [3, 'External', 'users'],
        [5, 'Sponsor', 'briefcase'],
    ];

    // register.php?type=sponsor opens the form with "Sponsor" already picked
    $selectedType = 2;
    if (($_GET['type'] ?? '') == 'sponsor') {
        $selectedType = 5;
    } else if (($_GET['type'] ?? '') == 'external') {
        $selectedType = 3;
    }

    $gender_rs = Database::search("SELECT * FROM `gender`");
    $faculty_rs = Database::search("SELECT * FROM `faculty`");

    authLayoutStart('register', 'register');
    ?>

    <div class="flex flex-col gap-2">
        <h2 class="text-neutral-900">Create your account</h2>
        <p class="text-sm text-neutral-500" id="stepText">Step 1 of 2 · About you</p>
    </div>

    <!-- Progress bar: the second part turns orange on step 2 -->
    <div class="flex gap-2">
        <span class="h-1 flex-1 rounded-full bg-primary-600"></span>
        <span class="h-1 flex-1 rounded-full bg-neutral-200" id="stepBar2"></span>
    </div>

    <!-- Shown when the server finds a problem -->
    <?php echo formAlert(); ?>

    <!-- ========== Step 1: about you ========== -->
    <div id="step1" class="flex flex-col gap-5">
        <div>
            <p class="field-label">I am a</p>
            <div class="grid grid-cols-3 gap-3">
                <?php foreach ($accountTypes as $type) { ?>
                    <label class="flex flex-col items-center gap-2 p-3.5 rounded-xl border border-neutral-200 bg-white text-neutral-500 cursor-pointer has-checked:border-2 has-checked:border-primary-600 has-checked:bg-primary-50 has-checked:text-primary-700">
                        <input type="radio" name="usertype" value="<?php echo $type[0]; ?>" class="sr-only" onchange="userTypeChange();" <?php echo $type[0] == $selectedType ? 'checked' : ''; ?>>
                        <?php echo icon($type[2], 'w-[22px] h-[22px]'); ?>
                        <span class="text-sm font-semibold text-neutral-900"><?php echo $type[1]; ?></span>
                    </label>
                <?php } ?>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="fname" class="field-label">First name</label>
                <input type="text" id="fname" class="input" placeholder="Darshana">
                <p class="field-error hidden" id="fnameError"></p>
            </div>
            <div>
                <label for="lname" class="field-label">Last name</label>
                <input type="text" id="lname" class="input" placeholder="Wishwajith">
                <p class="field-error hidden" id="lnameError"></p>
            </div>
        </div>

        <div>
            <label for="regemail" class="field-label" id="emailLabel">University email</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?></span>
                <input type="email" id="regemail" class="input pl-10" placeholder="itt2023123@tec.rjt.ac.lk">
            </div>
            <p class="mt-1.5 text-xs text-neutral-500" id="emailHelper">Students must use their university email.</p>
            <p class="field-error hidden" id="regemailError"></p>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="dob" class="field-label">Date of birth</label>
                <input type="date" id="dob" class="input" max="<?php echo date('Y-m-d'); ?>">
                <p class="field-error hidden" id="dobError"></p>
            </div>
            <div>
                <label for="gender" class="field-label">Gender</label>
                <select id="gender" class="input">
                    <?php while ($gender = $gender_rs->fetch_assoc()) { ?>
                        <option value="<?php echo $gender['gender_id']; ?>"><?php echo ucwords($gender['gender_name']); ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <button class="btn btn-primary w-full" onclick="goToStep2();">Continue <?php echo icon('arrow-right', 'w-[18px] h-[18px]'); ?></button>
    </div>

    <!-- ========== Step 2: academic details and password ========== -->
    <div id="step2" class="hidden flex-col gap-5">
        <!-- Only students belong to a faculty -->
        <div id="studentFields" class="flex flex-col gap-5">
            <div>
                <label for="faculty" class="field-label">Faculty</label>
                <select id="faculty" class="input" onchange="loadDepartments(this.value);">
                    <option value="">Select your faculty</option>
                    <?php while ($faculty = $faculty_rs->fetch_assoc()) { ?>
                        <option value="<?php echo $faculty['faculty_id']; ?>"><?php echo ucwords($faculty['faculty_name']); ?></option>
                    <?php } ?>
                </select>
                <p class="field-error hidden" id="facultyError"></p>
            </div>
            <div>
                <label for="department" class="field-label">Department</label>
                <select id="department" class="input" disabled>
                    <option value="">Select a faculty first</option>
                </select>
                <p class="field-error hidden" id="departmentError"></p>
            </div>
        </div>

        <!-- Only sponsors give their company name -->
        <div id="organisationField" class="hidden">
            <label for="organisation" class="field-label">Organisation</label>
            <input type="text" id="organisation" class="input" placeholder="Your company name" maxlength="100">
            <p class="field-error hidden" id="organisationError"></p>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div id="regNumberField">
                <label for="regnumber" class="field-label">Registration no.</label>
                <input type="text" id="regnumber" class="input" placeholder="ITT/2023/123">
                <p class="field-error hidden" id="regnumberError"></p>
            </div>
            <div id="whatsappField">
                <label for="wanumber" class="field-label">WhatsApp</label>
                <input type="tel" id="wanumber" class="input" placeholder="0712345678" maxlength="10">
                <p class="field-error hidden" id="wanumberError"></p>
            </div>
        </div>

        <?php echo passwordField('regPassword', 'Create password', 'Enter a password', 'At least 8 characters with a number and a symbol.', true); ?>

        <div>
            <label class="flex items-start gap-2 text-sm text-neutral-700 cursor-pointer">
                <input type="checkbox" id="agreement" class="w-4 h-4 mt-0.5 accent-primary-600">
                <span>I agree to the <a href="terms-and-conditions.php" target="_blank" class="font-semibold text-primary-700 hover:underline">terms</a> and <a href="privacy-policy.php" target="_blank" class="font-semibold text-primary-700 hover:underline">privacy policy</a></span>
            </label>
            <p class="field-error hidden" id="agreementError"></p>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <button class="btn btn-outline" onclick="goToStep1();"><?php echo icon('arrow-left', 'w-[18px] h-[18px]'); ?> Back</button>
            <button class="btn btn-primary" id="registerBtn" onclick="register();">Create account</button>
        </div>
    </div>

    <p class="text-sm text-neutral-500">Already have an account? <a href="signin.php" class="font-semibold text-primary-700 hover:underline">Sign in</a></p>

    <?php authLayoutEnd(); ?>

    <script src="script.js"></script>
    <script src="api/register.js"></script>
</body>

</html>
