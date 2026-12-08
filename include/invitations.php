<?php
    // Staff invitations: an admin invites a staff member to help at an event
    // (for example as a judge or guest speaker). Used by the staff and admin dashboards.
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php';

    // The SELECT used to list invitations, with the event details and the admin's name
    function invitationSelectQuery() {
        return "SELECT `staff_invitation`.*, `event`.`event_name`, `event`.`event_date`, `event`.`event_time`, `event`.`event_venue`,
                    `admin`.`name` AS `admin_name`
                FROM `staff_invitation`
                INNER JOIN `event` ON `staff_invitation`.`event_id` = `event`.`event_id`
                INNER JOIN `admin` ON `staff_invitation`.`invited_by` = `admin`.`email`";
    }

    // Find one invitation by its id (or null)
    function findInvitation($invitationId) {
        $invitation_rs = Database::prepared(invitationSelectQuery() . " WHERE `staff_invitation`.`invitation_id` = ?", "i", [$invitationId]);
        if ($invitation_rs->num_rows == 0) {
            return null;
        }
        return $invitation_rs->fetch_assoc();
    }

    // The data the details popup needs, as JSON inside an HTML attribute
    function invitationData($invitation) {
        $data = [
            'id' => $invitation['invitation_id'],
            'event' => $invitation['event_name'],
            'from' => 'Invitation from ' . $invitation['admin_name'] . ' · sent ' . date('j M Y', strtotime($invitation['invited_at'])),
            'role' => $invitation['role'],
            'date' => niceDate($invitation['event_date']),
            'time' => niceTime($invitation['event_time']),
            'venue' => $invitation['event_venue'],
            'message' => $invitation['message'],
            'note' => $invitation['staff_note'],
            'status' => $invitation['status'],
        ];
        return e(json_encode($data));
    }

    // Card for one invitation (Invitations page, screen 05.02)
    function invitationCard($invitation) {
        $isWaiting = $invitation['status'] == 'invited';

        $html = '<div class="card flex flex-col gap-4 p-5">';
        $html .= '<div class="flex items-start justify-between gap-3">';
        $html .= '<div class="min-w-0"><p class="overline text-primary-700">Role: ' . e($invitation['role']) . '</p>';
        $html .= '<h4 class="text-neutral-900 leading-snug">' . e($invitation['event_name']) . '</h4></div>';
        $html .= badge($isWaiting ? 'Pending' : $invitation['status']);
        $html .= '</div>';

        $html .= '<div class="flex flex-col gap-2 text-[13px] text-neutral-600">';
        $html .= '<span class="flex items-center gap-2">' . icon('calendar', 'w-4 h-4 text-neutral-500') . e(niceDate($invitation['event_date'])) . ' &middot; ' . e(niceTime($invitation['event_time'])) . '</span>';
        $html .= '<span class="flex items-center gap-2">' . icon('map-pin', 'w-4 h-4 text-neutral-500') . '<span class="truncate">' . e($invitation['event_venue']) . '</span></span>';
        $html .= '<span class="flex items-center gap-2">' . icon('user', 'w-4 h-4 text-neutral-500') . 'From ' . e($invitation['admin_name']) . '</span>';
        $html .= '</div>';

        $html .= '<div class="flex justify-end gap-2 mt-auto">';
        $html .= '<button class="btn btn-sm ' . ($isWaiting ? 'btn-primary' : 'btn-outline') . '" data-invitation="' . invitationData($invitation) . '" onclick="openInvitation(this);">'
            . ($isWaiting ? 'View and reply' : 'View details') . '</button>';
        $html .= '</div></div>';

        return $html;
    }

    // Short row for the overview "Needs your reply" list
    function invitationRow($invitation) {
        return '<div class="flex flex-col sm:flex-row sm:items-center gap-3 p-4 rounded-xl border border-neutral-100">
            <span class="flex items-center justify-center w-10 h-10 shrink-0 rounded-full bg-primary-50 text-primary-600">' . icon('mail-open', 'w-5 h-5') . '</span>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-neutral-900">' . e($invitation['event_name']) . '</p>
                <p class="text-xs text-neutral-500">' . e($invitation['role']) . ' &middot; ' . e(niceDate($invitation['event_date'])) . ' &middot; from ' . e($invitation['admin_name']) . '</p>
            </div>
            <div class="flex gap-2">
                <button class="btn btn-sm btn-outline" onclick="answerInvitation(' . (int)$invitation['invitation_id'] . ', \'declined\', this);">Decline</button>
                <button class="btn btn-sm btn-primary" onclick="answerInvitation(' . (int)$invitation['invitation_id'] . ', \'accepted\', this);">Accept</button>
            </div>
        </div>';
    }

    // Email sent to the staff member when an admin invites them (screen 09.04)
    function sendInvitationEmail($invitationId) {
        include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'email/templates.php';
        $invitation = findInvitation($invitationId);

        $content = emailFacts([
            'Role' => e($invitation['role']),
            'Date' => e(niceDate($invitation['event_date'])),
            'Time' => e(niceTime($invitation['event_time'])),
            'Venue' => e($invitation['event_venue']),
        ]);
        if ($invitation['message'] != '') {
            $content .= '<p style="margin:16px 0 0;font-size:14px;color:#57534E;">"' . e($invitation['message']) . '"</p>';
        }

        $html = emailTemplate(
            "You're invited to " . e($invitation['event_name']),
            e($invitation['admin_name']) . " invited you as a " . e(strtolower($invitation['role'])) . ". Please accept or decline from your dashboard.",
            $content,
            "Respond to invitation",
            siteUrl() . "staffDashboard.php?page=invitations"
        );

        $mail = new Email();
        return $mail->send("Invitation: " . $invitation['event_name'], $html, $invitation['staff_email']);
    }
?>
