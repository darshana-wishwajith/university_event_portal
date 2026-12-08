<?php
    // Public navigation bar (landing, events, announcements, gallery pages)
    // Set $activePage before including this file to highlight the current link
    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/helpers.php';

    $activePage = $activePage ?? '';
    $navUser = currentUser();

    $navLinks = [
        'events' => ['Events', 'events.php'],
        'announcements' => ['Announcements', 'announcements.php'],
        'gallery' => ['Gallery', 'gallery.php'],
        'sponsor' => ['Become a sponsor', 'becomeSponsor.php'],
    ];
?>
<header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-neutral-100">
    <div class="flex items-center gap-8 h-20 px-5 md:px-10 xl:px-[120px] max-w-[1440px] mx-auto">
        <!-- Logo -->
        <a href="<?php echo BASE_URL; ?>index.php" aria-label="University Event Portal home"><?php echo logo('light', 'M'); ?></a>

        <!-- Links (PC) -->
        <nav class="hidden lg:flex flex-1 justify-center gap-8">
            <?php foreach ($navLinks as $key => $link) { ?>
                <a href="<?php echo BASE_URL . $link[1]; ?>" class="text-sm <?php echo $activePage == $key ? 'font-semibold text-primary-700' : 'font-medium text-neutral-600 hover:text-neutral-900'; ?>"><?php echo $link[0]; ?></a>
            <?php } ?>
        </nav>

        <!-- Account buttons (PC) -->
        <div class="hidden lg:flex items-center gap-2 ml-auto lg:ml-0">
            <?php if ($navUser) { ?>
                <a href="<?php echo BASE_URL . dashboardFor($navUser['role_name']); ?>" class="btn btn-primary"><?php echo icon('grid', 'w-[18px] h-[18px]'); ?> Dashboard</a>
            <?php } else { ?>
                <a href="<?php echo BASE_URL; ?>signin.php" class="btn btn-ghost">Sign in</a>
                <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-primary">Create account</a>
            <?php } ?>
        </div>

        <!-- Menu button (mobile) -->
        <button class="icon-btn ml-auto lg:hidden" onclick="toggleMobileMenu();" aria-label="Open menu">
            <span id="burgerMenuIcon"><?php echo icon('menu'); ?></span>
            <span id="closeIcon" class="hidden"><?php echo icon('x'); ?></span>
        </button>
    </div>

    <!-- Menu (mobile) -->
    <div id="offCanvasMobile" class="hidden lg:hidden border-t border-neutral-100 bg-white px-5 py-4">
        <nav class="flex flex-col gap-1">
            <?php foreach ($navLinks as $key => $link) { ?>
                <a href="<?php echo BASE_URL . $link[1]; ?>" class="px-3 py-2.5 rounded-[10px] text-sm <?php echo $activePage == $key ? 'bg-primary-50 font-semibold text-primary-700' : 'font-medium text-neutral-700'; ?>"><?php echo $link[0]; ?></a>
            <?php } ?>
        </nav>
        <div class="flex gap-2 mt-4">
            <?php if ($navUser) { ?>
                <a href="<?php echo BASE_URL . dashboardFor($navUser['role_name']); ?>" class="btn btn-primary flex-1">Dashboard</a>
            <?php } else { ?>
                <a href="<?php echo BASE_URL; ?>signin.php" class="btn btn-outline flex-1">Sign in</a>
                <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-primary flex-1">Create account</a>
            <?php } ?>
        </div>
    </div>
</header>
