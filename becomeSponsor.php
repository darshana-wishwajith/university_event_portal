<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Become a sponsor - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'sponsor';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';

    // Upcoming events that still need sponsorship money
    $event_rs = Database::search(eventSelectQuery() . " WHERE `event`.`is_published` = 1 AND `event`.`event_date` >= CURDATE() AND `event`.`budget_goal` IS NOT NULL ORDER BY `event`.`event_date` ASC LIMIT 3");

    // Where the "Start sponsoring" button goes depends on who is signed in
    $user = currentUser();
    if ($user != null && $user['role_name'] == 'sponsor') {
        $startLink = 'sponsorDashboard.php?page=opportunities';
    } else {
        $startLink = 'register.php?type=sponsor';
    }

    // The 4 steps of sponsoring
    $steps = [
        ['briefcase', 'Create an account', 'Register as a sponsor with your organisation details.'],
        ['search', 'Pick an event', 'Browse events that are looking for sponsors and see their budgets.'],
        ['send', 'Send a proposal', 'Offer an amount and benefits. Admins review it within 5 days.'],
        ['trending-up', 'Track and talk', 'Follow the status of each proposal and message the organisers.'],
    ];
    ?>

    <main class="flex-1 w-full px-5 md:px-10 xl:px-[120px] pt-12 pb-16 max-w-[1440px] mx-auto flex flex-col gap-10">
        <!-- Dark hero -->
        <section class="flex flex-col gap-5 p-8 md:p-14 rounded-3xl bg-neutral-900">
            <p class="overline text-primary-300">For organisations</p>
            <h1 class="text-3xl md:text-4xl text-white max-w-[760px]">Reach thousands of students at Rajarata University</h1>
            <p class="text-base leading-6 text-neutral-300 max-w-[640px]">Sponsor events that match your brand, track your proposals and talk to organisers in one dashboard.</p>
            <div class="flex flex-wrap gap-3">
                <a href="<?php echo $startLink; ?>" class="btn btn-primary">Start sponsoring <?php echo icon('arrow-right', 'w-[18px] h-[18px]'); ?></a>
                <?php if ($user == null) { ?>
                    <a href="signin.php" class="btn bg-white/10 text-white hover:bg-white/20">I already have an account</a>
                <?php } ?>
            </div>
        </section>

        <!-- How it works -->
        <section class="flex flex-col gap-5">
            <h2 class="text-neutral-900">How sponsorship works</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <?php foreach ($steps as $number => $step) { ?>
                    <div class="card flex flex-col gap-3 p-6">
                        <span class="flex items-center justify-center w-11 h-11 rounded-xl bg-primary-50 text-primary-600"><?php echo icon($step[0], 'w-[22px] h-[22px]'); ?></span>
                        <h4 class="text-neutral-900"><?php echo ($number + 1) . '. ' . $step[1]; ?></h4>
                        <p class="text-sm text-neutral-600"><?php echo $step[2]; ?></p>
                    </div>
                <?php } ?>
            </div>
        </section>

        <!-- Events looking for sponsors -->
        <section class="flex flex-col gap-5">
            <div class="flex items-end justify-between">
                <h2 class="text-neutral-900">Events looking for sponsors</h2>
            </div>
            <?php if ($event_rs->num_rows == 0) {
                echo '<div class="card">' . emptyState('No events need sponsors right now', 'Check back soon. New events are added every week.', null, null, 'briefcase') . '</div>';
            } else { ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php while ($event = $event_rs->fetch_assoc()) { ?>
                        <div class="flex flex-col gap-3">
                            <?php echo eventCard($event, 'Sponsor'); ?>
                            <?php echo budgetProgress($event['sponsored_amount'], $event['budget_goal'], $event['sponsor_count']); ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
</body>

</html>
