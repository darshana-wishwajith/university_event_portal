<?php
    // Simulated payment for a PAID event (screens 03.03 to 03.06)
    // No real money is taken. The card number 4000 0000 0000 0002 always fails,
    // so the "payment failed" screen can be tested.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $user = currentUser();
    $event = findEvent((int)($_POST['eventId'] ?? 0));
    $method = $_POST['method'] ?? '';

    $error = registrationError($user, $event);
    if ($error != "") {
        echo json_encode(["success" => false, "message" => $error]);
        exit();
    }

    if ($event['event_payment_status_name'] != 'paid') {
        echo json_encode(["success" => false, "message" => "This event is free. Register from the event page."]);
        exit();
    }

    if (!in_array($method, ['card', 'wallet', 'bank'])) {
        echo json_encode(["success" => false, "message" => "Choose a payment method."]);
        exit();
    }

    // Check the card details (only for card payments)
    if ($method == 'card') {
        $cardName = trim($_POST['cardName'] ?? '');
        $cardNumber = preg_replace('/[^0-9]/', '', $_POST['cardNumber'] ?? '');
        $expiry = $_POST['expiry'] ?? '';
        $cvc = $_POST['cvc'] ?? '';

        $errors = [];
        if ($cardName == '') {
            $errors['cardName'] = "Enter the name on the card.";
        }
        if (strlen($cardNumber) != 16) {
            $errors['cardNumber'] = "Card number must have 16 digits.";
        }
        if (!preg_match('/^(0[1-9]|1[0-2]) ?\/ ?[0-9]{2}$/', $expiry)) {
            $errors['expiry'] = "Use MM / YY.";
        }
        if (!preg_match('/^[0-9]{3,4}$/', $cvc)) {
            $errors['cvc'] = "3 or 4 digits.";
        }
        if (count($errors) > 0) {
            echo json_encode(["success" => false, "errors" => $errors, "message" => "Check the card details."]);
            exit();
        }

        // The test "declined" card (like real payment test cards)
        if ($cardNumber == '4000000000000002') {
            echo json_encode(["success" => false, "declined" => true, "message" => "Your card was declined (simulated). No money was taken."]);
            exit();
        }
    }

    // Save the ticket and the payment
    $ticketCode = createTicket($user['email'], $event['event_id']);

    $price = $event['ticket_price'];
    $total = $price + SERVICE_FEE;
    $tempReceipt = 'NEW-' . bin2hex(random_bytes(6));
    Database::prepared(
        "INSERT INTO `payment` (`receipt_no`, `user_email`, `event_id`, `ticket_price`, `service_fee`, `total`, `method`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, 'paid')",
        "ssiddds",
        [$tempReceipt, $user['email'], $event['event_id'], $price, SERVICE_FEE, $total, $method]
    );
    // Receipt number looks like UEP-R-00008
    $receiptNo = 'UEP-R-' . str_pad(Database::$connection->insert_id, 5, '0', STR_PAD_LEFT);
    Database::prepared("UPDATE `payment` SET `receipt_no` = ? WHERE `receipt_no` = ?", "ss", [$receiptNo, $tempReceipt]);

    $emailSent = sendTicketEmail($user['email'], $ticketCode);

    echo json_encode([
        "success" => true,
        "redirect" => "paymentSuccess.php?receipt=" . $receiptNo . "&ticket=" . $ticketCode,
        "emailSent" => $emailSent,
    ]);
?>
