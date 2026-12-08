<?php
    // An admin approves or rejects a sponsorship proposal (screen 07.12)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/sponsorships.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $sponsorshipId = (int)($_POST['sponsorshipId'] ?? 0);
    $decision = $_POST['decision'] ?? '';
    $note = trim($_POST['note'] ?? '');

    if ($decision != 'approve' && $decision != 'reject') {
        echo json_encode(["success" => false, "message" => "Choose approve or reject."]);
        exit();
    }
    if (strlen($note) > 500) {
        echo json_encode(["success" => false, "errors" => ["decisionNote" => "Keep the note under 500 characters."]]);
        exit();
    }
    // A rejection needs a reason, so the sponsor knows what to change
    if ($decision == 'reject' && strlen($note) < 5) {
        echo json_encode(["success" => false, "errors" => ["decisionNote" => "Tell the sponsor why it was rejected."]]);
        exit();
    }

    $proposal = findProposal($sponsorshipId, 'admin');
    if ($proposal == null || !canManageEvent($user, $proposal['event_id'])) {
        echo json_encode(["success" => false, "message" => "Proposal not found."]);
        exit();
    }
    if ($proposal['approval_status'] != PROPOSAL_PENDING) {
        echo json_encode(["success" => false, "message" => "Only pending proposals can be approved or rejected."]);
        exit();
    }

    $status = $decision == 'approve' ? PROPOSAL_APPROVED : PROPOSAL_REJECTED;
    Database::prepared("UPDATE `sponsorship_request` SET `approval_status` = ?, `admin_note` = ?, `decided_at` = NOW() WHERE `sponsorship_request_id` = ?",
        "isi", [$status, $note == '' ? null : $note, $proposal['sponsorship_request_id']]);

    // Tell the sponsor by notification and by email
    addNotification($proposal['user_email'], $status == PROPOSAL_APPROVED ? 'Sponsorship approved' : 'Sponsorship not approved',
        'Your proposal for ' . $proposal['event_name'] . ' was ' . ($status == PROPOSAL_APPROVED ? 'approved.' : 'rejected.'), 'briefcase', 'sponsorDashboard.php?page=proposal&id=' . $sponsorshipId);
    sendSponsorDecisionEmail($sponsorshipId);
    logActivity($user, $status == PROPOSAL_APPROVED ? 'Approved sponsorship' : 'Rejected sponsorship', $proposal['event_name'], 'briefcase');

    echo json_encode(["success" => true, "message" => $status == PROPOSAL_APPROVED ? "The sponsorship was approved." : "The sponsorship was rejected."]);
?>
