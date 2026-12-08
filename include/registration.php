<?php
    // Functions for registering to events and making tickets.
    // Used by backend/registerEventProcess.php (free events) and backend/paymentProcess.php (paid events).

    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php';

    // The service fee added to every paid ticket (LKR)
    define('SERVICE_FEE', 20);

    // Get one event with all its details, or null when it does not exist
    function findEvent($eventId) {
        $event = Database::prepared(eventSelectQuery() . " WHERE `event`.`event_id` = ?", "i", [$eventId])->fetch_assoc();
        return $event ? $event : null;
    }

    // Check if a user can register for an event.
    // Returns an error message, or an empty text when everything is fine.
    function registrationError($user, $event) {
        if ($user == null) {
            return "Please sign in to register.";
        }
        if (!in_array($user['role_name'], ['internal student', 'external user'])) {
            return "Only students and external users can register for events.";
        }
        if ($event == null || $event['is_published'] == 0) {
            return "This event does not exist.";
        }
        if ($event['event_participation_eligibilty_name'] == 'private' && $user['role_name'] != 'internal student') {
            return "This event is only for university students.";
        }

        $state = registrationState($event);
        if ($state == 'past') {
            return "This event has already ended.";
        }
        if ($state == 'closed') {
            return "The registration deadline has passed.";
        }
        if ($state == 'full') {
            return "Sorry, this event is full.";
        }

        // Already registered (and not cancelled)?
        $check = Database::prepared("SELECT * FROM `event_registration` WHERE `user_email` = ? AND `event_event_id` = ? AND `status` = 'registered'", "si", [$user['email'], $event['event_id']]);
        if ($check->num_rows > 0) {
            return "You are already registered for this event.";
        }

        return "";
    }

    // Save the registration and make a new ticket. Returns the ticket code.
    function createTicket($email, $eventId) {
        // A user who cancelled before already has a row, so we only switch it back to "registered"
        $old = Database::prepared("SELECT * FROM `event_registration` WHERE `user_email` = ? AND `event_event_id` = ?", "si", [$email, $eventId]);
        if ($old->num_rows > 0) {
            Database::prepared("UPDATE `event_registration` SET `status` = 'registered', `registered_date` = CURDATE(), `reminder_sent` = 0 WHERE `user_email` = ? AND `event_event_id` = ?", "si", [$email, $eventId]);
        } else {
            Database::prepared("INSERT INTO `event_registration` (`user_email`, `event_event_id`, `registered_date`, `status`) VALUES (?, ?, CURDATE(), 'registered')", "si", [$email, $eventId]);
        }

        // Save the ticket with a temporary code first, so we can use its new id in the real code
        $tempCode = 'NEW-' . bin2hex(random_bytes(6));
        Database::prepared("INSERT INTO `event_ticket` (`ticket_code`, `ticket_user_id`, `ticket_event_id`, `ticket_issued_date_time`, `ticket_validity`) VALUES (?, ?, ?, NOW(), 1)", "ssi", [$tempCode, $email, $eventId]);
        $ticketId = Database::$connection->insert_id;

        // Real code looks like UEP-2026-00027
        $ticketCode = 'UEP-' . date('Y') . '-' . str_pad($ticketId, 5, '0', STR_PAD_LEFT);
        Database::prepared("UPDATE `event_ticket` SET `ticket_code` = ? WHERE `event_ticket_id` = ?", "si", [$ticketCode, $ticketId]);

        // Tell the user in the dashboard too
        $event = findEvent($eventId);
        addNotification($email, 'Ticket ready', 'Your ticket for ' . $event['event_name'] . ' is ready.', 'ticket', 'ticket.php?code=' . $ticketCode);

        return $ticketCode;
    }

    // Get a ticket with its event and owner details, or null when it does not exist
    function findTicket($ticketCode) {
        $ticket = Database::prepared(
            "SELECT `event_ticket`.*, `user`.`f_name`, `user`.`l_name`, `user`.`registration_number`, `user_role`.`role_name`,
                `event`.`event_name`, `event`.`event_date`, `event`.`event_time`, `event`.`event_venue`, `event`.`ticket_price`,
                `event_payment_status`.`event_payment_status_name`, `faculty`.`faculty_name`, `event_registration`.`status` AS `registration_status`
             FROM `event_ticket`
             INNER JOIN `user` ON `event_ticket`.`ticket_user_id` = `user`.`email`
             INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id`
             INNER JOIN `event` ON `event_ticket`.`ticket_event_id` = `event`.`event_id`
             INNER JOIN `event_payment_status` ON `event`.`event_payment_status` = `event_payment_status`.`event_payment_status_id`
             LEFT JOIN `faculty` ON `event`.`faculty_id` = `faculty`.`faculty_id`
             INNER JOIN `event_registration` ON `event_registration`.`user_email` = `event_ticket`.`ticket_user_id` AND `event_registration`.`event_event_id` = `event_ticket`.`ticket_event_id`
             WHERE `event_ticket`.`ticket_code` = ?",
            "s", [$ticketCode])->fetch_assoc();
        return $ticket ? $ticket : null;
    }

    // Email the ticket to the user. Returns true when the email was sent.
    function sendTicketEmail($email, $ticketCode) {
        include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'email/templates.php';
        $ticket = findTicket($ticketCode);

        $content = ticketEmailBox($ticket);
        $html = emailTemplate(
            "You're going to " . e($ticket['event_name']) . "!",
            "Hi " . e($ticket['f_name']) . ", your registration is confirmed. Show your ticket's QR code at the entrance.",
            $content,
            "Open my ticket",
            siteUrl() . "ticket.php?code=" . urlencode($ticketCode)
        );

        $mail = new Email();
        return $mail->send("Your ticket for " . $ticket['event_name'], $html, $email);
    }
?>
