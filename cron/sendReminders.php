<?php
    // Sends the "your event is tomorrow" email (screen 09.03) to everyone registered for tomorrow's events.
    // Run it once a day, for example with Windows Task Scheduler:
    //   D:\xampp\php\php.exe D:\xampp\htdocs\university_event_portal\cron\sendReminders.php
    // It only works from the command line, not from the browser.

    if (php_sapi_name() != 'cli') {
        exit("Run this file from the command line.");
    }

    // Without a web server there is no DOCUMENT_ROOT, so we set it ourselves
    $_SERVER['DOCUMENT_ROOT'] = realpath(__DIR__ . '/../..');

    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'email/templates.php';

    // Registrations for events that happen tomorrow and did not get a reminder yet
    $rs = Database::search("SELECT `event_registration`.`user_email`, `user`.`f_name`, `event`.*
        FROM `event_registration`
        INNER JOIN `user` ON `event_registration`.`user_email` = `user`.`email`
        INNER JOIN `event` ON `event_registration`.`event_event_id` = `event`.`event_id`
        WHERE `event`.`event_date` = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
        AND `event_registration`.`status` = 'registered'
        AND `event_registration`.`reminder_sent` = 0
        AND `user`.`email_reminders` = 1");

    $sent = 0;
    while ($row = $rs->fetch_assoc()) {
        $html = emailTemplate(
            e($row['event_name']) . " is tomorrow",
            "Hi " . e($row['f_name']) . ", just a reminder that your event starts in 24 hours. Bring your ticket.",
            emailFacts([
                'Date' => niceDate($row['event_date']),
                'Time' => niceTime($row['event_time']),
                'Venue' => e($row['event_venue']),
            ]),
            "Open event",
            siteUrl() . "eventReview.php?eventId=" . $row['event_id']
        );

        $mail = new Email();
        if ($mail->send("Reminder: " . $row['event_name'] . " is tomorrow", $html, $row['user_email'])) {
            // Remember it, so the same person doesn't get the reminder twice
            Database::prepared("UPDATE `event_registration` SET `reminder_sent` = 1 WHERE `user_email` = ? AND `event_event_id` = ?", "si", [$row['user_email'], $row['event_id']]);
            addNotification($row['user_email'], 'Reminder: ' . $row['event_name'] . ' is tomorrow', 'Starts ' . niceTime($row['event_time']) . ' at ' . $row['event_venue'] . '. Bring your ticket.', 'bell', 'eventReview.php?eventId=' . $row['event_id'], 'reminder');
            $sent++;
        }
    }

    echo "Reminders sent: " . $sent . "\n";
?>
