<?php
    // My events (screens 04.02 upcoming, 04.03 past, 04.05 feedback popup, 04.07 upload popup, 03.08 cancel popup)
    $email = $user['email'];
    $tab = $_GET['tab'] ?? 'upcoming';
    $search = trim($_GET['q'] ?? '');

    // Which dates belong to each tab
    $tabWhere = [
        'upcoming' => "`event`.`event_date` > CURDATE()",
        'ongoing' => "`event`.`event_date` = CURDATE()",
        'past' => "`event`.`event_date` < CURDATE()",
    ];
    if (!isset($tabWhere[$tab])) {
        $tab = 'upcoming';
    }

    // Count the events in each tab (for the numbers next to the tab names)
    $counts = [];
    foreach ($tabWhere as $name => $where) {
        $counts[$name] = Database::prepared("SELECT COUNT(*) AS `total` FROM `event_registration` INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id`
            WHERE `user_email` = ? AND `status` = 'registered' AND " . $where, "s", [$email])->fetch_assoc()['total'];
    }

    // The events of the open tab, with the search text if there is one
    $query = eventSelectQuery() . "
        INNER JOIN `event_registration` ON `event_registration`.`event_event_id` = `event`.`event_id`
        WHERE `event_registration`.`user_email` = ? AND `event_registration`.`status` = 'registered' AND " . $tabWhere[$tab];
    $types = "s";
    $values = [$email];
    if ($search != '') {
        $query .= " AND `event`.`event_name` LIKE ?";
        $types .= "s";
        $values[] = '%' . $search . '%';
    }
    $query .= $tab == 'past' ? " ORDER BY `event`.`event_date` DESC" : " ORDER BY `event`.`event_date` ASC";
    $event_rs = Database::prepared($query, $types, $values);

    // Events this user already gave feedback for (so we don't ask twice)
    $feedbackGiven = [];
    $given_rs = Database::prepared("SELECT `event` FROM `event_feedback` WHERE `user` = ?", "s", [$email]);
    while ($row = $given_rs->fetch_assoc()) {
        $feedbackGiven[] = $row['event'];
    }

    dashboardStart($menuKey, 'events', 'My events', 'Events you registered for');
?>

<div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
    <?php echo tabsBar([['upcoming', 'Upcoming', $counts['upcoming']], ['ongoing', 'Ongoing', $counts['ongoing']], ['past', 'Past', $counts['past']]], $tab, dashboardLink('events')); ?>

    <form method="GET" class="flex items-center gap-2.5 w-full md:w-[300px] h-11 px-3.5 rounded-[10px] border border-neutral-200 bg-white text-neutral-400">
        <input type="hidden" name="page" value="events">
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>">
        <?php echo icon('search', 'w-[18px] h-[18px] shrink-0'); ?>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search my events" class="w-full bg-transparent text-sm text-neutral-900 placeholder-neutral-400 outline-none">
    </form>
</div>

<?php if ($event_rs->num_rows == 0) { ?>
    <div class="card">
        <?php
        if ($search != '') {
            echo emptyState('No events match "' . $search . '"', 'Try another name or clear the search.', 'Clear search', "window.location='" . dashboardLink('events', 'tab=' . $tab) . "'");
        } else if ($tab == 'past') {
            echo emptyState('No past events yet', 'Events you attended will show up here so you can give feedback.', null, null, 'calendar');
        } else {
            echo emptyState('No ' . $tab . ' events', 'Find an event you like and register in a few clicks.', 'Browse events', "window.location='events.php'", 'calendar');
        }
        ?>
    </div>
<?php } else { ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        <?php while ($event = $event_rs->fetch_assoc()) { ?>
            <div class="flex flex-col gap-2">
                <?php
                if ($tab == 'past') {
                    echo eventCard($event, 'View event');
                } else {
                    echo eventCard($event, 'View ticket', 'ticket.php?event=' . $event['event_id']);
                }
                ?>

                <!-- Actions under each card -->
                <div class="flex gap-2">
                    <?php if ($tab == 'past') { ?>
                        <?php if (in_array($event['event_id'], $feedbackGiven)) { ?>
                            <span class="btn btn-sm flex-1 bg-success-50 text-success-700 cursor-default"><?php echo icon('check', 'w-4 h-4'); ?> Feedback sent</span>
                        <?php } else { ?>
                            <button class="btn btn-sm btn-secondary flex-1" onclick="openFeedback(<?php echo (int)$event['event_id']; ?>, '<?php echo e(addslashes($event['event_name'])); ?>');"><?php echo icon('star', 'w-4 h-4'); ?> Give feedback</button>
                        <?php } ?>
                        <button class="btn btn-sm btn-outline flex-1" onclick="openUpload(<?php echo (int)$event['event_id']; ?>, '<?php echo e(addslashes($event['event_name'])); ?>');"><?php echo icon('upload', 'w-4 h-4'); ?> Share photos</button>
                    <?php } else if ($tab == 'upcoming') { ?>
                        <button class="btn btn-sm btn-ghost text-danger-600 flex-1" onclick="openCancel(<?php echo (int)$event['event_id']; ?>, '<?php echo e(addslashes($event['event_name'])); ?>', <?php echo $event['event_payment_status_name'] == 'paid' ? 'true' : 'false'; ?>);">Cancel registration</button>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<!-- Feedback popup (04.05) -->
<div id="feedbackModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('feedbackModal');">
    <div class="flex flex-col gap-5 w-full max-w-[560px] p-7 rounded-[20px] bg-white shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-neutral-900">How was <span id="feedbackEventName"></span>?</h3>
                <p class="text-sm text-neutral-500 mt-1">Your feedback helps organisers improve future events.</p>
            </div>
            <button class="icon-btn" onclick="closeModal('feedbackModal');" aria-label="Close"><?php echo icon('x', 'w-[18px] h-[18px]'); ?></button>
        </div>

        <div>
            <p class="field-label">Your rating</p>
            <div class="flex gap-2" id="starRow">
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <button type="button" class="star text-neutral-300 hover:scale-110 transition-transform cursor-pointer" onclick="setRating(<?php echo $i; ?>);" aria-label="<?php echo $i; ?> stars">
                        <svg viewBox="0 0 24 24" class="w-8 h-8" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                    </button>
                <?php } ?>
            </div>
            <p class="field-error hidden" id="ratingError"></p>
        </div>

        <div>
            <label for="feedbackText" class="field-label">What did you think?</label>
            <textarea id="feedbackText" rows="4" maxlength="1000" class="input h-auto py-3 resize-none" placeholder="Tell the organisers what went well and what could be better"></textarea>
            <p class="field-error hidden" id="feedbackTextError"></p>
        </div>

        <div>
            <p class="field-label">Who can see this?</p>
            <div class="flex gap-6 text-sm text-neutral-800">
                <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="visibility" value="public" class="w-4 h-4 accent-primary-600" checked> Public</label>
                <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="visibility" value="private" class="w-4 h-4 accent-primary-600"> Only organisers</label>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <button class="btn btn-outline" onclick="closeModal('feedbackModal');">Cancel</button>
            <button class="btn btn-primary" id="feedbackBtn" onclick="sendFeedback();">Submit feedback</button>
        </div>
    </div>
</div>

<!-- Upload popup (04.07) -->
<div id="uploadModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('uploadModal');">
    <div class="flex flex-col gap-5 w-full max-w-[600px] p-7 rounded-[20px] bg-white shadow-xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-neutral-900">Share photos from <span id="uploadEventName"></span></h3>
                <p class="text-sm text-neutral-500 mt-1">Admins approve uploads before they appear in the gallery.</p>
            </div>
            <button class="icon-btn" onclick="closeModal('uploadModal');" aria-label="Close"><?php echo icon('x', 'w-[18px] h-[18px]'); ?></button>
        </div>

        <label for="mediaFiles" class="flex flex-col items-center gap-2.5 p-6 rounded-2xl border-2 border-dashed border-primary-300 bg-primary-50 text-center cursor-pointer hover:bg-primary-100">
            <span class="flex items-center justify-center w-11 h-11 rounded-full bg-white text-primary-600"><?php echo icon('upload', 'w-5 h-5'); ?></span>
            <span class="text-sm font-semibold text-neutral-900">Click to choose photos or videos</span>
            <span class="text-xs text-neutral-500">JPG, PNG or MP4 · up to 10 MB each · 5 files at a time</span>
            <input type="file" id="mediaFiles" accept=".jpg,.jpeg,.png,.mp4" multiple class="hidden" onchange="showChosenFiles();">
        </label>

        <div id="chosenFiles" class="flex flex-col gap-2.5"></div>
        <p class="field-error hidden" id="mediaFilesError"></p>

        <div class="flex justify-end gap-3">
            <button class="btn btn-outline" onclick="closeModal('uploadModal');">Cancel</button>
            <button class="btn btn-primary" id="uploadBtn" onclick="uploadMedia();"><?php echo icon('upload', 'w-[18px] h-[18px]'); ?> <span id="uploadBtnText">Submit files</span></button>
        </div>
    </div>
</div>

<!-- Cancel registration popup (03.08) -->
<div id="cancelModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('cancelModal');">
    <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
        <span class="flex items-center justify-center w-14 h-14 rounded-full bg-warning-50 text-warning-600"><?php echo icon('alert-triangle', 'w-[26px] h-[26px]'); ?></span>
        <h3 class="text-neutral-900">Cancel your registration?</h3>
        <p class="text-sm text-neutral-600" id="cancelText"></p>
        <div class="grid grid-cols-2 gap-3 w-full">
            <button class="btn btn-outline" onclick="closeModal('cancelModal');">Keep my seat</button>
            <button class="btn btn-danger" id="cancelBtn" onclick="cancelRegistration();">Cancel registration</button>
        </div>
    </div>
</div>

<?php dashboardEnd(); ?>
