<?php
    // Sponsor messages (screen 07.13): one conversation per proposal for the events this admin manages
    $eventIds = idList(managedEventIds($user));

    $conversation_rs = Database::prepared(proposalSelectQuery('admin') . "
        WHERE `event`.`event_id` IN $eventIds AND `sponsorship_request`.`approval_status` != ?
        ORDER BY `sponsorship_request_date_time` DESC", "i", [PROPOSAL_DRAFT]);
    $conversations = [];
    while ($row = $conversation_rs->fetch_assoc()) {
        // The last message, shown under the sponsor name
        $last = Database::prepared("SELECT `message` FROM `chat_with_admin` WHERE `sponsorship_id` = ? ORDER BY `datetime` DESC, `chat_id` DESC LIMIT 1", "i", [$row['sponsorship_id']])->fetch_assoc();
        $row['last_message'] = $last['message'] ?? null;
        $conversations[$row['sponsorship_id']] = $row;
    }

    // The open conversation: from ?id=, or the newest one
    $openId = (int)($_GET['id'] ?? 0);
    if (!isset($conversations[$openId]) && count($conversations) > 0) {
        $openId = array_key_first($conversations);
    }

    dashboardStart($menuKey, 'messages', 'Messages', 'Conversations with sponsors');
?>

<?php if (count($conversations) == 0) { ?>
    <div class="card">
        <?php echo emptyState('No conversations yet', 'When sponsors send proposals for your events, you can talk to them here.', null, null, 'message'); ?>
    </div>
<?php } else {
    $open = $conversations[$openId]; ?>
    <div class="flex flex-col lg:flex-row items-start gap-6">
        <!-- Conversation list -->
        <nav class="card w-full lg:w-[320px] shrink-0 flex flex-col gap-1 p-2" aria-label="Conversations">
            <?php foreach ($conversations as $id => $conversation) { ?>
                <a href="<?php echo dashboardLink('messages', 'id=' . $id); ?>" class="flex items-start gap-3 p-3 rounded-xl <?php echo $id == $openId ? 'bg-primary-50' : 'hover:bg-neutral-50'; ?>">
                    <span class="flex items-center justify-center w-10 h-10 shrink-0 rounded-full bg-primary-100 text-primary-700 text-sm font-bold"><?php echo e(initials(sponsorName($conversation))); ?></span>
                    <span class="flex-1 min-w-0">
                        <span class="block text-sm font-semibold text-neutral-900 truncate"><?php echo e(sponsorName($conversation)); ?></span>
                        <span class="block text-sm text-neutral-500 truncate"><?php echo e($conversation['last_message'] ?? $conversation['event_name']); ?></span>
                    </span>
                    <?php if ($conversation['unread'] > 0 && $id != $openId) { ?>
                        <span class="px-2 py-px rounded-full bg-primary-500 text-white text-xs font-semibold"><?php echo $conversation['unread']; ?></span>
                    <?php } ?>
                </a>
            <?php } ?>
        </nav>

        <!-- Open conversation -->
        <section class="card flex-1 min-w-0 w-full flex flex-col gap-4 p-6">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-10 h-10 shrink-0 rounded-full bg-primary-100 text-primary-700 text-sm font-bold"><?php echo e(initials(sponsorName($open))); ?></span>
                    <div>
                        <p class="text-sm font-semibold text-neutral-900"><?php echo e(sponsorName($open)); ?></p>
                        <p class="text-xs text-neutral-500"><?php echo e($open['event_name']); ?> proposal &middot; <?php echo e(money($open['amount'])); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <?php echo badge($open['status']); ?>
                    <a href="<?php echo dashboardLink('sponsorships', 'tab=' . strtolower($open['status']) . '&id=' . $openId); ?>" class="btn btn-sm btn-ghost">Review <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
                </div>
            </div>
            <hr class="border-neutral-100">
            <div class="flex flex-col gap-3 max-h-[480px] overflow-y-auto" id="chatBox">
                <?php echo chatBubbles($openId, 'admin'); ?>
            </div>
            <?php echo chatComposer($openId); ?>
        </section>
    </div>

    <script>
        // Scroll the chat to the newest message
        const chatBox = document.getElementById("chatBox");
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
<?php } ?>

<?php dashboardEnd(); ?>
