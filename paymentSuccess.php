<?php
    // Payment successful page (screen 03.06)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $user = requireRole(['internal student', 'external user']);

    // The receipt must belong to the signed in user
    $payment = Database::prepared("SELECT * FROM `payment` WHERE `receipt_no` = ? AND `user_email` = ?", "ss", [$_GET['receipt'] ?? '', $user['email']])->fetch_assoc();
    $ticket = findTicket($_GET['ticket'] ?? '');

    if (!$payment || $ticket == null || $ticket['ticket_user_id'] != $user['email']) {
        header('Location: 404.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment successful - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php'; ?>

    <main class="flex-1 w-full px-5 md:px-10 pt-10 pb-16 max-w-[1100px] mx-auto flex flex-col items-center gap-8">
        <?php echo stepper(3); ?>

        <section class="card w-full max-w-[720px] flex flex-col items-center gap-5 p-6 md:p-10 text-center">
            <span class="flex items-center justify-center w-[72px] h-[72px] rounded-full bg-success-50 text-success-600"><?php echo icon('check-circle', 'w-9 h-9'); ?></span>
            <h1 class="text-neutral-900">Payment successful</h1>
            <p class="text-lg text-neutral-600 max-w-[600px]"><?php echo money($payment['total']); ?> paid · Receipt <?php echo e($payment['receipt_no']); ?> · Ticket sent to <?php echo e($user['email']); ?></p>

            <?php echo ticketCard($ticket); ?>

            <div class="flex flex-wrap justify-center gap-3">
                <a href="<?php echo dashboardFor($user['role_name']); ?>" class="btn btn-outline"><?php echo icon('grid', 'w-[18px] h-[18px]'); ?> Go to dashboard</a>
                <button class="btn btn-primary" onclick="downloadTicket(this);"><?php echo icon('download', 'w-[18px] h-[18px]'); ?> Download ticket</button>
            </div>
        </section>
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
