<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php'; ?>

    <style>
        /* Sections slide up a little when they come into view (see the script at the bottom) */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.shown { opacity: 1; transform: none; }

        /* The small cards next to the hero event move up and down slowly */
        @keyframes floaty { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .floaty { animation: floaty 5s ease-in-out infinite; }
        .floaty-late { animation: floaty 6s ease-in-out 1.5s infinite; }

        /* Thin grid lines behind the hero */
        .hero-grid {
            background-image: linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 48px 48px;
        }
    </style>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'home';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';

    // The soonest event is shown in the hero
    $featured = Database::search(eventSelectQuery() . " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() ORDER BY `event`.`event_date` ASC LIMIT 1")->fetch_assoc();

    // The next 6 upcoming events, soonest first (skipping the one in the hero)
    $upcoming_rs = Database::search(eventSelectQuery() . " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() ORDER BY `event`.`event_date` ASC LIMIT 1, 6");

    // Categories with how many upcoming events each one has
    $category_rs = Database::search("SELECT `event_categories`.*,
            (SELECT COUNT(*) FROM `event` WHERE `event`.`category_id` = `event_categories`.`category_id` AND `is_published` = 1 AND `event_date` >= CURDATE()) AS `total`
        FROM `event_categories`");
    // An icon for each category name
    $categoryIcons = ['educational' => 'briefcase', 'entertainment' => 'star', 'sport' => 'trending-up', 'e-sport' => 'grid', 'aesthetic' => 'image'];

    // Numbers for the stats row
    $eventCount = Database::search("SELECT COUNT(*) AS `total` FROM `event` WHERE `is_published` = 1")->fetch_assoc()['total'];
    $userCount = Database::search("SELECT COUNT(*) AS `total` FROM `user` WHERE `status_id` = 1")->fetch_assoc()['total'];
    $ticketCount = Database::search("SELECT COUNT(*) AS `total` FROM `event_registration` WHERE `status` = 'registered'")->fetch_assoc()['total'];
    $sponsorCount = Database::search("SELECT COUNT(*) AS `total` FROM `user` INNER JOIN `user_role` ON `user`.`user_role_id` = `user_role`.`role_id` WHERE `role_name` = 'sponsor' AND `status_id` = 1")->fetch_assoc()['total'];

    // Latest 3 announcements
    $announcement_rs = Database::search("SELECT * FROM `announcement` WHERE `is_draft` = 0 AND `published_at` <= NOW() ORDER BY `published_at` DESC LIMIT 3");
    ?>

    <main class="flex-1">
        <!-- ============ Hero ============ -->
        <section class="relative overflow-hidden bg-neutral-900">
            <!-- Background: grid lines and two soft orange lights -->
            <div class="absolute inset-0 hero-grid"></div>
            <div class="absolute -top-40 -left-32 w-[520px] h-[520px] rounded-full bg-primary-500/30 blur-[120px]"></div>
            <div class="absolute -bottom-48 right-0 w-[560px] h-[560px] rounded-full bg-primary-600/25 blur-[140px]"></div>

            <div class="relative flex flex-col lg:flex-row items-center gap-14 px-5 md:px-10 xl:px-[120px] pt-16 pb-20 lg:pt-24 lg:pb-28 max-w-[1440px] mx-auto">
                <div class="flex flex-col gap-6 flex-1">
                    <span class="self-start inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-primary-200">
                        <span class="w-2 h-2 rounded-full bg-primary-400 animate-pulse"></span>
                        Rajarata University of Sri Lanka
                    </span>
                    <h1 class="text-[40px] md:text-6xl leading-[1.08] tracking-tight text-white max-w-[640px]">
                        Never miss what's happening
                        <span class="bg-gradient-to-r from-primary-300 via-primary-400 to-primary-500 bg-clip-text text-transparent">on campus</span>
                    </h1>
                    <p class="text-base md:text-lg leading-7 text-neutral-300 max-w-[540px]">Discover, register and get your QR ticket for every university event in one place, from tech expos and research weeks to film nights and sports meets.</p>

                    <!-- Search goes to the browse page -->
                    <form action="events.php" method="GET" class="flex items-center gap-2 max-w-[560px] p-1.5 pl-4 rounded-2xl bg-white shadow-2xl shadow-black/30">
                        <?php echo icon('search', 'w-5 h-5 text-neutral-400 shrink-0'); ?>
                        <input type="search" name="search" placeholder="Search events, clubs, venues..." class="flex-1 min-w-0 h-11 bg-transparent outline-none text-sm" aria-label="Search events">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="events.php" class="btn btn-primary">Browse events <?php echo icon('arrow-right', 'w-[18px] h-[18px]'); ?></a>
                        <a href="becomeSponsor.php" class="btn bg-white/10 border border-white/20 text-white hover:bg-white/20">Become a sponsor</a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 pt-6 mt-2 border-t border-white/10 max-w-[560px]">
                        <?php foreach ([[$eventCount, 'Events'], [$userCount, 'Members'], [$ticketCount, 'Tickets issued'], [$sponsorCount, 'Sponsors']] as $stat) { ?>
                            <div>
                                <p class="text-2xl font-bold text-white" data-count="<?php echo (int)$stat[0]; ?>"><?php echo (int)$stat[0]; ?></p>
                                <p class="text-xs text-neutral-400"><?php echo $stat[1]; ?></p>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Featured (soonest) event with two small floating cards -->
                <?php if ($featured) { ?>
                    <div class="relative w-full max-w-[360px] lg:mr-8">
                        <div class="absolute -inset-3 rounded-[28px] bg-gradient-to-br from-primary-400/40 to-transparent blur-xl"></div>
                        <div class="relative">
                            <p class="overline text-primary-200 mb-3">Coming up next</p>
                            <?php echo eventCard($featured); ?>
                        </div>

                        <div class="floaty hidden sm:flex absolute -left-16 top-24 items-center gap-3 p-3 pr-4 rounded-2xl bg-white shadow-xl">
                            <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-success-50 text-success-600"><?php echo icon('check-circle', 'w-5 h-5'); ?></span>
                            <span>
                                <span class="block text-xs font-semibold text-neutral-900">Ticket confirmed</span>
                                <span class="block text-[11px] text-neutral-500">QR code sent to your email</span>
                            </span>
                        </div>
                        <div class="floaty-late hidden sm:flex absolute -right-10 bottom-28 items-center gap-3 p-3 pr-4 rounded-2xl bg-white shadow-xl">
                            <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary-50 text-primary-600"><?php echo icon('users', 'w-5 h-5'); ?></span>
                            <span>
                                <span class="block text-xs font-semibold text-neutral-900"><?php echo (int)$featured['registered_count']; ?> registered</span>
                                <span class="block text-[11px] text-neutral-500">Join them today</span>
                            </span>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>

        <!-- ============ Categories ============ -->
        <section class="relative -mt-10 px-5 md:px-10 xl:px-[120px] max-w-[1440px] mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <?php while ($category = $category_rs->fetch_assoc()) {
                    $iconName = $categoryIcons[strtolower($category['category_name'])] ?? 'calendar'; ?>
                    <a href="events.php?category=<?php echo (int)$category['category_id']; ?>" class="group flex items-center gap-3 p-4 rounded-2xl bg-white border border-neutral-100 shadow-lg shadow-neutral-900/5 hover:-translate-y-1 hover:border-primary-200 transition">
                        <span class="flex items-center justify-center w-11 h-11 shrink-0 rounded-xl bg-primary-50 text-primary-600 group-hover:bg-primary-500 group-hover:text-white transition-colors"><?php echo icon($iconName, 'w-5 h-5'); ?></span>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-neutral-900 truncate"><?php echo e($category['category_name']); ?></span>
                            <span class="block text-xs text-neutral-500"><?php echo $category['total']; ?> upcoming</span>
                        </span>
                    </a>
                <?php } ?>
            </div>
        </section>

        <div class="flex flex-col gap-24 px-5 md:px-10 xl:px-[120px] py-20 max-w-[1440px] mx-auto">
            <!-- ============ Upcoming events ============ -->
            <section class="reveal flex flex-col gap-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <p class="overline text-primary-600">What's on</p>
                        <h2 class="mt-2 text-3xl md:text-4xl text-neutral-900">Upcoming events</h2>
                        <p class="mt-2 text-neutral-600">Handpicked events from every faculty, society and club.</p>
                    </div>
                    <a href="events.php" class="btn btn-outline self-start sm:self-auto">View all events <?php echo icon('arrow-right', 'w-4 h-4'); ?></a>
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

            <!-- ============ How it works ============ -->
            <section class="reveal flex flex-col gap-10">
                <div class="text-center max-w-[600px] mx-auto">
                    <p class="overline text-primary-600">How it works</p>
                    <h2 class="mt-2 text-3xl md:text-4xl text-neutral-900">From notice board to dashboard</h2>
                    <p class="mt-3 text-neutral-600">No more missed posters or paper forms. Three steps and you're in.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php
                    $steps = [
                        ['search', 'Discover', 'Search and filter events by category, faculty or date, and read the full details before you decide.'],
                        ['ticket', 'Register', 'Sign up in a few clicks. Paid events have a quick checkout and free events need just one click.'],
                        ['qr', 'Show your ticket', 'Your QR ticket arrives by email and stays in your dashboard. Show it at the entrance and you\'re in.'],
                    ];
                    foreach ($steps as $number => $step) { ?>
                        <div class="relative flex flex-col gap-4 p-7 rounded-3xl bg-white border border-neutral-100 hover:shadow-xl hover:shadow-neutral-900/5 transition-shadow">
                            <span class="absolute top-6 right-7 text-5xl font-bold text-neutral-100">0<?php echo $number + 1; ?></span>
                            <span class="flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-400 to-primary-600 text-white shadow-lg shadow-primary-500/30"><?php echo icon($step[0], 'w-6 h-6'); ?></span>
                            <h4 class="text-neutral-900"><?php echo $step[1]; ?></h4>
                            <p class="text-sm leading-6 text-neutral-600"><?php echo $step[2]; ?></p>
                        </div>
                    <?php } ?>
                </div>
            </section>

            <!-- ============ For every role ============ -->
            <section class="reveal grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="flex flex-col gap-4">
                    <p class="overline text-primary-600">Built for everyone</p>
                    <h2 class="text-3xl md:text-4xl text-neutral-900">One portal for the whole university</h2>
                    <p class="text-neutral-600 leading-7">Students, staff, organisers and sponsors each get their own dashboard with exactly the tools they need.</p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="register.php" class="btn btn-primary">Create a free account</a>
                        <a href="signin.php" class="btn btn-outline">Sign in</a>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    $roles = [
                        ['user', 'Students', 'Register for events, keep your tickets and share feedback.', 'bg-primary-50 text-primary-600'],
                        ['briefcase', 'Academic staff', 'Accept invitations to judge, speak or help at events.', 'bg-info-50 text-info-700'],
                        ['calendar', 'Organisers', 'Create events, check in guests and post announcements.', 'bg-success-50 text-success-700'],
                        ['wallet', 'Sponsors', 'Find events to support and send proposals online.', 'bg-warning-50 text-warning-700'],
                    ];
                    foreach ($roles as $role) { ?>
                        <div class="flex flex-col gap-3 p-6 rounded-3xl bg-white border border-neutral-100">
                            <span class="flex items-center justify-center w-11 h-11 rounded-xl <?php echo $role[3]; ?>"><?php echo icon($role[0], 'w-5 h-5'); ?></span>
                            <h4 class="text-neutral-900"><?php echo $role[1]; ?></h4>
                            <p class="text-sm leading-6 text-neutral-600"><?php echo $role[2]; ?></p>
                        </div>
                    <?php } ?>
                </div>
            </section>

            <!-- ============ Announcements ============ -->
            <section class="reveal flex flex-col gap-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <p class="overline text-primary-600">Notice board</p>
                        <h2 class="mt-2 text-3xl md:text-4xl text-neutral-900">Latest announcements</h2>
                        <p class="mt-2 text-neutral-600">Campus notices that don't need registration.</p>
                    </div>
                    <a href="announcements.php" class="btn btn-outline self-start sm:self-auto">All announcements <?php echo icon('arrow-right', 'w-4 h-4'); ?></a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php while ($announcement = $announcement_rs->fetch_assoc()) {
                        echo announcementCard($announcement);
                    } ?>
                </div>
            </section>

            <!-- ============ Sponsor banner ============ -->
            <section class="reveal relative overflow-hidden rounded-[32px] bg-gradient-to-br from-primary-500 to-primary-700 px-8 py-12 md:px-14 md:py-16">
                <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-white/10"></div>
                <div class="absolute right-24 -bottom-24 w-56 h-56 rounded-full bg-white/10"></div>
                <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                    <div class="max-w-[560px]">
                        <h2 class="text-3xl md:text-4xl text-white">Put your brand in front of thousands of students</h2>
                        <p class="mt-3 text-primary-50 leading-7">Sponsor a university event, send your proposal online and talk directly with the organisers.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="becomeSponsor.php" class="btn bg-white text-primary-700 hover:bg-primary-50">See sponsorship options</a>
                        <a href="register.php?type=sponsor" class="btn border border-white/40 text-white hover:bg-white/10">Register as a sponsor</a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <?php echo announcementModal(); ?>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
    <script>
        // Show each .reveal section when it scrolls into view
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("shown");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll(".reveal").forEach(function (section) {
            observer.observe(section);
        });

        // Count the stats up from 0 when the page opens
        document.querySelectorAll("[data-count]").forEach(function (number) {
            const target = parseInt(number.dataset.count);
            let current = 0;
            const step = Math.max(1, Math.ceil(target / 40));
            const timer = setInterval(function () {
                current = Math.min(target, current + step);
                number.textContent = current;
                if (current == target) {
                    clearInterval(timer);
                }
            }, 25);
        });
    </script>
</body>

</html>
