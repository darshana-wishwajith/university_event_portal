<?php
    // One proposal with its messages (screen 06.05) and the withdraw popup (06.06)
    $proposal = findProposal((int)($_GET['id'] ?? 0));

    // Sponsors can only open their own proposals
    if ($proposal == null || $proposal['user_email'] != $user['email']) {
        dashboardStart($menuKey, 'proposals', 'Proposal not found');
        echo '<div class="card">' . emptyState('Proposal not found', 'It may have been removed, or it belongs to another sponsor.', 'Back to my proposals', "window.location='" . dashboardLink('proposals') . "'", 'briefcase') . '</div>';
        dashboardEnd();
        return; // stop this page here
    }

    $canChange = in_array($proposal['approval_status'], [PROPOSAL_DRAFT, PROPOSAL_PENDING]);

    dashboardStart($menuKey, 'proposals', e($proposal['event_name']) . ' &middot; ' . money($proposal['amount']), 'Submitted ' . date('j M Y', strtotime($proposal['sponsorship_request_date_time'])));
?>

<div class="flex flex-col lg:flex-row items-start gap-6">
    <!-- Messages -->
    <section class="card flex-1 min-w-0 w-full flex flex-col gap-4 p-6">
        <h4 class="text-neutral-900">Messages with organisers</h4>
        <div class="flex flex-col gap-3 max-h-[480px] overflow-y-auto" id="chatBox">
            <?php echo chatBubbles($proposal['sponsorship_id'], 'sponsor'); ?>
        </div>
        <?php echo chatComposer($proposal['sponsorship_id']); ?>
    </section>

    <!-- Proposal facts -->
    <aside class="card w-full lg:w-[340px] shrink-0 flex flex-col gap-5 p-6">
        <div class="flex items-center justify-between gap-3">
            <h4 class="text-neutral-900">Proposal</h4>
            <?php echo badge($proposal['status']); ?>
        </div>
        <dl class="flex flex-col gap-3 text-sm">
            <?php
            $rows = [
                'Event' => $proposal['event_name'],
                'Amount' => money($proposal['amount']),
                'Type' => $proposal['sponsorship_type'],
                'Submitted' => date('j M Y', strtotime($proposal['sponsorship_request_date_time'])),
            ];
            foreach ($rows as $label => $value) { ?>
                <div class="flex justify-between gap-3">
                    <dt class="text-neutral-500"><?php echo $label; ?></dt>
                    <dd class="font-semibold text-neutral-900 text-right"><?php echo e($value); ?></dd>
                </div>
            <?php } ?>
        </dl>

        <div class="flex flex-col gap-1">
            <p class="field-label">What you offer</p>
            <p class="text-sm text-neutral-700 whitespace-pre-line"><?php echo e($proposal['sponsorship_request_desc']); ?></p>
        </div>
        <?php if ($proposal['return_request']) { ?>
            <div class="flex flex-col gap-1">
                <p class="field-label">What you ask in return</p>
                <p class="text-sm text-neutral-700 whitespace-pre-line"><?php echo e($proposal['return_request']); ?></p>
            </div>
        <?php } ?>
        <?php if ($proposal['attachment_path']) { ?>
            <a href="<?php echo e($proposal['attachment_path']); ?>" target="_blank" class="flex items-center gap-2 text-sm font-semibold text-primary-700 hover:underline"><?php echo icon('paperclip', 'w-4 h-4'); ?> <?php echo e(basename($proposal['attachment_path'])); ?></a>
        <?php } ?>

        <!-- The admin's reason for approving or rejecting -->
        <?php if ($proposal['admin_note']) { ?>
            <div class="p-4 rounded-xl bg-neutral-50 text-sm">
                <p class="font-semibold text-neutral-900">Note from the organiser</p>
                <p class="text-neutral-700"><?php echo e($proposal['admin_note']); ?></p>
            </div>
        <?php } ?>

        <?php if ($canChange) { ?>
            <a href="<?php echo dashboardLink('newProposal', 'id=' . $proposal['sponsorship_id']); ?>" class="btn btn-outline"><?php echo icon('edit', 'w-[18px] h-[18px]'); ?> Edit proposal</a>
            <button class="btn btn-ghost" onclick="openModal('withdrawModal');"><?php echo icon('trash', 'w-[18px] h-[18px]'); ?> Withdraw proposal</button>
        <?php } ?>
    </aside>
</div>

<!-- Withdraw popup (06.06) -->
<div id="withdrawModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('withdrawModal');">
    <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
        <span class="flex items-center justify-center w-14 h-14 rounded-full bg-danger-50 text-danger-700"><?php echo icon('trash', 'w-[26px] h-[26px]'); ?></span>
        <h3 class="text-neutral-900">Withdraw this proposal?</h3>
        <p class="text-sm text-neutral-600">Organisers of <?php echo e($proposal['event_name']); ?> will be told you withdrew. You can send a new proposal later.</p>
        <div class="grid grid-cols-2 gap-3 w-full">
            <button class="btn btn-outline" onclick="closeModal('withdrawModal');">Keep proposal</button>
            <button class="btn btn-danger" id="withdrawBtn" onclick="withdrawProposal(<?php echo (int)$proposal['sponsorship_id']; ?>);">Withdraw</button>
        </div>
    </div>
</div>

<script>
    // Show the newest message first by scrolling the chat to the bottom
    const chatBox = document.getElementById("chatBox");
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

<?php dashboardEnd(); ?>
