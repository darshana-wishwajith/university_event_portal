<?php
    // Invitations (screens 05.02 list and 05.03 details popup)
    $email = $user['email'];

    // Tab name => status saved in the database
    $tabStatus = ['pending' => 'invited', 'accepted' => 'accepted', 'declined' => 'declined'];
    $tab = $_GET['tab'] ?? 'pending';
    if (!isset($tabStatus[$tab])) {
        $tab = 'pending';
    }

    // How many invitations each tab has
    $counts = [];
    foreach ($tabStatus as $tabName => $status) {
        $counts[$tabName] = Database::prepared("SELECT COUNT(*) AS `total` FROM `staff_invitation` WHERE `staff_email` = ? AND `status` = ?", "ss", [$email, $status])->fetch_assoc()['total'];
    }

    $invitation_rs = Database::prepared(invitationSelectQuery() . "
        WHERE `staff_invitation`.`staff_email` = ? AND `staff_invitation`.`status` = ?
        ORDER BY `event`.`event_date` " . ($tab == 'pending' ? 'ASC' : 'DESC'), "ss", [$email, $tabStatus[$tab]]);

    dashboardStart($menuKey, 'invitations', 'Invitations', 'Events organisers asked you to join');
?>

<?php echo tabsBar([
    ['pending', 'Pending', $counts['pending']],
    ['accepted', 'Accepted', $counts['accepted']],
    ['declined', 'Declined', $counts['declined']],
], $tab, dashboardLink('invitations')); ?>

<?php if ($invitation_rs->num_rows == 0) { ?>
    <div class="card">
        <?php echo emptyState('Nothing here', 'You have no ' . $tab . ' invitations.', null, null, 'mail-open'); ?>
    </div>
<?php } else { ?>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <?php while ($invitation = $invitation_rs->fetch_assoc()) {
            echo invitationCard($invitation);
        } ?>
    </div>
<?php } ?>

<!-- Invitation details popup (05.03). Filled by openInvitation() in api/dashboard.js -->
<div id="invitationModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('invitationModal');">
    <div class="flex flex-col gap-5 w-full max-w-[520px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-neutral-900" id="invitationEvent"></h3>
                <p class="text-xs text-neutral-500" id="invitationFrom"></p>
            </div>
            <button class="icon-btn" onclick="closeModal('invitationModal');" aria-label="Close"><?php echo icon('x', 'w-5 h-5'); ?></button>
        </div>

        <dl class="grid grid-cols-2 gap-3 p-4 rounded-xl bg-neutral-50 text-sm">
            <div><dt class="text-neutral-500">Role</dt><dd class="font-semibold text-neutral-900" id="invitationRole"></dd></div>
            <div><dt class="text-neutral-500">Date</dt><dd class="font-semibold text-neutral-900" id="invitationDate"></dd></div>
            <div><dt class="text-neutral-500">Time</dt><dd class="font-semibold text-neutral-900" id="invitationTime"></dd></div>
            <div><dt class="text-neutral-500">Venue</dt><dd class="font-semibold text-neutral-900" id="invitationVenue"></dd></div>
        </dl>

        <div>
            <p class="field-label">Message</p>
            <p class="text-sm text-neutral-700" id="invitationMessage"></p>
        </div>

        <div>
            <label for="invitationNote" class="field-label">Note to the organiser (optional)</label>
            <textarea id="invitationNote" class="input min-h-[90px]" maxlength="500" placeholder="For example: I will need a projector."></textarea>
            <p class="field-error hidden" id="invitationNoteError"></p>
        </div>

        <!-- Only shown while the invitation is still waiting for an answer -->
        <div class="grid grid-cols-2 gap-3" id="invitationButtons">
            <button class="btn btn-outline" onclick="answerInvitation(openInvitationId, 'declined', this);">Decline</button>
            <button class="btn btn-primary" onclick="answerInvitation(openInvitationId, 'accepted', this);">Accept</button>
        </div>
    </div>
</div>

<?php dashboardEnd(); ?>
