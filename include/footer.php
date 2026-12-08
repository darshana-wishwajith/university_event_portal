<!-- Slim dark footer: logo, links and copyright -->
<footer class="w-full bg-neutral-900 mt-auto">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 py-6 md:h-20 md:py-0 px-5 md:px-10 xl:px-[120px] max-w-[1440px] mx-auto">
        <a href="/university_event_portal/index.php"><?php echo logo('dark', 'S'); ?></a>
        <nav class="flex gap-7 text-[13px] text-neutral-300">
            <a href="/university_event_portal/events.php" class="hover:text-white">Events</a>
            <a href="/university_event_portal/privacy-policy.php" class="hover:text-white">Privacy</a>
            <a href="/university_event_portal/terms-and-conditions.php" class="hover:text-white">Terms</a>
        </nav>
        <p class="text-xs font-medium text-neutral-400 text-center">&copy; <?php echo date("Y"); ?> Faculty of Technology, Rajarata University of Sri Lanka</p>
    </div>
</footer>
