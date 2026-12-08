<?php
    // Reusable pieces of the v2 design (event card, announcement card, empty state...)
    // Each function returns HTML, so a page can simply "echo" it.
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    // The SELECT used everywhere we list events.
    // It joins every lookup table and also counts registrations, approved sponsors and their money.
    function eventSelectQuery() {
        return "SELECT `event`.*,
                    `event_categories`.`category_name`,
                    `event_happening_status`.`event_happening_status_name`,
                    `event_participation_eligibilty`.`event_participation_eligibilty_name`,
                    `event_payment_status`.`event_payment_status_name`,
                    `event_image`.`event_image_path`,
                    `faculty`.`faculty_name`,
                    `department`.`department_name`,
                    (SELECT COUNT(*) FROM `event_registration` r
                        WHERE r.`event_event_id` = `event`.`event_id` AND r.`status` = 'registered') AS `registered_count`,
                    (SELECT COALESCE(SUM(sr.`amount`), 0) FROM `Sponsorship` s
                        INNER JOIN `sponsorship_request` sr ON s.`sponsorship_request` = sr.`sponsorship_request_id`
                        WHERE s.`event_event_id` = `event`.`event_id` AND sr.`approval_status` = 2) AS `sponsored_amount`,
                    (SELECT COUNT(*) FROM `Sponsorship` s
                        INNER JOIN `sponsorship_request` sr ON s.`sponsorship_request` = sr.`sponsorship_request_id`
                        WHERE s.`event_event_id` = `event`.`event_id` AND sr.`approval_status` = 2) AS `sponsor_count`
                FROM `event`
                LEFT JOIN `event_categories` ON `event`.`category_id` = `event_categories`.`category_id`
                LEFT JOIN `event_happening_status` ON `event`.`event_happening_status` = `event_happening_status`.`event_happening_status_id`
                LEFT JOIN `event_participation_eligibilty` ON `event`.`event_participation_eligibilty` = `event_participation_eligibilty`.`event_participation_eligibilty_id`
                LEFT JOIN `event_payment_status` ON `event`.`event_payment_status` = `event_payment_status`.`event_payment_status_id`
                LEFT JOIN `event_image` ON `event`.`event_image_id` = `event_image`.`event_image_id`
                LEFT JOIN `faculty` ON `event`.`faculty_id` = `faculty`.`faculty_id`
                LEFT JOIN `department` ON `event`.`department_id` = `department`.`department_id`";
    }

    // Decide if people can still register for an event.
    // Returns 'open', 'past', 'closed' (deadline passed) or 'full'
    function registrationState($event) {
        $today = date('Y-m-d');

        if ($event['event_date'] < $today || $event['event_happening_status_name'] == 'past') {
            return 'past';
        }
        if ($event['registration_deadline'] != null && $event['registration_deadline'] < $today) {
            return 'closed';
        }
        if ($event['capacity'] != null && $event['registered_count'] >= $event['capacity']) {
            return 'full';
        }
        return 'open';
    }

    // Who organises the event: the faculty name, or "University" when there is none
    function organiserName($event) {
        if (!empty($event['faculty_name'])) {
            return ucwords($event['faculty_name']);
        }
        return 'Rajarata University';
    }

    // Image of the event, or the placeholder when it has none
    function eventImage($event) {
        $path = $event['event_image_path'] ?? '';
        if ($path == '') {
            $path = 'assets/Event_Images/event_img_placeholder.png';
        }
        return BASE_URL . $path;
    }

    // Price text: "Free" or "LKR 500"
    function eventPrice($event) {
        if ($event['event_payment_status_name'] == 'paid') {
            return money($event['ticket_price']);
        }
        return 'Free';
    }

    // Event card used on the landing page, browse page and sponsor page
    // $cta is the button text, $link is where the card goes
    function eventCard($event, $cta = 'View details', $link = null) {
        if ($link == null) {
            $link = BASE_URL . 'eventReview.php?eventId=' . (int)$event['event_id'];
        }
        $isPaid = $event['event_payment_status_name'] == 'paid';

        $html = '<a href="' . e($link) . '" class="card group flex flex-col overflow-hidden !rounded-[18px] shadow-sm hover:shadow-lg transition-shadow">';

        // Cover image with the price and status badges on top
        $html .= '<div class="relative h-[190px] bg-primary-200 overflow-hidden">';
        $html .= '<img src="' . e(eventImage($event)) . '" alt="" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">';
        $html .= '<div class="absolute top-3.5 left-3.5 flex gap-2">' . badge($isPaid ? 'Paid' : 'Free') . badge($event['event_happening_status_name']) . '</div>';
        $html .= '</div>';

        // Body: organiser, title, date, time and venue
        $html .= '<div class="flex flex-col flex-1 gap-3 p-[18px]">';
        $html .= '<p class="overline text-primary-700">' . e($event['category_name']) . ' &middot; ' . e(organiserName($event)) . '</p>';
        $html .= '<h4 class="text-neutral-900 leading-snug line-clamp-2">' . e($event['event_name']) . '</h4>';
        $html .= '<div class="flex flex-col gap-2 text-[13px] text-neutral-600">';
        $html .= '<span class="flex items-center gap-2">' . icon('calendar', 'w-4 h-4 text-neutral-500') . e(niceDate($event['event_date'])) . '</span>';
        $html .= '<span class="flex items-center gap-2">' . icon('clock', 'w-4 h-4 text-neutral-500') . e(niceTime($event['event_time'])) . '</span>';
        $html .= '<span class="flex items-center gap-2">' . icon('map-pin', 'w-4 h-4 text-neutral-500') . '<span class="truncate">' . e($event['event_venue']) . '</span></span>';
        $html .= '</div>';

        // Footer: price and button
        $html .= '<div class="flex items-end justify-between gap-3 mt-auto pt-1">';
        $html .= '<div>';
        if ($isPaid) {
            $html .= '<p class="text-xs font-medium text-neutral-500">From</p>';
        }
        $html .= '<p class="text-lg font-semibold text-neutral-900">' . e(eventPrice($event)) . '</p></div>';
        $html .= '<span class="btn btn-sm btn-primary">' . e($cta) . '</span>';
        $html .= '</div></div></a>';

        return $html;
    }

    // Announcement card. Clicking it opens the announcement in a popup
    function announcementCard($announcement) {
        $html = '<button type="button" class="card flex gap-4 p-[18px] text-left hover:shadow-md transition-shadow cursor-pointer w-full"';
        $html .= ' onclick="openAnnouncement(this);"';
        $html .= ' data-title="' . e($announcement['title']) . '"';
        $html .= ' data-body="' . e($announcement['body']) . '"';
        $html .= ' data-date="' . e(date('j M Y, g:i A', strtotime($announcement['published_at']))) . '"';
        $html .= ' data-image="' . e($announcement['image_path'] ? BASE_URL . $announcement['image_path'] : '') . '">';
        $html .= '<span class="flex items-center justify-center shrink-0 w-11 h-11 rounded-xl bg-info-50 text-info-700">' . icon('megaphone', 'w-[22px] h-[22px]') . '</span>';
        $html .= '<span class="flex flex-col gap-1 min-w-0">';
        $html .= '<span class="text-sm font-semibold text-neutral-900">' . e($announcement['title']) . '</span>';
        $html .= '<span class="text-[13px] text-neutral-600 line-clamp-2">' . e($announcement['body']) . '</span>';
        $html .= '<span class="text-xs font-medium text-neutral-400">' . e(timeAgo($announcement['published_at'])) . '</span>';
        $html .= '</span></button>';
        return $html;
    }

    // Message shown when a list has nothing to show
    function emptyState($title, $text, $buttonText = null, $buttonAction = null, $iconName = 'search') {
        $html = '<div class="flex flex-col items-center text-center gap-3 py-16 px-6">';
        $html .= '<span class="flex items-center justify-center w-14 h-14 rounded-full bg-primary-50 text-primary-600">' . icon($iconName, 'w-7 h-7') . '</span>';
        $html .= '<h4 class="text-neutral-900">' . e($title) . '</h4>';
        $html .= '<p class="text-sm text-neutral-600 max-w-sm">' . e($text) . '</p>';
        if ($buttonText != null) {
            $html .= '<button type="button" class="btn btn-outline mt-2" onclick="' . e($buttonAction) . '">' . e($buttonText) . '</button>';
        }
        $html .= '</div>';
        return $html;
    }

    // Progress bar: sponsorship money raised against the event's goal
    function budgetProgress($raised, $goal, $sponsorCount) {
        $percent = $goal > 0 ? min(100, round($raised / $goal * 100)) : 0;
        $html = '<div class="card flex flex-col gap-3.5 p-5">';
        $html .= '<div class="flex justify-between text-sm font-semibold"><span class="text-neutral-800">Sponsorship raised</span><span class="text-primary-700">' . $percent . '%</span></div>';
        $html .= '<div class="h-2.5 rounded-full bg-neutral-100 overflow-hidden" role="progressbar" aria-valuenow="' . $percent . '" aria-valuemin="0" aria-valuemax="100"><div class="h-full rounded-full bg-primary-500" style="width:' . $percent . '%"></div></div>';
        $html .= '<div class="flex justify-between text-[13px] text-neutral-600"><span>' . e(money($raised)) . ' of ' . e(number_format($goal)) . '</span><span>' . (int)$sponsorCount . ' sponsor' . ($sponsorCount == 1 ? '' : 's') . '</span></div>';
        $html .= '</div>';
        return $html;
    }

    // "2 hours ago", "3 days ago" or a date for older items
    function timeAgo($datetime) {
        $seconds = time() - strtotime($datetime);
        if ($seconds < 60) return 'Just now';
        if ($seconds < 3600) return floor($seconds / 60) . ' min ago';
        if ($seconds < 86400) return floor($seconds / 3600) . ' h ago';
        if ($seconds < 86400 * 2) return 'Yesterday';
        if ($seconds < 86400 * 7) return floor($seconds / 86400) . ' days ago';
        return date('j M Y', strtotime($datetime));
    }
?>
<?php
    // The popup that shows one announcement (filled by openAnnouncement() in script.js)
    function announcementModal() {
        return '
        <div id="announcementModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal(\'announcementModal\');">
            <div class="card w-full max-w-[560px] max-h-[90vh] overflow-y-auto !rounded-[20px] shadow-xl" role="dialog" aria-modal="true" aria-labelledby="announcementTitle">
                <div class="flex items-start justify-between gap-4 p-6 border-b border-neutral-100">
                    <div>
                        <h3 id="announcementTitle" class="text-neutral-900"></h3>
                        <p id="announcementDate" class="mt-1 text-[13px] text-neutral-500"></p>
                    </div>
                    <button type="button" class="icon-btn" onclick="closeModal(\'announcementModal\');" aria-label="Close">' . icon('x') . '</button>
                </div>
                <div class="p-6 flex flex-col gap-4">
                    <img id="announcementImage" src="" alt="" class="hidden w-full rounded-xl">
                    <p id="announcementBody" class="text-base leading-6 text-neutral-700 whitespace-pre-line"></p>
                </div>
            </div>
        </div>';
    }
?>
