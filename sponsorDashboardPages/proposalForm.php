<?php
    // New sponsorship request (screen 06.03). With ?id= it edits a draft or pending proposal.
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php';
    $email = $user['email'];
    $proposal = null;

    if (isset($_GET['id'])) {
        $proposal = findProposal((int)$_GET['id']);
        // Only the owner can edit, and only while it is a draft or still pending
        if ($proposal == null || $proposal['user_email'] != $email || !in_array($proposal['approval_status'], [PROPOSAL_DRAFT, PROPOSAL_PENDING])) {
            dashboardStart($menuKey, 'proposals', 'Edit proposal');
            echo '<div class="card">' . emptyState("This proposal can't be edited", 'Only drafts and pending proposals can be changed.', 'Back to my proposals', "window.location='" . dashboardLink('proposals') . "'", 'briefcase') . '</div>';
            dashboardEnd();
            return; // stop this page here
        }
    }

    // The event picked: from the proposal, or from ?event= (the "Sponsor" button on Opportunities)
    $selectedEvent = $proposal != null ? $proposal['event_id'] : (int)($_GET['event'] ?? 0);

    // Upcoming events that look for sponsors
    $event_rs = Database::prepared(eventSelectQuery() . " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() AND `event`.`budget_goal` IS NOT NULL ORDER BY `event`.`event_date` ASC", "", []);
    $events = [];
    while ($event = $event_rs->fetch_assoc()) {
        $events[$event['event_id']] = $event;
    }
    if (!isset($events[$selectedEvent])) {
        $selectedEvent = array_key_first($events);
    }

    dashboardStart($menuKey, 'proposals', $proposal != null ? 'Edit proposal' : 'New sponsorship request', 'Admins reply within 5 working days');
?>

<?php echo formAlert('proposalAlert'); ?>

<div class="flex flex-col lg:flex-row items-start gap-6">
    <!-- The form -->
    <section class="card flex-1 min-w-0 w-full flex flex-col gap-5 p-6">
        <h4 class="text-neutral-900">Proposal details</h4>
        <input type="hidden" id="sponsorshipId" value="<?php echo $proposal != null ? $proposal['sponsorship_id'] : 0; ?>">

        <div>
            <label for="proposalEvent" class="field-label">Event</label>
            <select id="proposalEvent" class="input" onchange="window.location='<?php echo dashboardLink('newProposal'); ?>&event=' + this.value;" <?php echo $proposal != null ? 'disabled' : ''; ?>>
                <?php foreach ($events as $event) { ?>
                    <option value="<?php echo $event['event_id']; ?>" <?php echo $event['event_id'] == $selectedEvent ? 'selected' : ''; ?>><?php echo e($event['event_name']); ?> &middot; <?php echo date('j M', strtotime($event['event_date'])); ?></option>
                <?php } ?>
            </select>
            <p class="field-error hidden" id="proposalEventError"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="amount" class="field-label">Amount (LKR)</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('wallet', 'w-[18px] h-[18px]'); ?></span>
                    <input type="number" id="amount" class="input pl-10" min="1000" step="500" placeholder="150000" value="<?php echo $proposal != null ? (int)$proposal['amount'] : ''; ?>">
                </div>
                <p class="field-error hidden" id="amountError"></p>
            </div>
            <div>
                <label for="sponsorshipType" class="field-label">Type</label>
                <select id="sponsorshipType" class="input">
                    <?php foreach (SPONSORSHIP_TYPES as $type) { ?>
                        <option <?php echo $proposal != null && $proposal['sponsorship_type'] == $type ? 'selected' : ''; ?>><?php echo $type; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div>
            <label for="offer" class="field-label">What you offer</label>
            <textarea id="offer" class="input min-h-[100px]" maxlength="1000" placeholder="For example: title sponsorship with stage branding, 2 stalls and prizes for the top 3 teams."><?php echo $proposal != null ? e($proposal['sponsorship_request_desc']) : ''; ?></textarea>
            <p class="field-error hidden" id="offerError"></p>
        </div>

        <div>
            <label for="returnRequest" class="field-label">What you ask in return</label>
            <textarea id="returnRequest" class="input min-h-[100px]" maxlength="1000" placeholder="For example: logo on posters and tickets, 5 minute talk at the opening."><?php echo $proposal != null ? e($proposal['return_request']) : ''; ?></textarea>
            <p class="field-error hidden" id="returnRequestError"></p>
        </div>

        <!-- Optional file, like a brochure or a letter -->
        <div>
            <p class="field-label">Attachment (optional)</p>
            <label for="attachment" class="flex flex-col items-center gap-2 p-6 rounded-xl border-2 border-dashed border-neutral-200 text-center cursor-pointer hover:border-primary-300 hover:bg-primary-50/40">
                <span class="flex items-center justify-center w-11 h-11 rounded-full bg-primary-50 text-primary-600"><?php echo icon('upload', 'w-5 h-5'); ?></span>
                <span class="text-sm font-semibold text-neutral-800">Click to choose a file</span>
                <span class="text-xs text-neutral-500">PDF, JPG or PNG, up to 5 MB</span>
                <span class="text-sm text-primary-700" id="attachmentName"><?php echo $proposal != null && $proposal['attachment_path'] ? 'Current file: ' . e(basename($proposal['attachment_path'])) : ''; ?></span>
            </label>
            <input type="file" id="attachment" class="sr-only" accept=".pdf,.jpg,.jpeg,.png" onchange="document.getElementById('attachmentName').textContent = this.files.length ? this.files[0].name : '';">
            <p class="field-error hidden" id="attachmentError"></p>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
            <?php if ($proposal == null || $proposal['approval_status'] == PROPOSAL_DRAFT) { ?>
                <button class="btn btn-ghost" id="draftBtn" onclick="saveProposal('draft', this);">Save draft</button>
            <?php } ?>
            <button class="btn btn-primary" id="submitBtn" onclick="saveProposal('submit', this);"><?php echo icon('send', 'w-[18px] h-[18px]'); ?> <?php echo $proposal != null && $proposal['approval_status'] == PROPOSAL_PENDING ? 'Save changes' : 'Submit proposal'; ?></button>
        </div>
    </section>

    <!-- The chosen event and how much it has raised -->
    <?php if ($selectedEvent != null) {
        $event = $events[$selectedEvent]; ?>
        <aside class="w-full lg:w-[340px] shrink-0 flex flex-col gap-4">
            <?php echo eventCard($event, 'View event'); ?>
            <?php echo budgetProgress($event['sponsored_amount'], $event['budget_goal'], $event['sponsor_count']); ?>
        </aside>
    <?php } ?>
</div>

<?php dashboardEnd(); ?>
