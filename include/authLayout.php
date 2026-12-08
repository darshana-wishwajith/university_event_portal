<?php
    // Shared layout for the sign in, register and password pages.
    // Left side: orange brand panel with an illustration. Right side: the form.
    //
    // How to use it on a page:
    //   authLayoutStart('signin', 'signin');
    //   ... the form HTML ...
    //   authLayoutEnd();

    // Big title and short text on the brand panel, for each kind of page
    $authCopy = [
        'signin' => ['All campus events, one portal', 'Register for events, keep your tickets and share feedback in one place.'],
        'register' => ['Join the campus community', 'Students, external guests and sponsors can create an account in under a minute.'],
        'recover' => ['Get back into your account', "We'll email you a one-time code so you can set a new password safely."],
    ];

    // Open the page layout. $illustration is the svg name in assets/Illustrations
    function authLayoutStart($illustration, $copyKey) {
        global $authCopy;
        $copy = $authCopy[$copyKey];
        $perks = ['Find events from every faculty', 'QR tickets and 24-hour reminders', 'Share feedback and photos'];
        ?>
        <div class="flex min-h-screen">
            <!-- Brand panel (hidden on small screens) -->
            <aside class="hidden lg:flex flex-col justify-between gap-8 w-[620px] shrink-0 px-16 py-12 bg-primary-50">
                <a href="<?php echo BASE_URL; ?>index.php"><?php echo logo('light', 'L'); ?></a>

                <div class="flex flex-col gap-7">
                    <div class="flex items-center justify-center h-[320px]">
                        <img src="<?php echo BASE_URL; ?>assets/Illustrations/<?php echo $illustration; ?>.svg" alt="" class="max-h-[300px]">
                    </div>
                    <div class="flex flex-col gap-3">
                        <h1 class="text-neutral-900"><?php echo $copy[0]; ?></h1>
                        <p class="text-lg text-neutral-600"><?php echo $copy[1]; ?></p>
                    </div>
                    <ul class="flex flex-col gap-3">
                        <?php foreach ($perks as $perk) { ?>
                            <li class="flex items-center gap-2.5 text-sm font-semibold text-neutral-800">
                                <?php echo icon('check-circle', 'w-5 h-5 text-primary-600'); ?> <?php echo $perk; ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>

                <p class="text-xs text-neutral-500">Faculty of Technology · Rajarata University of Sri Lanka</p>
            </aside>

            <!-- Form side -->
            <main class="flex-1 flex flex-col items-center justify-between gap-8 px-5 md:px-12 py-8 bg-white">
                <div class="w-full flex items-center justify-between">
                    <a href="<?php echo BASE_URL; ?>events.php" class="flex items-center gap-1.5 text-sm font-semibold text-neutral-600 hover:text-neutral-900">
                        <?php echo icon('chevron-left', 'w-4 h-4'); ?> Back to events
                    </a>
                    <!-- Logo only on small screens, because the brand panel is hidden there -->
                    <a href="<?php echo BASE_URL; ?>index.php" class="lg:hidden"><?php echo logo('light', 'S'); ?></a>
                </div>

                <div class="w-full max-w-[420px] flex flex-col gap-5">
        <?php
    }

    // Close the page layout
    function authLayoutEnd() {
        ?>
                </div>

                <p class="text-xs text-neutral-400">Need help? uep-support@tec.rjt.ac.lk</p>
            </main>
        </div>
        <?php
    }

    // Title and sub title at the top of a form
    function formHead($title, $subTitle) {
        return '<div class="flex flex-col gap-2">
            <h2 class="text-neutral-900">' . $title . '</h2>
            <p class="text-sm text-neutral-500">' . $subTitle . '</p>
        </div>';
    }

    // A password input with a show/hide eye button.
    // Set $meter to true to show the strength bar under it.
    function passwordField($id, $label, $placeholder = 'Enter your password', $helper = '', $meter = false) {
        $html = '<div>
            <label for="' . $id . '" class="field-label">' . $label . '</label>
            <div class="relative">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-neutral-400">' . icon('lock', 'w-[18px] h-[18px]') . '</span>
                <input type="password" id="' . $id . '" class="input pl-10 pr-11" placeholder="' . $placeholder . '"' . ($meter ? ' oninput="passwordStrength(\'' . $id . '\');"' : '') . '>
                <button type="button" class="absolute right-1 top-1/2 -translate-y-1/2 icon-btn" onclick="togglePassword(\'' . $id . '\', this);" aria-label="Show password">
                    <span class="eye-open">' . icon('eye', 'w-[18px] h-[18px]') . '</span>
                    <span class="eye-closed hidden">' . icon('eye-off', 'w-[18px] h-[18px]') . '</span>
                </button>
            </div>';

        if ($meter) {
            // 4 small bars that fill up as the password gets stronger
            $html .= '<div class="flex gap-1.5 mt-2.5" id="' . $id . 'Meter">
                    <span class="h-1 flex-1 rounded-full bg-neutral-200"></span>
                    <span class="h-1 flex-1 rounded-full bg-neutral-200"></span>
                    <span class="h-1 flex-1 rounded-full bg-neutral-200"></span>
                    <span class="h-1 flex-1 rounded-full bg-neutral-200"></span>
                </div>
                <p class="mt-1.5 text-xs text-neutral-500" id="' . $id . 'Strength">' . $helper . '</p>';
        } else if ($helper != '') {
            $html .= '<p class="mt-1.5 text-xs text-neutral-500">' . $helper . '</p>';
        }

        $html .= '<p class="field-error hidden" id="' . $id . 'Error"></p>
        </div>';
        return $html;
    }

    // A box for messages above the form (hidden until JavaScript fills it)
    // $type: 'danger', 'warning', 'success' or 'info'
    function formAlert($id = 'formAlert', $type = 'danger', $title = '', $text = '', $hidden = true) {
        $icons = ['danger' => 'x-circle', 'warning' => 'alert-triangle', 'success' => 'check-circle', 'info' => 'info'];
        return '<div id="' . $id . '" class="' . ($hidden ? 'hidden ' : '') . 'flex items-start gap-3 p-4 rounded-2xl border border-neutral-100 bg-white shadow-lg" data-type="' . $type . '">
            <span class="flex items-center justify-center w-8 h-8 shrink-0 rounded-full bg-' . $type . '-50 text-' . $type . '-700">' . icon($icons[$type], 'w-[18px] h-[18px]') . '</span>
            <div class="flex flex-col gap-0.5">
                <p class="text-sm font-semibold text-neutral-900" data-title>' . $title . '</p>
                <p class="text-sm text-neutral-600" data-text>' . $text . '</p>
            </div>
        </div>';
    }
?>
