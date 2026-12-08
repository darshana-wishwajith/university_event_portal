<?php
    // Small helper functions used by many pages.
    // Included once by include/head.php, so every page can use them.

    // Start the session only if it was not started already
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Folder of the project on the server's disk, for example D:/xampp/htdocs/university_event_portal/
    if (!defined('ROOT_PATH')) {
        define('ROOT_PATH', dirname(__DIR__) . '/');
    }

    // Web path of the project, used for links.
    // On XAMPP it is /university_event_portal/ and on a host where the files sit in htdocs it is /
    // It is worked out from the folder, or you can set BASE_PATH in .env.
    function findBasePath() {
        if (!empty($_ENV['BASE_PATH'])) {
            return '/' . trim($_ENV['BASE_PATH'], '/') . '/';
        }
        $documentRoot = str_replace("\\", '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
        $projectFolder = str_replace("\\", '/', dirname(__DIR__));
        if ($documentRoot != '' && stripos($projectFolder, $documentRoot) === 0) {
            $base = trim(substr($projectFolder, strlen($documentRoot)), '/');
            return $base == '' ? '/' : '/' . $base . '/';
        }
        return '/';
    }
    if (!defined('BASE_URL')) {
        define('BASE_URL', findBasePath());
    }

    // Full address of the portal, used for links inside emails.
    // Set APP_URL in .env when the site runs somewhere else.
    function siteUrl() {
        if (!empty($_ENV['APP_URL'])) {
            return rtrim($_ENV['APP_URL'], '/') . '/';
        }
        // Otherwise use the address the visitor opened
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return ($https ? 'https://' : 'http://') . $host . BASE_URL;
    }

    // Link to a JS or CSS file with its last change time added (?v=...).
    // When the file changes the link changes too, so browsers don't keep using an old cached copy.
    function assetUrl($file) {
        $path = ROOT_PATH . $file;
        $version = file_exists($path) ? filemtime($path) : 1;
        return BASE_URL . $file . '?v=' . $version;
    }

    // Escape text before showing it in HTML, so user input can't run as code
    function e($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }

    // Get the signed in user, or null when nobody is signed in
    function currentUser() {
        return $_SESSION['logged_in_user'] ?? null;
    }

    // Stop the page when the signed in user does not have one of the allowed roles
    // Example: requireRole(['admin', 'super admin']);
    function requireRole($allowedRoles) {
        $user = currentUser();

        // Not signed in: go to the sign in page
        if ($user == null) {
            header('Location: ' . BASE_URL . 'signin.php');
            exit();
        }

        // Signed in with another role: show the "access denied" page
        if (!in_array($user['role_name'], $allowedRoles)) {
            header('Location: ' . BASE_URL . '403.php');
            exit();
        }

        return $user;
    }

    // The dashboard page that belongs to each role
    function dashboardFor($roleName) {
        $dashboards = [
            'super admin' => 'superAdminDashboard.php',
            'admin' => 'adminDashboard.php',
            'internal student' => 'studentDashboard.php',
            'external user' => 'studentDashboard.php',
            'sponsor' => 'sponsorDashboard.php',
            'staff member' => 'staffDashboard.php',
        ];
        return $dashboards[$roleName] ?? 'index.php';
    }

    // Show the portal logo: the calendar mark and the "University Event Portal" wordmark
    // $theme: 'light' (on white), 'dark' (on the dark footer) or 'brand' (on orange)
    // $size: 'S', 'M' or 'L'
    function logo($theme = 'light', $size = 'M', $showMark = true) {
        $colors = [
            'light' => ['#6E6E6E', '#F58220'],
            'dark' => ['#D9D6D0', '#F79A4A'],
            'brand' => ['#FFF1E6', '#FFFFFF'],
        ];
        $sizes = ['S' => [11, 15, 28], 'M' => [14, 20, 40], 'L' => [20, 28, 52]];

        $c = $colors[$theme];
        $s = $sizes[$size];
        $mark = $theme == 'brand' ? 'mark-white.svg' : 'mark.svg';

        $html = '<span class="inline-flex items-center gap-2.5">';
        if ($showMark) {
            $html .= '<img src="' . BASE_URL . 'assets/brand/' . $mark . '" alt="" style="width:' . $s[2] . 'px;height:' . $s[2] . 'px">';
        }
        $html .= '<span class="flex flex-col leading-none">';
        $html .= '<span style="color:' . $c[0] . ';font-size:' . $s[0] . 'px;font-weight:500">University</span>';
        $html .= '<span style="color:' . $c[1] . ';font-size:' . $s[1] . 'px;font-weight:700;margin-top:2px">Event Portal</span>';
        $html .= '</span></span>';
        return $html;
    }

    // Simple line icons (24 x 24) from the design system, drawn as inline SVG
    // Example: echo icon('calendar', 'w-4 h-4 text-neutral-500');
    function icon($name, $class = 'w-5 h-5') {
        $icons = [
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
            'eye-off' => '<path d="M3 3l18 18M10.6 5.1A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.2M6.6 6.6C3.8 8.4 2 12 2 12s3.5 7 10 7a9.8 9.8 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
            'check' => '<path d="M20 6 9 17l-5-5"/>',
            'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'calendar' => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'map-pin' => '<path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            'users' => '<circle cx="9" cy="8" r="4"/><path d="M1 21a8 8 0 0 1 16 0M17 4a4 4 0 0 1 0 8M23 21a7 7 0 0 0-4-6.3"/>',
            'bell' => '<path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.9 1.9 0 0 0 3.4 0"/>',
            'home' => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
            'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'ticket' => '<path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4z"/><path d="M13 5v2M13 11v2M13 17v2"/>',
            'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
            'message' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
            'sliders' => '<path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/>',
            'log-out' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
            'edit' => '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'trash' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/>',
            'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
            'upload' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
            'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
            'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
            'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
            'arrow-right' => '<path d="M5 12h14M13 5l7 7-7 7"/>',
            'arrow-left' => '<path d="M19 12H5M11 19l-7-7 7-7"/>',
            'filter' => '<path d="M22 3H2l8 9.5V19l4 2v-8.5z"/>',
            'heart' => '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z"/>',
            'thumbs-up' => '<path d="M7 10v11M15 5.9 14 10h5.8a2 2 0 0 1 2 2.3l-1.4 7a2 2 0 0 1-2 1.7H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h2.8a2 2 0 0 0 1.8-1.1L12 2a3.1 3.1 0 0 1 3 3.9z"/>',
            'star' => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
            'briefcase' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
            'megaphone' => '<path d="M3 11v3a1 1 0 0 0 1 1h3l6 4V6L7 10H4a1 1 0 0 0-1 1zM17 8a5 5 0 0 1 0 8"/>',
            'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
            'mail-open' => '<path d="M3 9 12 3l9 6v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="m3 9 9 6 9-6"/>',
            'lock' => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
            'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/>',
            'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
            'x-circle' => '<circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/>',
            'alert-triangle' => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/>',
            'more' => '<circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/>',
            'send' => '<path d="m22 2-7 20-4-9-9-4zM22 2 11 13"/>',
            'qr' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM18 18h3v3h-3zM14 20h2M20 14v2"/>',
            'menu' => '<path d="M3 6h18M3 12h18M3 18h18"/>',
            'paperclip' => '<path d="m21 11-8.5 8.5a5 5 0 0 1-7-7L14 4a3.5 3.5 0 0 1 5 5l-8.5 8.5a2 2 0 0 1-3-3L15 7"/>',
            'wallet' => '<path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3"/><path d="M21 11h-5a2 2 0 0 0 0 4h5z"/>',
            'trending-up' => '<path d="m22 7-8.5 8.5-5-5L2 17M16 7h6v6"/>',
        ];

        $paths = $icons[$name] ?? $icons['info'];
        return '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>';
    }

    // Coloured status pill. The word is always shown, so colour is never the only sign
    // Example: echo badge('Upcoming');
    function badge($status) {
        $styles = [
            'approved' => 'success', 'published' => 'success', 'checked in' => 'success', 'active' => 'success', 'free' => 'success', 'attending' => 'success', 'accepted' => 'success', 'paid' => 'brand', 'confirmed' => 'success',
            'pending' => 'warning', 'invited' => 'info', 'upcoming' => 'info', 'public' => 'info',
            'ongoing' => 'brand',
            'rejected' => 'danger', 'declined' => 'danger', 'cancelled' => 'danger', 'full' => 'danger', 'closed' => 'danger',
            'draft' => 'neutral', 'inactive' => 'neutral', 'deactive' => 'neutral', 'past' => 'neutral', 'completed' => 'neutral', 'withdrawn' => 'neutral',
        ];
        $style = $styles[strtolower($status)] ?? 'neutral';
        return '<span class="badge badge-' . $style . '"><span class="badge-dot"></span>' . e(ucfirst($status)) . '</span>';
    }

    // Format a date like "Sat, 12 Jul 2025"
    function niceDate($date) {
        return date('D, j M Y', strtotime($date));
    }

    // Format a time like "9:00 AM"
    function niceTime($time) {
        return date('g:i A', strtotime($time));
    }

    // Name to show for the signed in person (admins have one "name", users have first and last names)
    function displayName($user) {
        if (isset($user['name'])) {
            return $user['name'];
        }
        return $user['f_name'] . ' ' . $user['l_name'];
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

    // Format money like "LKR 1,500"
    function money($amount) {
        return 'LKR ' . number_format((float)$amount);
    }
?>
