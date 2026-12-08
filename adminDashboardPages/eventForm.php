<?php
    // Create event (screen 07.03). With ?id= it edits an event (screen 07.04).
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/authLayout.php';
    $event = null;

    if (isset($_GET['id'])) {
        $eventId = (int)$_GET['id'];
        if (canManageEvent($user, $eventId)) {
            $event = Database::prepared(eventSelectQuery() . " WHERE `event`.`event_id` = ?", "i", [$eventId])->fetch_assoc();
        }
        if ($event == null) {
            dashboardStart($menuKey, 'events', 'Edit event');
            echo '<div class="card">' . emptyState('Event not found', 'It may have been deleted, or it is managed by another admin.', 'Back to events', "window.location='" . dashboardLink('events') . "'", 'calendar') . '</div>';
            dashboardEnd();
            return; // stop this page here
        }
    }

    // Short helper: the saved value when editing, or the default for a new event
    function eventValue($event, $column, $default = '') {
        return $event != null ? $event[$column] : $default;
    }

    $category_rs = Database::prepared("SELECT * FROM `event_categories` ORDER BY `category_name`", "", []);
    $faculty_rs = Database::prepared("SELECT * FROM `faculty` ORDER BY `faculty_id`", "", []);
    // Departments of the event's faculty (the list changes when another faculty is picked)
    $department_rs = Database::prepared("SELECT * FROM `department` WHERE `faculty` = ? ORDER BY `department_name`", "i", [(int)eventValue($event, 'faculty_id', 0)]);
    $isPaid = eventValue($event, 'event_payment_status', 1) == 2;

    if ($event != null) {
        dashboardStart($menuKey, 'events', 'Edit event', e($event['event_name']) . ($event['is_published'] ? ' &middot; Published' : ' &middot; Draft'));
    } else {
        dashboardStart($menuKey, 'events', 'Create event', 'Fill in the details and publish when ready');
    }
?>

<?php echo formAlert('eventAlert'); ?>
<input type="hidden" id="eventId" value="<?php echo eventValue($event, 'event_id', 0); ?>">

<div class="flex flex-col lg:flex-row items-start gap-6">
    <div class="flex-1 min-w-0 w-full flex flex-col gap-6">
        <!-- Basic information -->
        <section class="card flex flex-col gap-5 p-6">
            <h4 class="text-neutral-900">Basic information</h4>
            <div>
                <label for="eventName" class="field-label">Event title</label>
                <input type="text" id="eventName" class="input" maxlength="120" placeholder="e.g. Robotics Expo 2027" value="<?php echo e(eventValue($event, 'event_name')); ?>">
                <p class="field-error hidden" id="eventNameError"></p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="category" class="field-label">Category</label>
                    <select id="category" class="input">
                        <option value="0">Choose a category</option>
                        <?php while ($row = $category_rs->fetch_assoc()) { ?>
                            <option value="<?php echo $row['category_id']; ?>" <?php echo eventValue($event, 'category_id') == $row['category_id'] ? 'selected' : ''; ?>><?php echo e($row['category_name']); ?></option>
                        <?php } ?>
                    </select>
                    <p class="field-error hidden" id="categoryError"></p>
                </div>
                <div>
                    <label for="faculty" class="field-label">Faculty</label>
                    <select id="faculty" class="input" onchange="loadEventDepartments(this.value);">
                        <option value="0">Whole university</option>
                        <?php while ($row = $faculty_rs->fetch_assoc()) { ?>
                            <option value="<?php echo $row['faculty_id']; ?>" <?php echo eventValue($event, 'faculty_id') == $row['faculty_id'] ? 'selected' : ''; ?>><?php echo e(ucwords($row['faculty_name'])); ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div>
                <label for="department" class="field-label">Department <span class="text-neutral-400 font-normal">(optional)</span></label>
                <select id="department" class="input" <?php echo $department_rs->num_rows == 0 ? 'disabled' : ''; ?>>
                    <option value="0"><?php echo $department_rs->num_rows == 0 ? 'Pick a faculty first' : 'Whole faculty'; ?></option>
                    <?php while ($row = $department_rs->fetch_assoc()) { ?>
                        <option value="<?php echo $row['department_id']; ?>" <?php echo eventValue($event, 'department_id') == $row['department_id'] ? 'selected' : ''; ?>><?php echo e(ucwords($row['department_name'])); ?><?php echo $row['short_name'] ? ' (' . e($row['short_name']) . ')' : ''; ?></option>
                    <?php } ?>
                </select>
                <p class="field-error hidden" id="departmentError"></p>
            </div>
            <div>
                <label for="description" class="field-label">Description</label>
                <textarea id="description" class="input min-h-[140px]" maxlength="2000" placeholder="What happens at this event?"><?php echo e(eventValue($event, 'event_description')); ?></textarea>
                <p class="field-error hidden" id="descriptionError"></p>
            </div>
        </section>

        <!-- Date, time and venue -->
        <section class="card flex flex-col gap-5 p-6">
            <h4 class="text-neutral-900">Date, time and venue</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="eventDate" class="field-label">Date</label>
                    <input type="date" id="eventDate" class="input" value="<?php echo e(eventValue($event, 'event_date')); ?>">
                    <p class="field-error hidden" id="eventDateError"></p>
                </div>
                <div>
                    <label for="startTime" class="field-label">Start</label>
                    <input type="time" id="startTime" class="input" value="<?php echo e(eventValue($event, 'event_time', '09:00')); ?>">
                    <p class="field-error hidden" id="startTimeError"></p>
                </div>
                <div>
                    <label for="endTime" class="field-label">End</label>
                    <input type="time" id="endTime" class="input" value="<?php echo e(eventValue($event, 'end_time', '16:00')); ?>">
                    <p class="field-error hidden" id="endTimeError"></p>
                </div>
            </div>
            <div>
                <label for="venue" class="field-label">Venue</label>
                <input type="text" id="venue" class="input" maxlength="120" placeholder="Where is it?" value="<?php echo e(eventValue($event, 'event_venue')); ?>">
                <p class="field-error hidden" id="venueError"></p>
            </div>
        </section>

        <!-- Tickets and registration -->
        <section class="card flex flex-col gap-5 p-6">
            <h4 class="text-neutral-900">Tickets and registration</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="pricing" class="field-label">Pricing</label>
                    <select id="pricing" class="input" onchange="document.getElementById('ticketPrice').disabled = this.value == 1;">
                        <option value="1" <?php echo !$isPaid ? 'selected' : ''; ?>>Free</option>
                        <option value="2" <?php echo $isPaid ? 'selected' : ''; ?>>Paid</option>
                    </select>
                </div>
                <div>
                    <label for="ticketPrice" class="field-label">Ticket price (LKR)</label>
                    <input type="number" id="ticketPrice" class="input" min="0" step="50" value="<?php echo (int)eventValue($event, 'ticket_price', 0); ?>" <?php echo !$isPaid ? 'disabled' : ''; ?>>
                    <p class="field-error hidden" id="ticketPriceError"></p>
                </div>
                <div>
                    <label for="capacity" class="field-label">Seat limit</label>
                    <input type="number" id="capacity" class="input" min="1" placeholder="200" value="<?php echo e(eventValue($event, 'capacity')); ?>">
                    <p class="field-error hidden" id="capacityError"></p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="deadline" class="field-label">Registration closes</label>
                    <input type="date" id="deadline" class="input" value="<?php echo e(eventValue($event, 'registration_deadline')); ?>">
                    <p class="field-error hidden" id="deadlineError"></p>
                </div>
                <div>
                    <label for="budgetGoal" class="field-label">Sponsorship budget (LKR, optional)</label>
                    <input type="number" id="budgetGoal" class="input" min="0" step="1000" placeholder="Leave empty if you don't need sponsors" value="<?php echo $event != null && $event['budget_goal'] != null ? (int)$event['budget_goal'] : ''; ?>">
                    <p class="field-error hidden" id="budgetGoalError"></p>
                </div>
            </div>
            <label class="flex items-center justify-between gap-3 cursor-pointer">
                <span class="text-sm text-neutral-800">Open to external users</span>
                <!-- public = everyone can register, private = only university students -->
                <input type="checkbox" id="openToExternal" class="peer sr-only" <?php echo eventValue($event, 'event_participation_eligibilty', 1) == 1 ? 'checked' : ''; ?>>
                <span class="relative w-11 h-6 rounded-full bg-neutral-200 transition-colors peer-checked:bg-primary-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:after:translate-x-5"></span>
            </label>
        </section>
    </div>

    <aside class="w-full lg:w-[340px] shrink-0 flex flex-col gap-5">
        <!-- Poster -->
        <section class="card flex flex-col gap-4 p-6">
            <h4 class="text-neutral-900">Poster</h4>
            <img id="posterPreview" <?php echo $event != null ? 'src="' . e(eventImage($event)) . '"' : ''; ?> alt="" class="<?php echo $event != null ? '' : 'hidden'; ?> w-full h-[170px] object-cover rounded-xl bg-primary-100">
            <label for="poster" class="flex flex-col items-center gap-2 p-5 rounded-xl border-2 border-dashed border-neutral-200 text-center cursor-pointer hover:border-primary-300 hover:bg-primary-50/40">
                <span class="flex items-center justify-center w-11 h-11 rounded-full bg-primary-50 text-primary-600"><?php echo icon('upload', 'w-5 h-5'); ?></span>
                <span class="text-sm font-semibold text-neutral-800">Click to choose an image</span>
                <span class="text-xs text-neutral-500">JPG or PNG, up to 5 MB</span>
            </label>
            <input type="file" id="poster" class="sr-only" accept=".jpg,.jpeg,.png" onchange="showPosterPreview(this);">
            <p class="field-error hidden" id="posterError"></p>
        </section>

        <!-- Publish -->
        <section class="card flex flex-col gap-4 p-6">
            <h4 class="text-neutral-900">Publish</h4>
            <dl class="flex flex-col gap-3 text-sm">
                <div class="flex justify-between"><dt class="text-neutral-500">Status</dt><dd><?php echo badge($event != null && $event['is_published'] ? 'Published' : 'Draft'); ?></dd></div>
            </dl>
            <button class="btn btn-primary" onclick="saveEvent(1, this);"><?php echo $event != null && $event['is_published'] ? 'Save changes' : 'Publish event'; ?></button>
            <button class="btn btn-outline" onclick="saveEvent(0, this);"><?php echo $event != null && $event['is_published'] ? 'Move to drafts' : 'Save as draft'; ?></button>
            <?php if ($event != null) { ?>
                <button class="btn btn-ghost text-danger-700" onclick="askDeleteEvent(<?php echo (int)$event['event_id']; ?>, '<?php echo e(addslashes($event['event_name'])); ?>');"><?php echo icon('trash', 'w-[18px] h-[18px]'); ?> Delete event</button>
            <?php } ?>
        </section>
    </aside>
</div>

<?php echo confirmModal('deleteEventModal', 'Delete this event?', '', 'Delete event', 'deleteEvent();'); ?>

<?php dashboardEnd(); ?>
