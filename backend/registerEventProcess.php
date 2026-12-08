<?php
    // Register the signed in user for a FREE event (screen 03.02)
    // Paid events go through checkout.php and backend/paymentProcess.php instead.
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $user = currentUser();
    $event = findEvent((int)($_POST['eventId'] ?? 0));

    // Check the user, the event, the seats and the deadline
    $error = registrationError($user, $event);
    if ($error != "") {
        echo json_encode(["success" => false, "message" => $error]);
        exit();
    }

    if ($event['event_payment_status_name'] == 'paid') {
        echo json_encode(["success" => false, "message" => "This is a paid event. Please continue to payment."]);
        exit();
    }

    $ticketCode = createTicket($user['email'], $event['event_id']);

    // Email the ticket. The registration is already saved, so a failed email is not an error.
    $emailSent = sendTicketEmail($user['email'], $ticketCode);

    echo json_encode([
        "success" => true,
        "ticketCode" => $ticketCode,
        "emailSent" => $emailSent,
    ]);
?>
