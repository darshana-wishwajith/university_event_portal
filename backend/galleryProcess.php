<?php
    // Admins approve, hide and upload gallery media (screens 07.14 and 07.15)
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'database/DBConnection.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/adminTools.php';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/mediaUpload.php';

    $user = currentUser();
    if ($user == null || !in_array($user['role_name'], ['admin', 'super admin'])) {
        echo json_encode(["success" => false, "message" => "Please sign in as an admin."]);
        exit();
    }

    $action = $_POST['action'] ?? '';

    // ---------- Approve or hide the ticked items ----------
    if ($action == 'approve' || $action == 'reject') {
        // The ids come as one text separated by commas, for example "4,9"
        $ids = array_map('intval', array_filter(explode(',', $_POST['ids'] ?? '')));
        if (count($ids) == 0) {
            echo json_encode(["success" => false, "message" => "Tick at least one photo or video first."]);
            exit();
        }

        // Only change items that belong to events this admin manages
        $status = $action == 'approve' ? 2 : 3;
        $changed = Database::prepared("UPDATE `media_album`
            INNER JOIN `media_gallery` ON `media_album`.`media_gallery` = `media_gallery`.`media_gallery_id`
            SET `media_album`.`approval_status` = ?
            WHERE `media_album`.`media_album_id` IN " . idList($ids) . " AND `media_gallery`.`event` IN " . idList(managedEventIds($user)), "i", [$status]);

        logActivity($user, $status == 2 ? 'Approved gallery media' : 'Hid gallery media', $changed . ' item' . ($changed == 1 ? '' : 's'), 'image');
        echo json_encode(["success" => true, "message" => $changed . " item" . ($changed == 1 ? " was" : "s were") . " updated."]);
        exit();
    }

    // ---------- Upload ----------
    if ($action == 'upload') {
        $eventId = (int)($_POST['eventId'] ?? 0);
        if (!canManageEvent($user, $eventId)) {
            echo json_encode(["success" => false, "message" => "Choose one of your events."]);
            exit();
        }

        $files = $_FILES['media'] ?? null;
        $error = checkMediaFiles($files, 10);
        if ($error != "") {
            echo json_encode(["success" => false, "errors" => ["galleryFiles" => $error]]);
            exit();
        }

        // Publish now (2) or keep waiting for approval (1)
        $status = ($_POST['publishNow'] ?? '1') == '1' ? 2 : 1;
        $count = saveMediaFiles($files, $eventId, $user['email'], $status);

        $event = Database::prepared("SELECT `event_name` FROM `event` WHERE `event_id` = ?", "i", [$eventId])->fetch_assoc();
        logActivity($user, 'Uploaded ' . $count . ' media', $event['event_name'], 'image');
        echo json_encode(["success" => true, "message" => $count . " file" . ($count == 1 ? " was" : "s were") . " uploaded."]);
        exit();
    }

    echo json_encode(["success" => false, "message" => "Unknown action."]);
?>
