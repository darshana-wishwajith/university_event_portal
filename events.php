<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Browse events - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="flex flex-col min-h-screen">
    <?php
    $activePage = 'events';
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';

    // Filters can come from the landing page (search box or category chip)
    $startSearch = $_GET['search'] ?? '';
    $startCategory = (int)($_GET['category'] ?? 0);

    $category_rs = Database::search("SELECT * FROM `event_categories`");
    $faculty_rs = Database::search("SELECT * FROM `faculty`");
    ?>

    <main class="flex-1 w-full px-5 md:px-10 xl:px-[120px] pt-12 pb-16 max-w-[1440px] mx-auto">
        <div class="flex flex-col gap-8">
            <div>
                <h2 class="text-neutral-900" id="resultsTitle">All events</h2>
                <p class="mt-1 text-sm text-neutral-600" id="resultsCount">Loading events...</p>
            </div>

            <!-- Filters -->
            <div class="flex flex-col xl:flex-row gap-3 xl:items-end">
                <div class="flex-1">
                    <label for="eventSearchBar" class="field-label">Search</label>
                    <div class="flex items-center gap-2.5 h-11 px-3.5 rounded-[10px] bg-white border border-neutral-200 focus-within:border-primary-500 focus-within:ring-4 focus-within:ring-primary-500/20">
                        <?php echo icon('search', 'w-5 h-5 text-neutral-400'); ?>
                        <input type="search" id="eventSearchBar" value="<?php echo e($startSearch); ?>" placeholder="Search events, clubs, venues" class="flex-1 h-full bg-transparent outline-none text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <div class="xl:w-[180px]">
                        <label for="categoryFilter" class="field-label">Category</label>
                        <select id="categoryFilter" class="input" onchange="loadEvents(1);">
                            <option value="0">All categories</option>
                            <?php while ($category = $category_rs->fetch_assoc()) { ?>
                                <option value="<?php echo (int)$category['category_id']; ?>" <?php echo $startCategory == $category['category_id'] ? 'selected' : ''; ?>><?php echo e($category['category_name']); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="xl:w-[190px]">
                        <label for="facultyFilter" class="field-label">Faculty</label>
                        <select id="facultyFilter" class="input" onchange="facultyFilterChange(this.value);">
                            <option value="0">All faculties</option>
                            <?php while ($faculty = $faculty_rs->fetch_assoc()) { ?>
                                <option value="<?php echo (int)$faculty['faculty_id']; ?>"><?php echo e(ucwords($faculty['faculty_name'])); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="xl:w-[190px]">
                        <label for="departmentFilter" class="field-label">Department</label>
                        <select id="departmentFilter" class="input" onchange="loadEvents(1);" disabled>
                            <option value="0">All departments</option>
                        </select>
                    </div>
                    <div class="xl:w-[160px]">
                        <label for="dateFilter" class="field-label">Date</label>
                        <select id="dateFilter" class="input" onchange="loadEvents(1);">
                            <option value="upcoming">Upcoming</option>
                            <option value="week">Next 7 days</option>
                            <option value="month">Next 30 days</option>
                            <option value="past">Past events</option>
                            <option value="all">Any time</option>
                        </select>
                    </div>
                    <div class="xl:w-[150px]">
                        <label for="priceFilter" class="field-label">Price</label>
                        <select id="priceFilter" class="input" onchange="loadEvents(1);">
                            <option value="0">Free &amp; paid</option>
                            <option value="1">Free</option>
                            <option value="2">Paid</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Event cards are loaded here by api/events.js -->
            <div id="eventsGridContainer" class="transition-opacity"></div>
        </div>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'; ?>

    <script src="script.js"></script>
    <script src="api/events.js"></script>
</body>

</html>
