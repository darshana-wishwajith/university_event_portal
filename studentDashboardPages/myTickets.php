<?php
    // My tickets (screens 04.04 and 03.07)
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/registration.php';

    $email = $user['email'];
    $tab = ($_GET['tab'] ?? 'active') == 'used' ? 'used' : 'active';

    // Active = still valid and the event is today or later. Used = everything else.
    $activeWhere = "`event_ticket`.`ticket_validity` = 1 AND `event`.`event_date` >= CURDATE()";
    $usedWhere = "(`event_ticket`.`ticket_validity` = 0 OR `event`.`event_date` < CURDATE())";

    $countQuery = "SELECT COUNT(*) AS `total` FROM `event_ticket` INNER JOIN `event` ON `event_ticket`.`ticket_event_id` = `event`.`event_id` WHERE `ticket_user_id` = ? AND ";
    $activeCount = Database::prepared($countQuery . $activeWhere, "s", [$email])->fetch_assoc()['total'];
    $usedCount = Database::prepared($countQuery . $usedWhere, "s", [$email])->fetch_assoc()['total'];

    $code_rs = Database::prepared("SELECT `ticket_code` FROM `event_ticket` INNER JOIN `event` ON `event_ticket`.`ticket_event_id` = `event`.`event_id`
        WHERE `ticket_user_id` = ? AND " . ($tab == 'active' ? $activeWhere : $usedWhere) . " ORDER BY `event`.`event_date` " . ($tab == 'active' ? 'ASC' : 'DESC'), "s", [$email]);

    dashboardStart($menuKey, 'tickets', 'My tickets', $activeCount . ' active ticket' . ($activeCount == 1 ? '' : 's'));
?>

<?php echo tabsBar([['active', 'Active', $activeCount], ['used', 'Used', $usedCount]], $tab, dashboardLink('tickets')); ?>

<?php if ($code_rs->num_rows == 0) { ?>
    <div class="card">
        <?php echo $tab == 'active'
            ? emptyState('No active tickets', 'Register for an event and your ticket will appear here.', 'Browse events', "window.location='events.php'", 'ticket')
            : emptyState('No used tickets yet', 'Tickets of past or cancelled registrations show up here.', null, null, 'ticket'); ?>
    </div>
<?php } else { ?>
    <div class="flex flex-col gap-6">
        <?php while ($row = $code_rs->fetch_assoc()) {
            $ticket = findTicket($row['ticket_code']); ?>
            <div class="flex flex-col gap-3 max-w-[642px]" data-ticket-wrap>
                <?php echo ticketCard($ticket); ?>
                <?php if ($tab == 'active') { ?>
                    <div class="flex flex-wrap justify-end gap-2">
                        <a href="<?php echo calendarLink($ticket['event_name'], $ticket['event_date'], $ticket['event_time'], $ticket['event_venue']); ?>" target="_blank" class="btn btn-sm btn-outline"><?php echo icon('calendar', 'w-4 h-4'); ?> Add to calendar</a>
                        <button class="btn btn-sm btn-primary" onclick="downloadTicket(this);"><?php echo icon('download', 'w-4 h-4'); ?> Download PDF</button>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <div class="flex items-start gap-3 p-4 max-w-[642px] rounded-2xl border border-neutral-100 bg-white shadow-xs">
        <span class="flex items-center justify-center w-8 h-8 shrink-0 rounded-full bg-info-50 text-info-700"><?php echo icon('info', 'w-[18px] h-[18px]'); ?></span>
        <div>
            <p class="text-sm font-semibold text-neutral-900">Tip</p>
            <p class="text-sm text-neutral-600">Tickets work offline once downloaded. Show the QR code at the entrance.</p>
        </div>
    </div>
<?php } ?>

<script>
    // Draw the QR codes after the page (and the QR library) has loaded
    window.addEventListener("load", function () {
        drawTicketQRCodes();
    });
</script>

<?php dashboardEnd(); ?>
