<?php
    // Event details page (screens 01.04 free, 01.05 paid, 01.06 closed or full)
    include __DIR__ . '/' . 'database/DBConnection.php';
    include __DIR__ . '/' . 'include/components.php';

    // Only accept a number as the event id
    $eventId = (int)($_GET['eventId'] ?? 0);
    $event_data = Database::prepared(eventSelectQuery() . " WHERE `event`.`event_id` = ?", "i", [$eventId])->fetch_assoc();

    $user = currentUser();
    $isAdmin = $user != null && in_array($user['role_name'], ['admin', 'super admin']);

    // Show the 404 page when the event does not exist. Draft events can only be seen by admins.
    if (!$event_data || ($event_data['is_published'] == 0 && !$isAdmin)) {
        header('Location: 404.php');
        exit();
    }

    $state = registrationState($event_data);
    $isPaid = $event_data['event_payment_status_name'] == 'paid';
    $isPrivate = $event_data['event_participation_eligibilty_name'] == 'private';

    // Approved sponsors of this event
    $sponsor_rs = Database::prepared(
        "SELECT `user`.`f_name`, `user`.`l_name`, `user`.`organisation`, `sponsorship_request`.`amount` FROM `sponsorship`
         INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
         INNER JOIN `user` ON `sponsorship`.`user_email` = `user`.`email`
         WHERE `sponsorship`.`event_event_id` = ? AND `sponsorship_request`.`approval_status` = 2",
        "i", [$eventId]);

    // Approved feedback for this event, newest first
    $feedback_rs = Database::prepared(
        "SELECT `event_feedback`.*, `user`.`f_name`, `user`.`l_name` FROM `event_feedback`
         INNER JOIN `user` ON `event_feedback`.`user` = `user`.`email`
         WHERE `event_feedback`.`event` = ? AND `event_feedback`.`approval_status` = 2
         ORDER BY `Added_datetime` DESC LIMIT 4",
        "i", [$eventId]);

    // Has the signed in user already registered?
    $isRegistered = false;
    if ($user != null) {
        $check = Database::prepared("SELECT * FROM `event_registration` WHERE `user_email` = ? AND `event_event_id` = ? AND `status` = 'registered'", "si", [$user['email'], $eventId]);
        $isRegistered = $check->num_rows == 1;

        // Newest ticket of this user for this event (for the "View my ticket" button)
        $myTicketCode = '';
        if ($isRegistered) {
            $ticket_rs = Database::prepared("SELECT `ticket_code` FROM `event_ticket` WHERE `ticket_user_id` = ? AND `ticket_event_id` = ? ORDER BY `event_ticket_id` DESC LIMIT 1", "si", [$user['email'], $eventId]);
            $myTicketCode = $ticket_rs->fetch_assoc()['ticket_code'] ?? '';
        }
    }

    // Fresh details of the signed in user, shown in the registration popup
    $profile = null;
    if ($user != null && in_array($user['role_name'], ['internal student', 'external user'])) {
        $profile = Database::prepared("SELECT * FROM `user` WHERE `email` = ?", "s", [$user['email']])->fetch_assoc();
    }

    // Seats left (only when the event has a limit)
    $seatsLeft = null;
    if ($event_data['capacity'] != null) {
        $seatsLeft = max(0, $event_data['capacity'] - $event_data['registered_count']);
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo e($event_data['event_name']); ?> - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include __DIR__ . '/' . 'include/head.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'events';
    include __DIR__ . '/' . 'include/header.php';
    ?>

    <main class="flex-1 w-full px-5 md:px-10 xl:px-[120px] pt-8 pb-16 max-w-[1440px] mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-1.5 text-[13px] text-neutral-500 mb-6" aria-label="Breadcrumb">
            <a href="events.php" class="hover:text-neutral-800">Events</a>
            <?php echo icon('chevron-right', 'w-3.5 h-3.5 text-neutral-400'); ?>
            <span class="text-neutral-800 truncate"><?php echo e($event_data['event_name']); ?></span>
        </nav>

        <div class="flex flex-col lg:flex-row gap-10 items-start">
            <!-- Main column -->
            <div class="flex flex-col gap-6 flex-1 min-w-0 w-full">
                <div class="relative h-[280px] md:h-[420px] rounded-[20px] overflow-hidden bg-primary-200">
                    <img src="<?php echo e(eventImage($event_data)); ?>" alt="<?php echo e($event_data['event_name']); ?> poster" class="w-full h-full object-cover">
                    <div class="absolute top-5 left-5 flex gap-2">
                        <?php echo badge($isPaid ? 'Paid' : 'Free'); ?>
                        <?php echo badge($event_data['event_happening_status_name']); ?>
                        <?php if ($isPrivate) { echo badge('Students only'); } ?>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <p class="eyebrow text-primary-600"><?php echo e($event_data['category_name']); ?> &middot; <?php echo e(organiserName($event_data)); ?></p>
                    <h1 class="text-3xl md:text-4xl text-neutral-900"><?php echo e($event_data['event_name']); ?></h1>
                </div>

                <!-- About -->
                <section class="card p-6">
                    <h4 class="text-neutral-900 mb-3">About this event</h4>
                    <p class="text-base leading-6 text-neutral-700 whitespace-pre-line"><?php echo e($event_data['event_description']); ?></p>
                </section>

                <!-- Sponsors (only when the event has approved sponsors) -->
                <?php if ($sponsor_rs->num_rows > 0) { ?>
                    <section class="card p-6">
                        <h4 class="text-neutral-900">Sponsors</h4>
                        <p class="text-[13px] text-neutral-500 mb-4"><?php echo $sponsor_rs->num_rows; ?> sponsor<?php echo $sponsor_rs->num_rows == 1 ? ' has' : 's have'; ?> backed this event</p>
                        <div class="flex flex-wrap gap-3">
                            <?php while ($sponsor = $sponsor_rs->fetch_assoc()) { ?>
                                <span class="flex items-center justify-center h-14 px-5 rounded-xl bg-neutral-50 text-sm font-semibold text-neutral-600"><?php echo e($sponsor['organisation'] ?? ($sponsor['f_name'] . ' ' . $sponsor['l_name'])); ?></span>
                            <?php } ?>
                        </div>
                    </section>
                <?php } ?>

                <!-- Feedback from attendees -->
                <section class="card p-6">
                    <h4 class="text-neutral-900">What attendees said</h4>
                    <?php if ($feedback_rs->num_rows == 0) { ?>
                        <p class="text-sm text-neutral-500 mt-1">No feedback yet. Attendees can share feedback after the event.</p>
                    <?php } else { ?>
                        <p class="text-[13px] text-neutral-500 mb-4">Latest approved feedback</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php while ($feedback = $feedback_rs->fetch_assoc()) { ?>
                                <div class="flex flex-col gap-3.5 p-5 rounded-2xl border border-neutral-100">
                                    <div class="flex items-center gap-3">
                                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-primary-100 text-primary-700 text-xs font-semibold"><?php echo e(strtoupper(substr($feedback['f_name'], 0, 1) . substr($feedback['l_name'], 0, 1))); ?></span>
                                        <div>
                                            <p class="text-sm font-semibold text-neutral-900"><?php echo e($feedback['f_name'] . ' ' . $feedback['l_name']); ?></p>
                                            <p class="text-xs text-neutral-500"><?php echo e(timeAgo($feedback['Added_datetime'])); ?></p>
                                        </div>
                                    </div>
                                    <p class="text-sm text-neutral-700"><?php echo e($feedback['feedback_content']); ?></p>
                                    <span class="flex items-center gap-1.5 self-start px-3 py-1.5 rounded-full border border-neutral-200 text-xs font-semibold text-neutral-600"><?php echo icon('thumbs-up', 'w-4 h-4'); ?> <?php echo (int)$feedback['Likes']; ?></span>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </section>
            </div>

            <!-- Side column -->
            <aside class="flex flex-col gap-5 w-full lg:w-[400px] shrink-0 lg:sticky lg:top-28">
                <!-- Registration card -->
                <section class="card p-6 flex flex-col gap-5">
                    <div>
                        <?php if ($state == 'open') { ?>
                            <h3 class="text-neutral-900"><?php echo $isPaid ? e(money($event_data['ticket_price'])) . ' <span class="text-sm font-medium text-neutral-500">per ticket</span>' : 'Free event'; ?></h3>
                            <p class="text-[13px] text-neutral-500 mt-1">
                                <?php
                                $notes = [];
                                if ($seatsLeft !== null) $notes[] = $seatsLeft . ' of ' . (int)$event_data['capacity'] . ' seats left';
                                if ($event_data['registration_deadline'] != null) $notes[] = 'closes ' . date('j M', strtotime($event_data['registration_deadline']));
                                echo e(count($notes) > 0 ? implode(' · ', $notes) : 'Open for registration');
                                ?>
                            </p>
                        <?php } else if ($state == 'past') { ?>
                            <h3 class="text-neutral-900">This event has ended</h3>
                            <p class="text-[13px] text-neutral-500 mt-1">Photos and feedback from it appear in the gallery.</p>
                        <?php } else { ?>
                            <h3 class="text-neutral-900">Registration closed</h3>
                            <p class="text-[13px] text-neutral-500 mt-1"><?php echo $state == 'full' ? 'This event reached its ' . (int)$event_data['capacity'] . '-seat limit.' : 'The registration deadline has passed.'; ?></p>
                        <?php } ?>
                    </div>

                    <!-- Event facts -->
                    <dl class="flex flex-col gap-3 text-sm">
                        <?php
                        $facts = [
                            ['calendar', 'Date', niceDate($event_data['event_date'])],
                            ['clock', 'Time', niceTime($event_data['event_time'])],
                            ['map-pin', 'Venue', $event_data['event_venue']],
                            ['users', 'Organiser', organiserName($event_data)],
                            ['user', 'Who can join', $isPrivate ? 'University students only' : 'Everyone'],
                        ];
                        foreach ($facts as $fact) { ?>
                            <div class="flex items-start gap-3">
                                <span class="flex items-center justify-center shrink-0 w-9 h-9 rounded-[10px] bg-primary-50 text-primary-600"><?php echo icon($fact[0], 'w-[18px] h-[18px]'); ?></span>
                                <div>
                                    <dt class="text-xs font-medium text-neutral-500"><?php echo $fact[1]; ?></dt>
                                    <dd class="font-medium text-neutral-900"><?php echo e($fact[2]); ?></dd>
                                </div>
                            </div>
                        <?php } ?>
                    </dl>

                    <!-- Main button: depends on who is looking and the registration state -->
                    <?php
                    $role = $user['role_name'] ?? '';
                    $canRegister = in_array($role, ['internal student', 'external user']);

                    if ($isRegistered) { ?>
                        <div class="flex gap-3 p-4 rounded-xl bg-success-50 text-success-700 text-sm"><?php echo icon('check-circle', 'w-5 h-5 shrink-0'); ?> You are registered for this event.</div>
                        <a href="ticket.php?code=<?php echo urlencode($myTicketCode); ?>" class="btn btn-primary w-full"><?php echo icon('ticket', 'w-[18px] h-[18px]'); ?> View my ticket</a>
                    <?php } else if ($state != 'open') { ?>
                        <button class="btn btn-primary w-full" disabled><?php echo $state == 'past' ? 'Event ended' : 'Registration closed'; ?></button>
                    <?php } else if ($user == null) { ?>
                        <a href="signin.php?redirect=<?php echo urlencode('eventReview.php?eventId=' . $eventId); ?>" class="btn btn-primary w-full"><?php echo icon('lock', 'w-[18px] h-[18px]'); ?> Sign in to register</a>
                        <p class="text-xs text-neutral-500 text-center -mt-2">No account? <a href="register.php" class="font-semibold text-primary-700">Create one in a minute</a></p>
                    <?php } else if (!$canRegister) { ?>
                        <div class="flex gap-3 p-4 rounded-xl bg-info-50 text-info-700 text-sm"><?php echo icon('info', 'w-5 h-5 shrink-0'); ?> Only students and external users can register for events.</div>
                        <?php if ($role == 'sponsor' && $event_data['budget_goal'] != null) { ?>
                            <a href="sponsorDashboard.php?page=newRequest&eventId=<?php echo $eventId; ?>" class="btn btn-primary w-full"><?php echo icon('briefcase', 'w-[18px] h-[18px]'); ?> Sponsor this event</a>
                        <?php } ?>
                    <?php } else if ($isPrivate && $role != 'internal student') { ?>
                        <div class="flex gap-3 p-4 rounded-xl bg-warning-50 text-warning-700 text-sm"><?php echo icon('alert-triangle', 'w-5 h-5 shrink-0'); ?> This event is only for university students.</div>
                    <?php } else { ?>
                        <button class="btn btn-primary w-full" onclick="openRegistration();"><?php echo icon('ticket', 'w-[18px] h-[18px]'); ?> <?php echo $isPaid ? 'Get ticket' : 'Register for free'; ?></button>
                    <?php } ?>

                    <?php if ($state == 'full' || $state == 'closed') { ?>
                        <div class="flex gap-3 p-4 rounded-xl bg-warning-50 text-warning-700 text-sm"><?php echo icon('alert-triangle', 'w-5 h-5 shrink-0'); ?> Registration is closed. Keep an eye on the announcements for similar events.</div>
                    <?php } ?>
                </section>

                <!-- Sponsorship progress (only when the event is looking for sponsors) -->
                <?php if ($event_data['budget_goal'] != null) {
                    echo budgetProgress($event_data['sponsored_amount'], $event_data['budget_goal'], $event_data['sponsor_count']);
                } ?>

                <!-- Share -->
                <section class="card p-5 flex items-center justify-between">
                    <h4 class="text-neutral-900 text-base">Share</h4>
                    <div class="flex gap-2">
                        <button class="icon-btn border border-neutral-200" onclick="copyEventLink(this);" aria-label="Copy link"><?php echo icon('send', 'w-[18px] h-[18px]'); ?></button>
                        <a class="icon-btn border border-neutral-200" href="mailto:?subject=<?php echo rawurlencode($event_data['event_name']); ?>&body=<?php echo rawurlencode('Check out this event: http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" aria-label="Share by email"><?php echo icon('mail', 'w-[18px] h-[18px]'); ?></a>
                    </div>
                </section>
            </aside>
        </div>
    </main>

    <?php include __DIR__ . '/' . 'include/footer.php'; ?>

    <?php if ($profile != null) { ?>
        <!-- Registration popup (screen 03.01) -->
        <div id="registrationModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('registrationModal');">
            <div class="flex flex-col gap-5 w-full max-w-[620px] max-h-[90vh] overflow-y-auto p-7 rounded-[20px] bg-white shadow-xl">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-neutral-900">Register for <?php echo e($event_data['event_name']); ?></h3>
                        <p class="text-sm text-neutral-500 mt-1"><?php echo niceDate($event_data['event_date']); ?> · <?php echo e($event_data['event_venue']); ?> · <?php echo eventPrice($event_data); ?></p>
                    </div>
                    <button class="icon-btn" onclick="closeModal('registrationModal');" aria-label="Close"><?php echo icon('x', 'w-[18px] h-[18px]'); ?></button>
                </div>

                <?php echo stepper(1); ?>

                <p class="text-sm text-neutral-600">Check your details. We'll put them on your ticket. You can change them in your profile.</p>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="field-label">Full name</label>
                        <input type="text" class="input bg-neutral-50" value="<?php echo e($profile['f_name'] . ' ' . $profile['l_name']); ?>" readonly>
                    </div>
                    <div>
                        <label class="field-label">Registration no.</label>
                        <input type="text" class="input bg-neutral-50" value="<?php echo e($profile['registration_number'] ?? 'Not needed'); ?>" readonly>
                    </div>
                </div>
                <div>
                    <label class="field-label">Email</label>
                    <input type="text" class="input bg-neutral-50" value="<?php echo e($profile['email']); ?>" readonly>
                </div>
                <div>
                    <label class="field-label">Phone</label>
                    <input type="text" class="input bg-neutral-50" value="<?php echo e($profile['whatsapp_number']); ?>" readonly>
                </div>
                <div>
                    <label class="field-label">Ticket type</label>
                    <input type="text" class="input bg-neutral-50" value="<?php echo ($user['role_name'] == 'internal student' ? 'Student' : 'General') . ' · ' . eventPrice($event_data); ?>" readonly>
                </div>

                <p class="field-error hidden" id="registrationError"></p>

                <div class="flex justify-end gap-3">
                    <button class="btn btn-outline" onclick="closeModal('registrationModal');">Cancel</button>
                    <?php if ($isPaid) { ?>
                        <a href="checkout.php?eventId=<?php echo $eventId; ?>" class="btn btn-primary">Continue to payment <?php echo icon('chevron-right', 'w-[18px] h-[18px]'); ?></a>
                    <?php } else { ?>
                        <button class="btn btn-primary" id="confirmRegistrationBtn" onclick="registerFreeEvent(<?php echo $eventId; ?>);">Confirm registration</button>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Shown after a free registration (screen 03.02) -->
        <div id="registeredModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4">
            <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
                <span class="flex items-center justify-center w-14 h-14 rounded-full bg-success-50 text-success-600"><?php echo icon('check-circle', 'w-[26px] h-[26px]'); ?></span>
                <h3 class="text-neutral-900">You're registered!</h3>
                <p class="text-sm text-neutral-600"><?php echo e($event_data['event_name']); ?> · <?php echo niceDate($event_data['event_date']); ?>. <span id="registeredEmailText">Your ticket is in your email and in My tickets.</span> We'll remind you a day before.</p>
                <div class="grid grid-cols-2 gap-3 w-full">
                    <a href="#" id="viewTicketLink" class="btn btn-outline"><?php echo icon('ticket', 'w-[18px] h-[18px]'); ?> View ticket</a>
                    <a href="<?php echo calendarLink($event_data['event_name'], $event_data['event_date'], $event_data['event_time'], $event_data['event_venue']); ?>" target="_blank" class="btn btn-primary"><?php echo icon('calendar', 'w-[18px] h-[18px]'); ?> Add to calendar</a>
                </div>
            </div>
        </div>
    <?php } ?>

    <script src="<?php echo assetUrl('script.js'); ?>"></script>
    <script>
        // Open the registration popup
        function openRegistration() {
            openModal("registrationModal");
        }

        // Register for a free event and show the "You're registered" popup
        function registerFreeEvent(eventId) {
            const button = document.getElementById("confirmRegistrationBtn");
            const errorText = document.getElementById("registrationError");
            errorText.classList.add("hidden");

            const form = new FormData();
            form.append("eventId", eventId);

            const request = new XMLHttpRequest();
            request.onreadystatechange = function () {
                if (request.readyState == 4 && request.status == 200) {
                    const response = JSON.parse(request.responseText);
                    setButtonLoading(button, false);

                    if (response.success) {
                        document.getElementById("viewTicketLink").href = "ticket.php?code=" + response.ticketCode;
                        if (!response.emailSent) {
                            document.getElementById("registeredEmailText").textContent = "Your ticket is in My tickets (we couldn't send the email this time).";
                        }
                        closeModal("registrationModal");
                        openModal("registeredModal");
                    } else {
                        errorText.textContent = response.message;
                        errorText.classList.remove("hidden");
                    }
                }
            };

            setButtonLoading(button, true, "Registering...");
            request.open("POST", "backend/registerEventProcess.php", true);
            request.send(form);
        }

        // Copy the page address so it can be pasted in a chat
        function copyEventLink(button) {
            // The clipboard can be blocked by the browser, so show the link if copying fails
            if (!navigator.clipboard) {
                prompt("Copy this link:", window.location.href);
                return;
            }
            navigator.clipboard.writeText(window.location.href).then(function () {
                button.setAttribute("aria-label", "Link copied");
                alert("Link copied. You can paste it anywhere.");
            }).catch(function () {
                prompt("Copy this link:", window.location.href);
            });
        }
    </script>
</body>

</html>
