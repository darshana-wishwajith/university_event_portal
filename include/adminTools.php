<?php
    // Helpers shared by the admin and super admin dashboards and their backends
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php';

    // True for the super admin, who can see and manage every event
    function isSuperAdmin($user) {
        return $user['role_name'] == 'super admin';
    }

    // The ids of the events this admin manages.
    // An admin manages the events they created. The super admin manages all events.
    function managedEventIds($user) {
        if (isSuperAdmin($user)) {
            $event_rs = Database::prepared("SELECT `event_id` FROM `event`", "", []);
        } else {
            $event_rs = Database::prepared("SELECT `event_id` FROM `event` WHERE `created_by` = ?", "s", [$user['email']]);
        }
        $ids = [];
        while ($row = $event_rs->fetch_assoc()) {
            $ids[] = (int)$row['event_id'];
        }
        return $ids;
    }

    // Turn a list of ids into SQL like "(1, 2, 3)" for an IN (...) check.
    // The ids are numbers we made ourselves, so this is safe. An empty list gives "(0)", which matches nothing.
    function idList($ids) {
        if (count($ids) == 0) {
            return "(0)";
        }
        return "(" . implode(", ", array_map('intval', $ids)) . ")";
    }

    // Can this admin manage this event?
    function canManageEvent($user, $eventId) {
        return in_array((int)$eventId, managedEventIds($user));
    }

    // Save one line in the activity log that the super admin reads (screen 08.05)
    function logActivity($user, $action, $target, $iconName = 'info') {
        Database::prepared("INSERT INTO `activity_log` (`actor_email`, `actor_name`, `action`, `target`, `icon`) VALUES (?, ?, ?, ?, ?)",
            "sssss", [$user['email'], displayName($user), $action, mb_substr($target, 0, 150), $iconName]);
    }

    // A <select> list of the events this admin manages. Used by filters and forms.
    function eventOptions($user, $selectedId = 0, $firstOption = 'All events') {
        $event_rs = Database::prepared("SELECT `event_id`, `event_name`, `event_date` FROM `event` WHERE `event_id` IN " . idList(managedEventIds($user)) . " ORDER BY `event_date` DESC", "", []);
        $html = $firstOption != '' ? '<option value="0">' . e($firstOption) . '</option>' : '';
        while ($event = $event_rs->fetch_assoc()) {
            $html .= '<option value="' . $event['event_id'] . '" ' . ($event['event_id'] == $selectedId ? 'selected' : '') . '>'
                . e($event['event_name']) . ' &middot; ' . date('j M Y', strtotime($event['event_date'])) . '</option>';
        }
        return $html;
    }

    // Small popup with a question and two buttons, used for "Delete?" questions.
    // The confirm button calls the JavaScript in $action.
    function confirmModal($id, $title, $text, $buttonText, $action, $iconName = 'trash') {
        return '<div id="' . $id . '" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal(\'' . $id . '\');">
            <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
                <span class="flex items-center justify-center w-14 h-14 rounded-full bg-danger-50 text-danger-600">' . icon($iconName, 'w-[26px] h-[26px]') . '</span>
                <h3 class="text-neutral-900">' . e($title) . '</h3>
                <p class="text-sm text-neutral-600" id="' . $id . 'Text">' . e($text) . '</p>
                <div class="grid grid-cols-2 gap-3 w-full">
                    <button class="btn btn-outline" onclick="closeModal(\'' . $id . '\');">Cancel</button>
                    <button class="btn btn-danger" id="' . $id . 'Btn" onclick="' . e($action) . '">' . e($buttonText) . '</button>
                </div>
            </div>
        </div>';
    }
    // Popup to invite staff members to an event (screen 07.07). Only used on dashboard pages.
    function inviteStaffModal($eventId, $eventName) {
        $staff_rs = Database::prepared("SELECT `user`.`email`, `user`.`f_name`, `user`.`l_name`, `department`.`department_name`,
                (SELECT `status` FROM `staff_invitation` i WHERE i.`staff_email` = `user`.`email` AND i.`event_id` = ?) AS `invitation_status`
            FROM `user`
            INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
            LEFT JOIN `department` ON `user`.`department_id` = `department`.`department_id`
            WHERE `user_role`.`role_name` = 'staff member' AND `user`.`status_id` = 1
            ORDER BY `user`.`f_name`", "i", [$eventId]);

        $rows = '';
        while ($staff = $staff_rs->fetch_assoc()) {
            $name = $staff['f_name'] . ' ' . $staff['l_name'];
            $already = $staff['invitation_status'] != null;
            $rows .= '<label class="staff-row flex items-center gap-3 p-2.5 rounded-xl hover:bg-neutral-50 ' . ($already ? 'opacity-60' : 'cursor-pointer') . '" data-search="' . e(strtolower($name . ' ' . $staff['department_name'])) . '">
                <input type="checkbox" class="w-4 h-4 accent-primary-600" value="' . e($staff['email']) . '" ' . ($already ? 'disabled' : '') . ' onchange="countInvites();">
                <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-primary-100 text-primary-700 text-xs font-bold">' . e(initials($name)) . '</span>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-neutral-900">' . e($name) . '</span>
                    <span class="block text-xs text-neutral-500">' . e($staff['department_name'] ? ucwords($staff['department_name']) : 'Academic staff') . '</span>
                </span>
                ' . ($already ? badge($staff['invitation_status']) : '') . '
            </label>';
        }
        if ($rows == '') {
            $rows = '<p class="py-6 text-center text-sm text-neutral-500">There are no active staff accounts yet.</p>';
        }

        $roles = '';
        foreach (['Guest', 'Guest speaker', 'Chief guest', 'Judge', 'Session chair', 'Organising committee'] as $role) {
            $roles .= '<option>' . $role . '</option>';
        }

        return '<div id="inviteModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal(\'inviteModal\');">
            <div class="flex flex-col gap-5 w-full max-w-[600px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-neutral-900">Invite staff to ' . e($eventName) . '</h3>
                        <p class="text-sm text-neutral-500">Staff get an email and accept or decline from their dashboard.</p>
                    </div>
                    <button class="icon-btn" onclick="closeModal(\'inviteModal\');" aria-label="Close">' . icon('x', 'w-5 h-5') . '</button>
                </div>
                <input type="hidden" id="inviteEventId" value="' . (int)$eventId . '">
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">' . icon('search', 'w-[18px] h-[18px]') . '</span>
                    <label for="staffSearch" class="sr-only">Search staff</label>
                    <input type="search" id="staffSearch" class="input pl-10" placeholder="Search staff by name or department" oninput="filterStaff(this.value);">
                </div>
                <div class="flex flex-col gap-1 max-h-[240px] overflow-y-auto">' . $rows . '</div>
                <p class="field-error hidden" id="inviteStaffError"></p>
                <div>
                    <label for="inviteRole" class="field-label">Invite as</label>
                    <select id="inviteRole" class="input">' . $roles . '</select>
                </div>
                <div>
                    <label for="inviteMessage" class="field-label">Message (optional)</label>
                    <textarea id="inviteMessage" class="input min-h-[90px]" maxlength="500" placeholder="We would love to have you at the event."></textarea>
                </div>
                <div class="flex justify-end gap-3">
                    <button class="btn btn-outline" onclick="closeModal(\'inviteModal\');">Cancel</button>
                    <button class="btn btn-primary" id="sendInvitesBtn" onclick="sendInvitations();">' . icon('send', 'w-[18px] h-[18px]') . ' <span id="sendInvitesText">Send invitations</span></button>
                </div>
            </div>
        </div>';
    }
    // A random temporary password like "Uep-4f9a2c71!" (it has a number and a symbol, like our rules ask)
    function makeTemporaryPassword() {
        return 'Uep-' . bin2hex(random_bytes(4)) . '!';
    }

    // Emails sent by the super admin about an account.
    // $type: 'new' (account created), 'reset' (new password) or 'approved' (sponsor account approved)
    function sendAccountEmail($email, $name, $type, $temporaryPassword = '') {
        include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'email/templates.php';

        if ($type == 'approved') {
            $subject = "Your sponsor account is ready";
            $intro = "Hi " . e($name) . ", an admin approved your sponsor account. You can now sign in and send sponsorship proposals.";
            $content = '';
        } else {
            $subject = $type == 'new' ? "Your University Event Portal account" : "Your password was reset";
            $intro = $type == 'new'
                ? "Hi " . e($name) . ", an account was made for you. Sign in with this temporary password and change it in Settings."
                : "Hi " . e($name) . ", the super admin reset your password. Sign in with this temporary password and change it in Settings.";
            $content = emailFacts(['Email' => e($email), 'Temporary password' => e($temporaryPassword)]);
        }

        $html = emailTemplate($subject, $intro, $content, "Sign in", siteUrl() . "signin.php");
        $mail = new Email();
        return $mail->send($subject, $html, $email);
    }
?>
