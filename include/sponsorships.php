<?php
    // Sponsorship proposals and their messages. Used by the sponsor and admin dashboards.
    // A proposal is saved in 2 tables:
    //   sponsorship_request = the details (amount, type, status...)
    //   sponsorship         = which sponsor sent it and for which event
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php';

    // The kinds of sponsorship a sponsor can pick
    const SPONSORSHIP_TYPES = ['Cash sponsorship', 'Prize sponsorship', 'In-kind (goods)', 'Food and refreshments', 'Media and printing'];

    // approval_status ids
    const PROPOSAL_PENDING = 1;
    const PROPOSAL_APPROVED = 2;
    const PROPOSAL_REJECTED = 3;
    const PROPOSAL_WITHDRAWN = 4;
    const PROPOSAL_DRAFT = 5;

    // The SELECT used to list proposals, with the event, the sponsor and the status name.
    // "unread" counts messages the other side sent that were not opened yet.
    function proposalSelectQuery($reader = 'sponsor') {
        $otherSide = $reader == 'sponsor' ? 'admin' : 'sponsor';
        return "SELECT `sponsorship`.`sponsorship_id`, `sponsorship`.`user_email`, `sponsorship_request`.*,
                    `approval_status`.`approval_status_name` AS `status`,
                    `event`.`event_id`, `event`.`event_name`, `event`.`event_date`, `event`.`event_venue`, `event`.`created_by`,
                    `user`.`f_name`, `user`.`l_name`, `user`.`organisation`,
                    (SELECT COUNT(*) FROM `chat_with_admin` c WHERE c.`sponsorship_id` = `sponsorship`.`sponsorship_id`
                        AND c.`sender` = '$otherSide' AND c.`is_read` = 0) AS `unread`
                FROM `sponsorship`
                INNER JOIN `sponsorship_request` ON `sponsorship`.`sponsorship_request` = `sponsorship_request`.`sponsorship_request_id`
                INNER JOIN `approval_status` ON `sponsorship_request`.`approval_status` = `approval_status`.`approval_status_id`
                INNER JOIN `event` ON `sponsorship`.`event_event_id` = `event`.`event_id`
                INNER JOIN `user` ON `sponsorship`.`user_email` = `user`.`email`";
    }

    // Find one proposal by its sponsorship id (or null)
    function findProposal($sponsorshipId, $reader = 'sponsor') {
        $proposal_rs = Database::prepared(proposalSelectQuery($reader) . " WHERE `sponsorship`.`sponsorship_id` = ?", "i", [$sponsorshipId]);
        if ($proposal_rs->num_rows == 0) {
            return null;
        }
        return $proposal_rs->fetch_assoc();
    }

    // Company name, or the person's name if there is no company
    function sponsorName($proposal) {
        if ($proposal['organisation'] != '') {
            return $proposal['organisation'];
        }
        return $proposal['f_name'] . ' ' . $proposal['l_name'];
    }

    // Table of proposals (screens 06.01, 06.04 and the admin's 07.11).
    // $link is the page that opens one proposal, the id is added at the end.
    function proposalTable($proposal_rs, $link, $showSponsor = false) {
        $html = '<div class="overflow-x-auto"><table class="w-full min-w-[640px] text-sm">';
        $html .= '<thead><tr class="bg-neutral-50 text-left text-xs font-semibold uppercase tracking-wide text-neutral-500">';
        if ($showSponsor) {
            $html .= '<th class="px-6 py-3">Sponsor</th>';
        }
        $html .= '<th class="px-6 py-3">Event</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Submitted</th><th class="px-6 py-3">Status</th><th class="px-6 py-3"></th></tr></thead><tbody>';

        while ($proposal = $proposal_rs->fetch_assoc()) {
            $html .= '<tr class="border-t border-neutral-100 hover:bg-neutral-50">';
            if ($showSponsor) {
                $html .= '<td class="px-6 py-4"><p class="font-semibold text-neutral-900">' . e(sponsorName($proposal)) . '</p><p class="text-xs text-neutral-500">' . e($proposal['user_email']) . '</p></td>';
            }
            $html .= '<td class="px-6 py-4"><p class="font-semibold text-neutral-900">' . e($proposal['event_name']) . '</p>';
            $html .= '<p class="text-xs text-neutral-500">' . date('j M Y', strtotime($proposal['event_date'])) . ' &middot; ' . e($proposal['event_venue']) . '</p></td>';
            $html .= '<td class="px-6 py-4 font-semibold text-neutral-900 whitespace-nowrap">' . e(money($proposal['amount'])) . '</td>';
            $html .= '<td class="px-6 py-4 text-neutral-600 whitespace-nowrap">' . date('j M Y', strtotime($proposal['sponsorship_request_date_time'])) . '</td>';
            $html .= '<td class="px-6 py-4">' . badge($proposal['status']) . '</td>';
            $html .= '<td class="px-6 py-4 text-right whitespace-nowrap">';
            if ($proposal['unread'] > 0) {
                $html .= '<span class="inline-flex items-center gap-1 mr-2 text-xs font-semibold text-primary-700">' . icon('message', 'w-4 h-4') . $proposal['unread'] . ' new</span>';
            }
            $html .= '<a href="' . e($link . $proposal['sponsorship_id']) . '" class="btn btn-sm btn-outline">View</a></td>';
            $html .= '</tr>';
        }

        return $html . '</tbody></table></div>';
    }

    // The messages of one proposal as chat bubbles. My own messages are orange and on the right.
    function chatBubbles($sponsorshipId, $reader) {
        $message_rs = Database::prepared("SELECT `chat_with_admin`.*, `admin`.`name` AS `admin_name` FROM `chat_with_admin`
            INNER JOIN `admin` ON `chat_with_admin`.`admin_admin_email` = `admin`.`email`
            WHERE `sponsorship_id` = ? ORDER BY `datetime` ASC, `chat_id` ASC", "i", [$sponsorshipId]);

        if ($message_rs->num_rows == 0) {
            return '<p class="py-8 text-center text-sm text-neutral-500">No messages yet. Say hello to start the conversation.</p>';
        }

        $html = '';
        while ($message = $message_rs->fetch_assoc()) {
            $isMine = $message['sender'] == $reader;
            if ($isMine) {
                $who = 'You';
            } else if ($message['sender'] == 'admin') {
                $who = $message['admin_name'] . ' (Admin)';
            } else {
                $who = 'Sponsor';
            }
            $html .= '<div class="flex ' . ($isMine ? 'justify-end' : 'justify-start') . '">';
            $html .= '<div class="flex flex-col gap-1 max-w-[80%] p-3.5 rounded-[14px] ' . ($isMine ? 'bg-primary-500 text-white' : 'bg-neutral-50 text-neutral-800') . '">';
            $html .= '<span class="text-xs ' . ($isMine ? 'text-primary-100' : 'text-neutral-500') . '">' . e($who) . ' &middot; ' . date('j M, g:i A', strtotime($message['datetime'])) . '</span>';
            $html .= '<span class="text-sm whitespace-pre-line">' . e($message['message']) . '</span>';
            $html .= '</div></div>';
        }

        // Opening the chat means the reader has now seen the other side's messages
        $otherSide = $reader == 'sponsor' ? 'admin' : 'sponsor';
        Database::prepared("UPDATE `chat_with_admin` SET `is_read` = 1 WHERE `sponsorship_id` = ? AND `sender` = ?", "is", [$sponsorshipId, $otherSide]);

        return $html;
    }

    // Box to write a new message under the bubbles
    function chatComposer($sponsorshipId) {
        return '<div class="flex items-end gap-3 pt-2">
            <div class="flex-1">
                <label for="chatMessage" class="sr-only">Message</label>
                <textarea id="chatMessage" class="input min-h-[48px]" rows="1" maxlength="1000" placeholder="Write a message..."></textarea>
                <p class="field-error hidden" id="chatMessageError"></p>
            </div>
            <button class="btn btn-primary" id="sendMessageBtn" onclick="sendChatMessage(' . (int)$sponsorshipId . ');">' . icon('send', 'w-[18px] h-[18px]') . ' Send</button>
        </div>';
    }
?>
