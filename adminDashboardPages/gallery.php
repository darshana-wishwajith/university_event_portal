<?php
    // Manage gallery (screens 07.14 list and 07.15 upload popup)
    $eventIds = idList(managedEventIds($user));
    $eventFilter = (int)($_GET['event'] ?? 0);

    // Tab name => approval_status id
    $tabStatus = ['published' => 2, 'waiting' => 1];
    $tab = $_GET['tab'] ?? 'published';
    if (!isset($tabStatus[$tab])) {
        $tab = 'published';
    }

    $baseQuery = " FROM `media_album`
        INNER JOIN `media_gallery` ON `media_album`.`media_gallery` = `media_gallery`.`media_gallery_id`
        INNER JOIN `event` ON `media_gallery`.`event` = `event`.`event_id`
        WHERE `event`.`event_id` IN $eventIds AND `media_album`.`approval_status` = ?";

    $counts = [];
    foreach ($tabStatus as $tabName => $status) {
        $counts[$tabName] = Database::prepared("SELECT COUNT(*) AS `total`" . $baseQuery, "i", [$status])->fetch_assoc()['total'];
    }

    if ($eventFilter > 0) {
        $media_rs = Database::prepared("SELECT `media_album`.*, `event`.`event_name`" . $baseQuery . " AND `event`.`event_id` = ? ORDER BY `media_album`.`uploaded_at` DESC", "ii", [$tabStatus[$tab], $eventFilter]);
    } else {
        $media_rs = Database::prepared("SELECT `media_album`.*, `event`.`event_name`" . $baseQuery . " ORDER BY `media_album`.`uploaded_at` DESC", "i", [$tabStatus[$tab]]);
    }

    dashboardStart($menuKey, 'gallery', 'Gallery', $counts['published'] . ' items &middot; ' . $counts['waiting'] . ' waiting for approval');
?>

<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <?php echo tabsBar([['published', 'Published', $counts['published']], ['waiting', 'Waiting approval', $counts['waiting']]], $tab, dashboardLink('gallery', 'event=' . $eventFilter)); ?>
    <div class="flex flex-col sm:flex-row gap-3">
        <form method="get">
            <input type="hidden" name="page" value="gallery">
            <input type="hidden" name="tab" value="<?php echo $tab; ?>">
            <label for="event" class="sr-only">Event</label>
            <select id="event" name="event" class="input sm:w-60" onchange="this.form.submit();"><?php echo eventOptions($user, $eventFilter); ?></select>
        </form>
        <button class="btn btn-primary whitespace-nowrap" onclick="openModal('galleryUploadModal');"><?php echo icon('upload', 'w-[18px] h-[18px]'); ?> Upload media</button>
    </div>
</div>

<?php if ($media_rs->num_rows == 0) { ?>
    <div class="card">
        <?php echo emptyState($tab == 'waiting' ? 'Nothing to approve' : 'No media yet', $tab == 'waiting' ? 'Uploads from attendees will wait here for your approval.' : 'Upload photos or videos from your events.', null, null, 'image'); ?>
    </div>
<?php } else { ?>
    <!-- Buttons for the ticked items -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-neutral-600"><span id="selectedCount">0</span> selected</p>
        <div class="flex gap-2">
            <?php if ($tab == 'waiting') { ?>
                <button class="btn btn-sm btn-danger" onclick="moderateMedia('reject', this);"><?php echo icon('x', 'w-4 h-4'); ?> Reject</button>
                <button class="btn btn-sm btn-success" onclick="moderateMedia('approve', this);"><?php echo icon('check', 'w-4 h-4'); ?> Approve</button>
            <?php } else { ?>
                <button class="btn btn-sm btn-outline" onclick="moderateMedia('reject', this);"><?php echo icon('eye', 'w-4 h-4'); ?> Hide from gallery</button>
            <?php } ?>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
        <?php while ($media = $media_rs->fetch_assoc()) {
            $isVideo = $media['video_path'] != null;
            $path = $isVideo ? $media['video_path'] : $media['image_path']; ?>
            <label class="relative flex flex-col h-[180px] rounded-[14px] overflow-hidden bg-primary-100 cursor-pointer group">
                <?php if ($isVideo) { ?>
                    <video src="<?php echo e($path); ?>" class="absolute inset-0 w-full h-full object-cover" muted preload="metadata"></video>
                <?php } else { ?>
                    <img src="<?php echo e($path); ?>" alt="<?php echo e($media['media_albumcol'] ?? $media['event_name']); ?>" class="absolute inset-0 w-full h-full object-cover">
                <?php } ?>
                <span class="absolute inset-0 bg-gradient-to-t from-neutral-900/70 to-transparent"></span>
                <span class="relative flex justify-between p-3">
                    <input type="checkbox" class="media-check w-5 h-5 accent-primary-600" value="<?php echo $media['media_album_id']; ?>" onchange="countSelectedMedia();">
                    <?php if ($isVideo) { ?><span class="badge badge-info">Video</span><?php } ?>
                </span>
                <span class="relative mt-auto p-3 text-sm font-semibold text-white">
                    <?php echo e($media['event_name']); ?>
                    <span class="block text-xs font-normal text-white/80"><?php echo e($media['uploaded_by']); ?></span>
                </span>
            </label>
        <?php } ?>
    </div>
<?php } ?>

<!-- Upload popup (07.15) -->
<div id="galleryUploadModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('galleryUploadModal');">
    <div class="flex flex-col gap-5 w-full max-w-[580px] max-h-full overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
        <div>
            <h3 class="text-neutral-900">Upload media</h3>
            <p class="text-sm text-neutral-500">Photos and videos are linked to an event and shown in the public gallery.</p>
        </div>
        <div>
            <label for="uploadEvent" class="field-label">Event</label>
            <select id="uploadEvent" class="input"><?php echo eventOptions($user, $eventFilter, ''); ?></select>
        </div>
        <label for="galleryFiles" class="flex flex-col items-center gap-2 p-6 rounded-xl border-2 border-dashed border-neutral-200 text-center cursor-pointer hover:border-primary-300 hover:bg-primary-50/40">
            <span class="flex items-center justify-center w-11 h-11 rounded-full bg-primary-50 text-primary-600"><?php echo icon('upload', 'w-5 h-5'); ?></span>
            <span class="text-sm font-semibold text-neutral-800">Click to choose files</span>
            <span class="text-xs text-neutral-500">JPG, PNG or MP4, up to 10 files of 10 MB</span>
            <span class="text-sm text-primary-700" id="galleryFileNames"></span>
        </label>
        <input type="file" id="galleryFiles" class="sr-only" accept=".jpg,.jpeg,.png,.mp4" multiple onchange="showGalleryFiles(this);">
        <p class="field-error hidden" id="galleryFilesError"></p>
        <label class="flex items-center justify-between gap-3 cursor-pointer">
            <span class="text-sm text-neutral-800">Publish immediately</span>
            <input type="checkbox" id="publishNow" class="peer sr-only" checked>
            <span class="relative w-11 h-6 rounded-full bg-neutral-200 transition-colors peer-checked:bg-primary-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:after:translate-x-5"></span>
        </label>
        <div class="flex justify-end gap-3">
            <button class="btn btn-outline" onclick="closeModal('galleryUploadModal');">Cancel</button>
            <button class="btn btn-primary" id="galleryUploadBtn" onclick="uploadGalleryMedia();"><?php echo icon('upload', 'w-[18px] h-[18px]'); ?> <span id="galleryUploadText">Upload</span></button>
        </div>
    </div>
</div>

<?php dashboardEnd(); ?>
