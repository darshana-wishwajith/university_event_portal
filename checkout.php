<?php
    // Checkout for paid events (screens 03.03 checkout, 03.04 processing, 03.05 failed)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $eventId = (int)($_GET['eventId'] ?? 0);

    // Only students and external users can buy tickets
    if (currentUser() == null) {
        header('Location: signin.php?redirect=' . urlencode('checkout.php?eventId=' . $eventId));
        exit();
    }
    $user = requireRole(['internal student', 'external user']);

    $event = findEvent($eventId);
    if ($event == null) {
        header('Location: 404.php');
        exit();
    }

    // Already registered, event full, deadline passed...: go back to the event page
    $error = registrationError($user, $event);
    if ($error != "" || $event['event_payment_status_name'] != 'paid') {
        header('Location: eventReview.php?eventId=' . $eventId);
        exit();
    }

    $total = $event['ticket_price'] + SERVICE_FEE;
    $ticketType = $user['role_name'] == 'internal student' ? 'Student' : 'General';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php'; ?>

    <main class="flex-1 w-full px-5 md:px-10 xl:px-[120px] pt-10 pb-16 max-w-[1440px] mx-auto flex flex-col gap-8">
        <a href="eventReview.php?eventId=<?php echo $eventId; ?>" class="flex items-center gap-1.5 text-sm font-semibold text-neutral-600 hover:text-neutral-900 w-fit"><?php echo icon('chevron-left', 'w-4 h-4'); ?> Back to event</a>

        <?php echo stepper(2); ?>

        <div class="flex flex-col lg:flex-row items-start gap-8">
            <!-- Payment details -->
            <section class="card flex-1 min-w-0 w-full flex flex-col gap-5 p-6">
                <div>
                    <h3 class="text-neutral-900">Payment details</h3>
                    <p class="text-sm text-neutral-500 mt-1">This is a simulated payment. No real money is charged.</p>
                </div>

                <!-- Payment method -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <?php foreach (['card' => 'Card', 'wallet' => 'Mobile wallet', 'bank' => 'Bank transfer'] as $value => $label) { ?>
                        <label class="flex items-center gap-2.5 p-3.5 rounded-xl border border-neutral-200 cursor-pointer has-checked:border-primary-500 has-checked:bg-primary-50">
                            <input type="radio" name="method" value="<?php echo $value; ?>" class="w-4 h-4 accent-primary-600" onchange="methodChange();" <?php echo $value == 'card' ? 'checked' : ''; ?>>
                            <span class="text-sm font-semibold text-neutral-900"><?php echo $label; ?></span>
                        </label>
                    <?php } ?>
                </div>

                <!-- Card form (only for card payments) -->
                <div id="cardFields" class="flex flex-col gap-5">
                    <div>
                        <label for="cardName" class="field-label">Name on card</label>
                        <input type="text" id="cardName" class="input" placeholder="D. Wishwajith" value="<?php echo e(substr($user['f_name'], 0, 1) . '. ' . $user['l_name']); ?>">
                        <p class="field-error hidden" id="cardNameError"></p>
                    </div>
                    <div>
                        <label for="cardNumber" class="field-label">Card number</label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400"><?php echo icon('wallet', 'w-[18px] h-[18px]'); ?></span>
                            <input type="text" id="cardNumber" class="input pl-10" placeholder="4242 4242 4242 4242" maxlength="19" inputmode="numeric" oninput="formatCardNumber(this);">
                        </div>
                        <p class="mt-1.5 text-xs text-neutral-500">Test cards: 4242 4242 4242 4242 works, 4000 0000 0000 0002 is declined.</p>
                        <p class="field-error hidden" id="cardNumberError"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="expiry" class="field-label">Expiry</label>
                            <input type="text" id="expiry" class="input" placeholder="08 / 27" maxlength="7">
                            <p class="field-error hidden" id="expiryError"></p>
                        </div>
                        <div>
                            <label for="cvc" class="field-label">CVC</label>
                            <input type="password" id="cvc" class="input" placeholder="•••" maxlength="4" inputmode="numeric">
                            <p class="field-error hidden" id="cvcError"></p>
                        </div>
                    </div>
                </div>

                <!-- Other methods: nothing to type -->
                <div id="otherMethodNote" class="hidden p-4 rounded-xl bg-info-50 text-info-700 text-sm">
                    You'll confirm this payment in the next step (simulated). Nothing is charged.
                </div>

                <button class="btn btn-primary w-full" id="payBtn" onclick="payNow(<?php echo $eventId; ?>);"><?php echo icon('lock', 'w-[18px] h-[18px]'); ?> Pay <?php echo money($total); ?></button>
            </section>

            <!-- Order summary -->
            <aside class="card w-full lg:w-[400px] shrink-0 flex flex-col gap-5 p-6">
                <h3 class="text-neutral-900">Order summary</h3>
                <div class="flex gap-3">
                    <img src="<?php echo eventImage($event); ?>" alt="" class="w-20 h-20 rounded-xl object-cover bg-primary-100">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-neutral-900"><?php echo e($event['event_name']); ?></p>
                        <p class="text-xs text-neutral-500 mt-1"><?php echo niceDate($event['event_date']); ?> · <?php echo niceTime($event['event_time']); ?></p>
                        <p class="text-xs text-neutral-500"><?php echo e($event['event_venue']); ?></p>
                    </div>
                </div>
                <div class="flex flex-col gap-2 text-sm">
                    <div class="flex justify-between text-neutral-600"><span><?php echo $ticketType; ?> ticket × 1</span><span><?php echo money($event['ticket_price']); ?></span></div>
                    <div class="flex justify-between text-neutral-600"><span>Service fee</span><span><?php echo money(SERVICE_FEE); ?></span></div>
                </div>
                <hr class="border-neutral-100">
                <div class="flex justify-between text-base font-semibold text-neutral-900"><span>Total</span><span><?php echo money($total); ?></span></div>
            </aside>
        </div>
    </main>

    <!-- Processing popup (03.04) -->
    <div id="processingModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4">
        <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
            <span class="flex items-center justify-center w-14 h-14 rounded-full bg-primary-50 text-primary-600"><?php echo icon('clock', 'w-[26px] h-[26px]'); ?></span>
            <h3 class="text-neutral-900">Processing your payment…</h3>
            <p class="text-sm text-neutral-600">Please don't close this window. This usually takes a few seconds.</p>
            <div class="w-full h-1.5 rounded-full bg-neutral-100 overflow-hidden">
                <div class="h-full w-2/3 rounded-full bg-primary-500 animate-pulse"></div>
            </div>
        </div>
    </div>

    <!-- Payment failed popup (03.05) -->
    <div id="failedModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4">
        <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
            <span class="flex items-center justify-center w-14 h-14 rounded-full bg-danger-50 text-danger-600"><?php echo icon('x-circle', 'w-[26px] h-[26px]'); ?></span>
            <h3 class="text-neutral-900">Payment failed</h3>
            <p class="text-sm text-neutral-600" id="failedText">Your card was declined (simulated). No money was taken. Check the details or try another method.</p>
            <div class="grid grid-cols-2 gap-3 w-full">
                <button class="btn btn-outline" onclick="closeModal('failedModal');">Change method</button>
                <button class="btn btn-primary" onclick="closeModal('failedModal'); payNow(<?php echo $eventId; ?>);">Try again</button>
            </div>
        </div>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
    <script src="api/checkout.js"></script>
</body>

</html>
