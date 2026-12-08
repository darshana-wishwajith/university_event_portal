<?php
    // Shared layout for every dashboard: sidebar on the left, top bar and content on the right.
    //
    // How to use it in a dashboard page:
    //   dashboardStart('student', 'overview', 'Good morning, Kavindu', 'You have 2 events this week');
    //   ... the page content ...
    //   dashboardEnd();

    include_once $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/components.php';

    // The menu of each dashboard. Each item: [page name in the url, icon, label]
    $dashboardMenus = [
        'student' => [
            'file' => 'studentDashboard.php',
            'portal' => 'Student portal',
            'items' => [
                ['overview', 'grid', 'Overview'],
                ['events', 'calendar', 'My events'],
                ['tickets', 'ticket', 'My tickets'],
                ['feedback', 'message', 'My feedback'],
                ['notifications', 'bell', 'Notifications'],
                ['profile', 'user', 'Profile'],
            ],
        ],
        'staff' => [
            'file' => 'staffDashboard.php',
            'portal' => 'Staff portal',
            'items' => [
                ['overview', 'grid', 'Overview'],
                ['invitations', 'mail-open', 'Invitations'],
                ['schedule', 'calendar', 'My schedule'],
                ['notifications', 'bell', 'Notifications'],
                ['profile', 'user', 'Profile'],
            ],
        ],
        'sponsor' => [
            'file' => 'sponsorDashboard.php',
            'portal' => 'Sponsor portal',
            'items' => [
                ['overview', 'grid', 'Overview'],
                ['opportunities', 'search', 'Opportunities'],
                ['proposals', 'briefcase', 'My proposals'],
                ['messages', 'message', 'Messages'],
                ['profile', 'user', 'Profile'],
            ],
        ],
        'admin' => [
            'file' => 'adminDashboard.php',
            'portal' => 'Admin portal',
            'items' => [
                ['overview', 'grid', 'Overview'],
                ['events', 'calendar', 'Events'],
                ['participants', 'users', 'Participants'],
                ['feedback', 'message', 'Feedback'],
                ['sponsorships', 'briefcase', 'Sponsorships'],
                ['messages', 'send', 'Messages'],
                ['gallery', 'image', 'Gallery'],
                ['announcements', 'megaphone', 'Announcements'],
            ],
        ],
        'superadmin' => [
            'file' => 'superAdminDashboard.php',
            'portal' => 'Super admin portal',
            'items' => [
                ['overview', 'grid', 'Overview'],
                ['users', 'users', 'Users'],
                ['admins', 'lock', 'Admins'],
                ['activity', 'sliders', 'Activity log'],
                ['events', 'calendar', 'Events'],
                ['feedback', 'message', 'Feedback'],
                ['sponsorships', 'briefcase', 'Sponsorships'],
                ['gallery', 'image', 'Gallery'],
            ],
        ],
    ];

    // Name to show for the signed in person (admins have one "name", users have first and last names)
    function displayName($user) {
        if (isset($user['name'])) {
            return $user['name'];
        }
        return $user['f_name'] . ' ' . $user['l_name'];
    }

    // Two letters for the round avatar, for example "KP"
    function initials($name) {
        $parts = explode(' ', trim($name));
        $letters = substr($parts[0], 0, 1);
        if (count($parts) > 1) {
            $letters .= substr(end($parts), 0, 1);
        }
        return strtoupper($letters);
    }

    // Short role name under the person's name in the top bar
    function roleLabel($roleName) {
        $labels = [
            'internal student' => 'Student',
            'external user' => 'External user',
            'staff member' => 'Academic staff',
            'sponsor' => 'Sponsor',
            'admin' => 'Admin',
            'super admin' => 'Super Admin',
        ];
        return $labels[$roleName] ?? ucwords($roleName);
    }

    // "Good morning", "Good afternoon" or "Good evening" depending on the time
    function greeting() {
        $hour = (int)date('G');
        if ($hour < 12) {
            return 'Good morning';
        }
        if ($hour < 17) {
            return 'Good afternoon';
        }
        return 'Good evening';
    }

    // Link to a page of the current dashboard, for example dashboardLink('events', 'tab=past')
    function dashboardLink($page, $extra = '') {
        global $dashboardFile;
        return $dashboardFile . '?page=' . $page . ($extra != '' ? '&' . $extra : '');
    }

    // Open the dashboard layout
    function dashboardStart($menuKey, $activePage, $title, $subtitle = '') {
        global $dashboardMenus, $dashboardFile;
        $menu = $dashboardMenus[$menuKey];
        $dashboardFile = $menu['file'];
        $user = currentUser();
        $name = displayName($user);

        // Unread notifications make the red dot on the bell
        $unread = Database::prepared("SELECT COUNT(*) AS `total` FROM `notification` WHERE `user_email` = ? AND `is_read` = 0", "s", [$user['email']])->fetch_assoc()['total'];

        // The bell opens the Notifications page when the dashboard has one
        $hasNotificationsPage = false;
        foreach ($menu['items'] as $item) {
            if ($item[0] == 'notifications') {
                $hasNotificationsPage = true;
            }
        }
        ?>
        <div class="flex min-h-screen bg-neutral-50">
            <!-- Dark background behind the sidebar on small screens -->
            <div id="sidebarScrim" class="hidden fixed inset-0 z-30 bg-neutral-900/50 lg:hidden" onclick="toggleSidebar();"></div>

            <!-- Sidebar -->
            <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[248px] shrink-0 -translate-x-full lg:translate-x-0 transition-transform flex flex-col gap-1 px-4 py-6 bg-white border-r border-neutral-100 overflow-y-auto">
                <a href="index.php" class="flex flex-col gap-2 px-2 pb-5">
                    <?php echo logo('light', 'M'); ?>
                    <span class="text-xs text-neutral-500"><?php echo $menu['portal']; ?></span>
                </a>

                <?php foreach ($menu['items'] as $item) {
                    echo sidebarItem($dashboardFile . '?page=' . $item[0], $item[1], $item[2], $item[0] == $activePage);
                } ?>

                <div class="flex-1"></div>
                <?php echo sidebarItem($dashboardFile . '?page=settings', 'sliders', 'Settings', $activePage == 'settings'); ?>
                <button class="flex items-center gap-3 h-11 px-3 rounded-[10px] text-sm font-medium text-neutral-600 hover:bg-neutral-50 cursor-pointer" onclick="openModal('logoutModal');">
                    <?php echo icon('log-out', 'w-5 h-5 text-neutral-500'); ?> Log out
                </button>
            </aside>

            <div class="flex-1 min-w-0 flex flex-col">
                <!-- Top bar -->
                <header class="sticky top-0 z-20 flex items-center gap-4 h-[76px] px-5 md:px-7 bg-white border-b border-neutral-100">
                    <button class="icon-btn lg:hidden" onclick="toggleSidebar();" aria-label="Open menu"><?php echo icon('menu', 'w-5 h-5'); ?></button>

                    <div class="flex-1 min-w-0">
                        <h3 class="text-neutral-900 truncate"><?php echo $title; ?></h3>
                        <?php if ($subtitle != '') { ?>
                            <p class="text-xs text-neutral-500 truncate"><?php echo $subtitle; ?></p>
                        <?php } ?>
                    </div>

                    <form action="events.php" method="GET" class="hidden md:flex items-center gap-2.5 w-[260px] h-10 px-3.5 rounded-[10px] bg-neutral-50 text-neutral-400">
                        <?php echo icon('search', 'w-[18px] h-[18px] shrink-0'); ?>
                        <input type="text" name="search" placeholder="Search events" class="w-full bg-transparent text-sm text-neutral-900 placeholder-neutral-400 outline-none">
                    </form>

                    <?php if ($hasNotificationsPage) { ?>
                        <a href="<?php echo $dashboardFile; ?>?page=notifications" class="relative flex items-center justify-center w-10 h-10 rounded-[10px] bg-neutral-50 text-neutral-700 hover:bg-neutral-100" aria-label="Notifications">
                            <?php echo icon('bell', 'w-5 h-5'); ?>
                            <?php if ($unread > 0) { ?>
                                <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-danger-500"></span>
                            <?php } ?>
                        </a>
                    <?php } ?>

                    <a href="<?php echo $dashboardFile; ?>?page=<?php echo $menuKey == 'admin' || $menuKey == 'superadmin' ? 'settings' : 'profile'; ?>" class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-9 h-9 rounded-full bg-primary-100 text-primary-700 text-xs font-semibold"><?php echo e(initials($name)); ?></span>
                        <span class="hidden sm:block">
                            <span class="block text-sm font-semibold text-neutral-900"><?php echo e($name); ?></span>
                            <span class="block text-xs text-neutral-500"><?php echo roleLabel($user['role_name']); ?></span>
                        </span>
                    </a>
                </header>

                <main class="flex-1 flex flex-col gap-6 p-5 md:p-7">
        <?php
    }

    // Close the dashboard layout (also adds the "Log out?" popup)
    function dashboardEnd() {
        ?>
                </main>
            </div>
        </div>

        <!-- Log out popup -->
        <div id="logoutModal" data-modal class="hidden fixed inset-0 z-50 items-center justify-center bg-neutral-900/50 p-4" onclick="if (event.target === this) closeModal('logoutModal');">
            <div class="flex flex-col items-center gap-5 w-full max-w-[440px] p-7 rounded-[20px] bg-white shadow-xl text-center">
                <span class="flex items-center justify-center w-14 h-14 rounded-full bg-primary-50 text-primary-600"><?php echo icon('log-out', 'w-[26px] h-[26px]'); ?></span>
                <h3 class="text-neutral-900">Log out of UEP?</h3>
                <p class="text-sm text-neutral-600">You'll need to sign in again to see your dashboard.</p>
                <div class="grid grid-cols-2 gap-3 w-full">
                    <button class="btn btn-outline" onclick="closeModal('logoutModal');">Stay signed in</button>
                    <a href="logout.php?logout=true&redirect=home" class="btn btn-primary">Log out</a>
                </div>
            </div>
        </div>
        <?php
    }

    // One link in the sidebar
    function sidebarItem($link, $iconName, $label, $isActive) {
        if ($isActive) {
            return '<a href="' . $link . '" class="flex items-center gap-3 h-11 px-3 rounded-[10px] bg-primary-50 text-sm font-semibold text-primary-700">'
                . icon($iconName, 'w-5 h-5 text-primary-600') . '<span class="flex-1">' . $label . '</span><span class="w-1 h-5 rounded-full bg-primary-500"></span></a>';
        }
        return '<a href="' . $link . '" class="flex items-center gap-3 h-11 px-3 rounded-[10px] text-sm font-medium text-neutral-600 hover:bg-neutral-50">'
            . icon($iconName, 'w-5 h-5 text-neutral-500') . '<span class="flex-1">' . $label . '</span></a>';
    }

    // Small box with a number (the KPI tiles at the top of dashboards)
    function statCard($iconName, $label, $value, $trend = '') {
        $trendHtml = '';
        if ($trend != '') {
            $trendHtml = '<span class="flex items-center gap-1 py-0.5 pl-1.5 pr-2 rounded-full bg-success-50 text-xs text-success-700">' . icon('trending-up', 'w-3.5 h-3.5') . $trend . '</span>';
        }
        return '<div class="card flex flex-col gap-4 p-5">
            <div class="flex items-center gap-3">
                <span class="flex items-center justify-center w-10 h-10 rounded-[10px] bg-primary-50 text-primary-600">' . icon($iconName, 'w-5 h-5') . '</span>
                <span class="flex-1 text-sm font-medium text-neutral-600">' . $label . '</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="text-[28px] leading-9 font-bold text-neutral-900">' . $value . '</span>' . $trendHtml . '
            </div>
        </div>';
    }

    // Underlined tabs. Each tab: [value in the url, label, count or null]
    function tabsBar($tabs, $activeTab, $baseLink) {
        $html = '<div class="flex gap-6 border-b border-neutral-200 overflow-x-auto overflow-y-hidden">';
        foreach ($tabs as $tab) {
            $isActive = $tab[0] == $activeTab;
            $count = '';
            if ($tab[2] !== null) {
                $count = '<span class="px-2 py-px rounded-full text-xs ' . ($isActive ? 'bg-primary-50 text-primary-700' : 'bg-neutral-100 text-neutral-500') . '">' . $tab[2] . '</span>';
            }
            $html .= '<a href="' . $baseLink . '&tab=' . $tab[0] . '" class="flex items-center gap-2 pt-2.5 pb-2.5 px-1 -mb-px border-b-2 whitespace-nowrap text-sm '
                . ($isActive ? 'border-primary-500 font-semibold text-primary-700' : 'border-transparent font-medium text-neutral-500 hover:text-neutral-800') . '">'
                . $tab[1] . $count . '</a>';
        }
        return $html . '</div>';
    }

    // One notification row (bell list, overview reminders)
    function notificationItem($notification) {
        $unread = $notification['is_read'] == 0;
        $link = $notification['link'] != '' ? $notification['link'] : '#';
        return '<a href="' . e($link) . '" class="flex items-start gap-3 p-3 rounded-xl ' . ($unread ? 'bg-primary-50/60' : '') . ' hover:bg-neutral-50">
            <span class="flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-primary-50 text-primary-600">' . icon($notification['icon'], 'w-[18px] h-[18px]') . '</span>
            <span class="flex-1 min-w-0">
                <span class="block text-sm font-semibold text-neutral-900">' . e($notification['title']) . '</span>
                <span class="block text-sm text-neutral-600">' . e($notification['body']) . '</span>
                <span class="block text-xs text-neutral-400 mt-0.5">' . timeAgo($notification['created_at']) . '</span>
            </span>
            ' . ($unread ? '<span class="w-2 h-2 mt-2 shrink-0 rounded-full bg-primary-500"></span>' : '') . '
        </a>';
    }

?>
