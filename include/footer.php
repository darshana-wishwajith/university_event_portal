<!-- Dark footer: about text, link columns and copyright -->
<footer class="w-full bg-neutral-900 mt-auto">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-10 px-5 md:px-10 xl:px-[120px] pt-14 pb-10 max-w-[1440px] mx-auto">
        <div class="col-span-2 md:col-span-1 flex flex-col gap-4">
            <a href="<?php echo BASE_URL; ?>index.php"><?php echo logo('dark', 'S'); ?></a>
            <p class="text-sm leading-6 text-neutral-400 max-w-[280px]">Every event at Rajarata University in one place. Discover, register and get your ticket in minutes.</p>
        </div>
        <div class="flex flex-col gap-3 text-sm">
            <p class="font-semibold text-white">Explore</p>
            <a href="<?php echo BASE_URL; ?>events.php" class="text-neutral-400 hover:text-white">Events</a>
            <a href="<?php echo BASE_URL; ?>announcements.php" class="text-neutral-400 hover:text-white">Announcements</a>
            <a href="<?php echo BASE_URL; ?>gallery.php" class="text-neutral-400 hover:text-white">Gallery</a>
            <a href="<?php echo BASE_URL; ?>becomeSponsor.php" class="text-neutral-400 hover:text-white">Become a sponsor</a>
        </div>
        <div class="flex flex-col gap-3 text-sm">
            <p class="font-semibold text-white">Account</p>
            <a href="<?php echo BASE_URL; ?>signin.php" class="text-neutral-400 hover:text-white">Sign in</a>
            <a href="<?php echo BASE_URL; ?>register.php" class="text-neutral-400 hover:text-white">Create account</a>
            <a href="<?php echo BASE_URL; ?>privacy-policy.php" class="text-neutral-400 hover:text-white">Privacy policy</a>
            <a href="<?php echo BASE_URL; ?>terms-and-conditions.php" class="text-neutral-400 hover:text-white">Terms &amp; conditions</a>
        </div>
        <div class="flex flex-col gap-3 text-sm">
            <p class="font-semibold text-white">Contact</p>
            <p class="text-neutral-400 leading-6">Faculty of Technology<br>Rajarata University of Sri Lanka<br>Mihintale</p>
        </div>
    </div>
    <div class="border-t border-white/10">
        <p class="px-5 py-5 text-xs text-neutral-500 text-center">&copy; <?php echo date("Y"); ?> University Event Portal &middot; Faculty of Technology, Rajarata University of Sri Lanka</p>
    </div>
</footer>
