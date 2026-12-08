<?php
    // One ticket with its QR code (screen 03.07). Opened from the email, the event page and My tickets.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $code = $_GET['code'] ?? '';

    // Sign in first, then come back to this ticket
    if (currentUser() == null) {
        $back = isset($_GET['event']) ? 'ticket.php?event=' . (int)$_GET['event'] : 'ticket.php?code=' . $code;
        header('Location: signin.php?redirect=' . urlencode($back));
        exit();
    }
    $user = currentUser();

    // ticket.php?event=5 opens the newest ticket of this user for event 5
    if (isset($_GET['event'])) {
        $ticket_rs = Database::prepared("SELECT `ticket_code` FROM `event_ticket` WHERE `ticket_user_id` = ? AND `ticket_event_id` = ? ORDER BY `event_ticket_id` DESC LIMIT 1", "si", [$user['email'], (int)$_GET['event']]);
        $code = $ticket_rs->fetch_assoc()['ticket_code'] ?? '';
    }

    // Only the owner of the ticket can see it
    $ticket = findTicket($code);
    if ($ticket == null || $ticket['ticket_user_id'] != $user['email']) {
        header('Location: 404.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your ticket - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php'; ?>

    <main class="flex-1 w-full px-5 md:px-10 pt-10 pb-16 max-w-[800px] mx-auto flex flex-col gap-6">
        <a href="<?php echo dashboardFor($user['role_name']); ?>" class="flex items-center gap-1.5 text-sm font-semibold text-neutral-600 hover:text-neutral-900 w-fit"><?php echo icon('chevron-left', 'w-4 h-4'); ?> Back to dashboard</a>

        <div>
            <h2 class="text-neutral-900">Your ticket</h2>
            <p class="text-sm text-neutral-500 mt-1">Show this QR code at the entrance, on your phone or printed.</p>
        </div>

        <?php echo ticketCard($ticket); ?>

        <?php if ($ticket['ticket_validity'] == 1 && $ticket['registration_status'] == 'registered') { ?>
            <div class="flex items-start gap-3 p-4 rounded-2xl border border-neutral-100 bg-white shadow-xs">
                <span class="flex items-center justify-center w-8 h-8 shrink-0 rounded-full bg-info-50 text-info-700"><?php echo icon('info', 'w-[18px] h-[18px]'); ?></span>
                <div>
                    <p class="text-sm font-semibold text-neutral-900">Ticket also emailed</p>
                    <p class="text-sm text-neutral-600">Sent to <?php echo e($user['email']); ?> on <?php echo date('j M Y', strtotime($ticket['ticket_issued_date_time'])); ?>.</p>
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <a href="<?php echo calendarLink($ticket['event_name'], $ticket['event_date'], $ticket['event_time'], $ticket['event_venue']); ?>" target="_blank" class="btn btn-outline"><?php echo icon('calendar', 'w-[18px] h-[18px]'); ?> Add to calendar</a>
                <button class="btn btn-primary" onclick="downloadTicket(this);"><?php echo icon('download', 'w-[18px] h-[18px]'); ?> Download PDF</button>
            </div>
        <?php } else { ?>
            <div class="flex items-start gap-3 p-4 rounded-2xl bg-warning-50 text-warning-700 text-sm">
                <?php echo icon('alert-triangle', 'w-5 h-5 shrink-0'); ?> This ticket was cancelled and can't be used.
            </div>
        <?php } ?>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="script.js"></script>
    <script>
        drawTicketQRCodes();
    </script>
</body>

</html>
