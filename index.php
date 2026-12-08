<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'home';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';

    // The next 6 upcoming events, soonest first (skipping the first one, which is shown in the hero)
    $upcoming_rs = Database::search(eventSelectQuery() . " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() ORDER BY `event`.`event_date` ASC LIMIT 1, 6");

    // The soonest event is shown in the hero
    $featured = Database::search(eventSelectQuery() . " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() ORDER BY `event`.`event_date` ASC LIMIT 1")->fetch_assoc();

    // Categories for the filter chips
    $category_rs = Database::search("SELECT * FROM `event_categories`");

    // Latest 3 announcements
    $announcement_rs = Database::search("SELECT * FROM `announcement` WHERE `is_draft` = 0 AND `published_at` <= NOW() ORDER BY `published_at` DESC LIMIT 3");
    ?>

    <main class="flex-1">
        <!-- Hero -->
        <section class="bg-primary-50">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16 px-5 md:px-10 xl:px-[120px] py-14 lg:py-[72px] max-w-[1440px] mx-auto">
                <div class="flex flex-col gap-5 flex-1">
                    <span class="self-start"><?php echo badge('Upcoming'); ?></span>
                    <h1 class="text-4xl md:text-5xl leading-tight md:leading-[56px] tracking-tight text-neutral-900 max-w-[620px]">Never miss what's happening on campus</h1>
                    <p class="text-base leading-6 text-neutral-600 max-w-[560px]">Discover, register and get tickets for every university event in one place, from tech expos to film nights.</p>

                    <!-- Search goes to the browse page -->
                    <form action="events.php" method="GET" class="flex items-center gap-2.5 max-w-[560px] h-12 px-4 rounded-[10px] bg-white border border-neutral-200 focus-within:border-primary-500 focus-within:ring-4 focus-within:ring-primary-500/20">
                        <?php echo icon('search', 'w-5 h-5 text-neutral-400'); ?>
                        <input type="search" name="search" placeholder="Search events, clubs, venues..." class="flex-1 h-full bg-transparent outline-none text-sm" aria-label="Search events">
                    </form>

                    <div class="flex flex-wrap gap-3">
                        <a href="events.php" class="btn btn-primary"><?php echo icon('search', 'w-[18px] h-[18px]'); ?> Browse events</a>
                        <a href="becomeSponsor.php" class="btn btn-outline">Become a sponsor</a>
                    </div>
                </div>

                <!-- Featured (soonest) event -->
                <?php if ($featured) { ?>
                    <div class="w-full max-w-[340px]">
                        <p class="overline text-neutral-500 mb-3">Coming up next</p>
                        <?php echo eventCard($featured); ?>
                    </div>
                <?php } ?>
            </div>
        </section>

        <div class="flex flex-col gap-14 px-5 md:px-10 xl:px-[120px] py-14 max-w-[1440px] mx-auto">
            <!-- Upcoming events -->
            <section class="flex flex-col gap-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-neutral-900">Upcoming events</h2>
                        <p class="mt-1 text-sm text-neutral-600">Handpicked events from every faculty</p>
                    </div>
                    <a href="events.php" class="btn btn-ghost">View all <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
                </div>

                <!-- Category chips open the browse page with that category -->
                <div class="flex flex-wrap gap-2.5">
                    <a href="events.php" class="px-4 py-2 rounded-full bg-neutral-900 text-white text-xs font-semibold">All events</a>
                    <?php while ($category = $category_rs->fetch_assoc()) { ?>
                        <a href="events.php?category=<?php echo (int)$category['category_id']; ?>" class="px-4 py-2 rounded-full bg-white border border-neutral-200 text-neutral-700 text-xs font-semibold hover:border-neutral-400"><?php echo e($category['category_name']); ?></a>
                    <?php } ?>
                </div>

                <?php if ($upcoming_rs->num_rows > 0) { ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php while ($event = $upcoming_rs->fetch_assoc()) {
                            echo eventCard($event);
                        } ?>
                    </div>
                <?php } else {
                    echo '<div class="card">' . emptyState('No upcoming events yet', 'New events will show up here as soon as they are published.', null, null, 'calendar') . '</div>';
                } ?>
            </section>

            <!-- Announcements -->
            <section class="flex flex-col gap-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-neutral-900">Announcements</h2>
                        <p class="mt-1 text-sm text-neutral-600">Campus notices that don't need registration</p>
                    </div>
                    <a href="announcements.php" class="btn btn-ghost">All announcements <?php echo icon('chevron-right', 'w-4 h-4'); ?></a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php while ($announcement = $announcement_rs->fetch_assoc()) {
                        echo announcementCard($announcement);
                    } ?>
                </div>
            </section>
        </div>
    </main>

    <?php echo announcementModal(); ?>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
</body>

</html>
