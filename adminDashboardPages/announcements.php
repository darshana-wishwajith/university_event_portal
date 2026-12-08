<?php
    // Manage announcements (screens 07.16 list and 07.17 new announcement popup)
    // Scheduled = published in the future. Drafts are not shown on the website.
    $tabWhere = [
        'published' => "`is_draft` = 0 AND `published_at` <= NOW()",
        'scheduled' => "`is_draft` = 0 AND `published_at` > NOW()",
        'drafts' => "`is_draft` = 1",
    ];
    $tab = $_GET['tab'] ?? 'published';
    if (!isset($tabWhere[$tab])) {
        $tab = 'published';
    }

    $counts = [];
    foreach ($tabWhere as $tabName => $condition) {
        $counts[$tabName] = Database::prepared("SELECT COUNT(*) AS `total` FROM `announcement` WHERE $condition", "", [])->fetch_assoc()['total'];
    }
    $announcement_rs = Database::prepared("SELECT * FROM `announcement` WHERE " . $tabWhere[$tab] . " ORDER BY `published_at` DESC", "", []);

    $categories = ['General', 'Academic', 'Administrative', 'Events', 'Sports'];
    $audiences = ['everyone' => 'Everyone', 'students' => 'Students', 'staff' => 'Staff'];

    dashboardStart($menuKey, 'announcements', 'Announcements', $counts['published'] . ' published &middot; ' . $counts['scheduled'] . ' scheduled');
?>

<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <?php echo tabsBar([['published', 'Published', $counts['published']], ['scheduled', 'Scheduled', $counts['scheduled']], ['drafts', 'Drafts', $counts['drafts']]], $tab, dashboardLink('announcements')); ?>
    <button class="btn btn-primary" onclick="openAnnouncement(null);"><?php echo icon('plus', 'w-[18px] h-[18px]'); ?> New announcement</button>
</div>

<section class="card flex flex-col px-6 py-2">
    <?php if ($announcement_rs->num_rows == 0) {
        echo emptyState('Nothing here', 'Write an announcement and it will show up in this list.', null, null, 'megaphone');
    } ?>
    <?php while ($announcement = $announcement_rs->fetch_assoc()) {
        // Data for the edit popup
        $data = [
            'id' => $announcement['announcement_id'],
            'title' => $announcement['title'],
            'body' => $announcement['body'],
            'category' => $announcement['category'],
            'audience' => $announcement['audience'],
            'date' => date('Y-m-d', strtotime($announcement['published_at'])),
        ];
        if ($tab == 'scheduled') {
            $when = 'scheduled ' . date('j M Y', strtotime($announcement['published_at']));
        } else if ($tab == 'drafts') {
            $when = 'draft';
        } else {
            $when = timeAgo($announcement['published_at']);
        } ?>
        <div class="flex items-center gap-4 py-3 border-b border-neutral-100 last:border-0">
            <span class="text-info-700"><?php echo icon('megaphone', 'w-5 h-5'); ?></span>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-neutral-900 truncate"><?php echo e($announcement['title']); ?></p>
                <p class="text-xs text-neutral-500"><?php echo e($announcement['category']); ?> &middot; <?php echo e($when); ?></p>
            </div>
            <?php echo badge($audiences[$announcement['audience']] ?? 'Everyone'); ?>
            <div class="flex gap-1">
                <button class="icon-btn" data-announcement="<?php echo e(json_encode($data)); ?>" onclick="openAnnouncement(this);" aria-label="Edit"><?php echo icon('edit', 'w-[18px] h-[18px]'); ?></button>
                <button class="icon-btn" onclick="askDeleteAnnouncement(<?php echo (int)$announcement['announcement_id']; ?>);" aria-label="Delete"><?php echo icon('trash', 'w-[18px] h-[18px]'); ?></button>
            </div>
        </div>
    <?php } ?>
</section>

<!-- New or edit announcement popup (07.17). Filled by openAnnouncement() in api/admin.js -->
<div id="announcementModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('announcementModal');">
    <div class="flex flex-col gap-5 w-full max-w-[600px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
        <div>
            <h3 class="text-neutral-900" id="announcementHeading">New announcement</h3>
            <p class="text-sm text-neutral-500">Announcements appear on the landing page. No registration needed.</p>
        </div>
        <input type="hidden" id="announcementId" value="0">
        <div>
            <label for="announcementTitle" class="field-label">Title</label>
            <input type="text" id="announcementTitle" class="input" maxlength="150">
            <p class="field-error hidden" id="announcementTitleError"></p>
        </div>
        <div>
            <label for="announcementCategory" class="field-label">Category</label>
            <select id="announcementCategory" class="input">
                <?php foreach ($categories as $category) { ?><option><?php echo $category; ?></option><?php } ?>
            </select>
        </div>
        <div>
            <label for="announcementBody" class="field-label">Message</label>
            <textarea id="announcementBody" class="input min-h-[140px]" maxlength="3000"></textarea>
            <p class="field-error hidden" id="announcementBodyError"></p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="announcementAudience" class="field-label">Audience</label>
                <select id="announcementAudience" class="input">
                    <?php foreach ($audiences as $value => $label) { ?><option value="<?php echo $value; ?>"><?php echo $label; ?></option><?php } ?>
                </select>
            </div>
            <div>
                <label for="announcementDate" class="field-label">Publish on</label>
                <input type="date" id="announcementDate" class="input">
                <p class="field-error hidden" id="announcementDateError"></p>
            </div>
        </div>
        <div class="flex justify-end gap-3">
            <button class="btn btn-ghost" onclick="saveAnnouncement(1, this);">Save draft</button>
            <button class="btn btn-primary" onclick="saveAnnouncement(0, this);"><?php echo icon('send', 'w-[18px] h-[18px]'); ?> Publish</button>
        </div>
    </div>
</div>

<?php echo confirmModal('deleteAnnouncementModal', 'Delete this announcement?', 'It will be removed from the website straight away.', 'Delete', 'deleteAnnouncement();'); ?>

<?php dashboardEnd(); ?>
