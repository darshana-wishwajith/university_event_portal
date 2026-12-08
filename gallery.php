<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Gallery - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'gallery';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';

    // Filters from the url
    $eventFilter = (int)($_GET['event'] ?? 0);
    $yearFilter = (int)($_GET['year'] ?? 0);

    // Events that have photos or videos (for the event filter)
    $event_rs = Database::search("SELECT DISTINCT `event`.`event_id`, `event`.`event_name`, `event`.`event_date` FROM `media_gallery`
        INNER JOIN `event` ON `media_gallery`.`event` = `event`.`event_id` ORDER BY `event`.`event_date` DESC");

    // Years that have media (for the date filter)
    $year_rs = Database::search("SELECT DISTINCT YEAR(`event`.`event_date`) AS `year` FROM `media_gallery`
        INNER JOIN `event` ON `media_gallery`.`event` = `event`.`event_id` ORDER BY `year` DESC");

    // Approved photos and videos that match the filters
    $query = "SELECT `media_album`.*, `event`.`event_name`, `event`.`event_date` FROM `media_album`
        INNER JOIN `media_gallery` ON `media_album`.`media_gallery` = `media_gallery`.`media_gallery_id`
        INNER JOIN `event` ON `media_gallery`.`event` = `event`.`event_id`
        WHERE `media_album`.`approval_status` = 2";
    $types = "";
    $values = [];
    if ($eventFilter != 0) {
        $query .= " AND `event`.`event_id` = ?";
        $types .= "i";
        $values[] = $eventFilter;
    }
    if ($yearFilter != 0) {
        $query .= " AND YEAR(`event`.`event_date`) = ?";
        $types .= "i";
        $values[] = $yearFilter;
    }
    $query .= " ORDER BY `event`.`event_date` DESC, `media_album`.`media_album_id` ASC";
    $media_rs = Database::prepared($query, $types, $values);

    // Keep every item in a list so the lightbox can move to the next one
    $mediaList = [];
    while ($media = $media_rs->fetch_assoc()) {
        // Skip items whose file is missing on the server
        $path = $media['video_path'] ? $media['video_path'] : $media['image_path'];
        if ($path == null || !file_exists($_SERVER['DOCUMENT_ROOT'] . BASE_URL . $path)) {
            continue;
        }

        $mediaList[] = [
            'type' => $media['video_path'] ? 'video' : 'image',
            'src' => BASE_URL . ($media['video_path'] ? $media['video_path'] : $media['image_path']),
            'caption' => $media['media_albumcol'] ?? '',
            'event' => $media['event_name'],
        ];
    }
    ?>

    <main class="flex-1 w-full px-5 md:px-10 xl:px-[120px] pt-12 pb-16 max-w-[1440px] mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8">
            <div>
                <h2 class="text-neutral-900">Gallery</h2>
                <p class="mt-1 text-sm text-neutral-600">Photos and videos from past events</p>
            </div>

            <!-- Filters: changing one reloads the page with the new choice -->
            <form method="GET" class="flex gap-3">
                <div class="w-[200px]">
                    <label for="galleryEvent" class="field-label">Event</label>
                    <select id="galleryEvent" name="event" class="input" onchange="this.form.submit();">
                        <option value="0">All events</option>
                        <?php while ($event = $event_rs->fetch_assoc()) { ?>
                            <option value="<?php echo (int)$event['event_id']; ?>" <?php echo $eventFilter == $event['event_id'] ? 'selected' : ''; ?>><?php echo e($event['event_name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="w-[140px]">
                    <label for="galleryYear" class="field-label">Date</label>
                    <select id="galleryYear" name="year" class="input" onchange="this.form.submit();">
                        <option value="0">Any time</option>
                        <?php while ($year = $year_rs->fetch_assoc()) { ?>
                            <option value="<?php echo (int)$year['year']; ?>" <?php echo $yearFilter == $year['year'] ? 'selected' : ''; ?>><?php echo (int)$year['year']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </form>
        </div>

        <?php if (count($mediaList) == 0) {
            echo '<div class="card">' . emptyState('No photos yet', 'Photos and videos appear here after events take place.', 'Show all', "window.location='gallery.php'", 'image') . '</div>';
        } else { ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach ($mediaList as $index => $media) { ?>
                    <button type="button" class="group relative h-[220px] rounded-2xl overflow-hidden bg-primary-100 text-left cursor-pointer" onclick="openLightbox(<?php echo $index; ?>);">
                        <?php if ($media['type'] == 'video') { ?>
                            <video src="<?php echo e($media['src']); ?>" class="w-full h-full object-cover" muted preload="metadata"></video>
                        <?php } else { ?>
                            <img src="<?php echo e($media['src']); ?>" alt="<?php echo e($media['caption']); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <?php } ?>
                        <span class="absolute inset-x-0 bottom-0 flex items-center gap-1.5 p-3.5 bg-gradient-to-t from-neutral-900/80 to-transparent text-white text-xs font-semibold">
                            <?php echo icon($media['type'] == 'video' ? 'eye' : 'image', 'w-4 h-4 shrink-0'); ?>
                            <span class="truncate"><?php echo e($media['event']); ?></span>
                        </span>
                    </button>
                <?php } ?>
            </div>
        <?php } ?>
    </main>

    <!-- Lightbox: shows one photo or video at a time -->
    <div id="lightbox" data-modal class="hidden fixed inset-0 z-50 flex-col items-center justify-center gap-4 bg-neutral-900/90 p-4" onclick="if (event.target === this) closeModal('lightbox');">
        <div class="flex items-center justify-between w-full max-w-[1000px] text-white">
            <p id="lightboxTitle" class="text-sm font-semibold"></p>
            <div class="flex gap-2">
                <a id="lightboxDownload" href="#" download class="icon-btn bg-white text-neutral-700 hover:bg-neutral-100" aria-label="Download"><?php echo icon('download', 'w-[18px] h-[18px]'); ?></a>
                <button class="icon-btn bg-white text-neutral-700 hover:bg-neutral-100" onclick="closeModal('lightbox');" aria-label="Close"><?php echo icon('x', 'w-[18px] h-[18px]'); ?></button>
            </div>
        </div>
        <div class="relative flex items-center justify-center w-full max-w-[1000px] h-[70vh] rounded-2xl overflow-hidden bg-neutral-800">
            <img id="lightboxImage" src="" alt="" class="max-w-full max-h-full object-contain">
            <video id="lightboxVideo" src="" controls class="hidden max-w-full max-h-full"></video>
            <button class="icon-btn absolute left-4 bg-white text-neutral-700 hover:bg-neutral-100" onclick="moveLightbox(-1);" aria-label="Previous"><?php echo icon('chevron-left', 'w-[18px] h-[18px]'); ?></button>
            <button class="icon-btn absolute right-4 bg-white text-neutral-700 hover:bg-neutral-100" onclick="moveLightbox(1);" aria-label="Next"><?php echo icon('chevron-right', 'w-[18px] h-[18px]'); ?></button>
        </div>
        <p id="lightboxCaption" class="text-sm text-neutral-300"></p>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
    <script>
        // Every photo and video on this page (made by PHP above)
        const mediaList = <?php echo json_encode($mediaList); ?>;
        let currentMedia = 0;

        // Open the lightbox on one item
        function openLightbox(index) {
            currentMedia = index;
            showMedia();
            openModal("lightbox");
        }

        // Go to the previous (-1) or next (1) item, wrapping around at the ends
        function moveLightbox(step) {
            currentMedia = (currentMedia + step + mediaList.length) % mediaList.length;
            showMedia();
        }

        // Put the current item in the lightbox
        function showMedia() {
            const media = mediaList[currentMedia];
            const image = document.getElementById("lightboxImage");
            const video = document.getElementById("lightboxVideo");

            document.getElementById("lightboxTitle").textContent = media.event + " · " + (currentMedia + 1) + " of " + mediaList.length;
            document.getElementById("lightboxCaption").textContent = media.caption;
            document.getElementById("lightboxDownload").href = media.src;

            if (media.type == "video") {
                image.classList.add("hidden");
                video.classList.remove("hidden");
                video.src = media.src;
            } else {
                video.pause();
                video.classList.add("hidden");
                image.classList.remove("hidden");
                image.src = media.src;
            }
        }

        // Arrow keys move through the photos
        document.addEventListener("keydown", function (e) {
            if (document.getElementById("lightbox").classList.contains("hidden")) return;
            if (e.key === "ArrowLeft") moveLightbox(-1);
            if (e.key === "ArrowRight") moveLightbox(1);
        });
    </script>
</body>

</html>
