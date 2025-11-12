<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - University Envent Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="bg-background">
    <!-- Navbar -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . '/include/header.php' ?>

    <main>
        <div class="md:mx-[80px] mx-[20px]">
            <!-- Announcement Slider -->
            <div id="default-carousel" class="relative w-full pb-10" data-carousel="slide">
                <!-- Carousel wrapper -->
                <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                    <!-- Item 1 -->
                    <div class="duration-700 ease-in-out " data-carousel-item>
                        <img src="./assets/Annoucements/am1.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                    </div>
                    <!-- Item 2 -->
                    <div class="duration-700 ease-in-out " data-carousel-item>
                        <img src="./assets/Annoucements/am1.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                    </div>
                    <!-- Item 3 -->
                    <div class="duration-700 ease-in-out " data-carousel-item>
                        <img src="./assets/Annoucements/am1.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                    </div>
                    <!-- Item 4 -->
                    <div class="duration-700 ease-in-out " data-carousel-item>
                        <img src="./assets/Annoucements/am1.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                    </div>
                    <!-- Item 5 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="./assets/Annoucements/am1.png" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
                    </div>
                </div>
                <!-- Slider indicators -->
                <div class="absolute z-30 flex space-x-3 -translate-x-1/2 bottom-5 left-1/2 rtl:space-x-reverse">
                    <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
                    <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
                    <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
                    <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 4" data-carousel-slide-to="3"></button>
                    <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 5" data-carousel-slide-to="4"></button>
                </div>
                <!-- Slider controls -->
                <button type="button" class="absolute top-0 z-30 flex items-center justify-center h-full px-10 cursor-pointer start-0 group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                        <svg class="w-4 h-4 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4" />
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-0 z-30 flex items-center justify-center h-full px-10 cursor-pointer end-0 group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                        <svg class="w-4 h-4 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4" />
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div>
        </div>
        <hr class="my-5 text-border">
        <!-- Event Filter -->
        <div class="gap-5 my-10 text-sm  md:text-base max-auto px-[100px]">
            <div class="flex items-center justify-between md:mx-auto mx-[25px]">
                <div class="flex items-center justify-center gap-3 px-4 h-[45px] border-2 rounded-[10px] border-primary w-fit font-semibold"><img src="./assets/./icons/filter.png" alt="filter.png">Filter</div>

                <!-- faculty filter -->
                <div class="flex items-center justify-center gap-3 font-semibold cursor-pointer h-[45px]  bg-section-bg rounded px-4 text-input w-fit">
                    <select name="facultyFilter" id="facultyFilter" class="focus:outline-none" onchange="facultyFilterChange(value);">
                        <option value="0">Faculty</option>
                        <?php
                        $faculty_rs = Database::search("SELECT * FROM `faculty`");
                        $faculty_num = $faculty_rs->num_rows;

                        for ($i = 0; $i < $faculty_num; $i++) {
                            $faculty_data = $faculty_rs->fetch_assoc();
                        ?>
                            <option value="<?php echo $faculty_data['faculty_id']; ?>" <?php echo isset($_COOKIE['selectedFaculty']) && $_COOKIE['selectedFaculty'] == $faculty_data['faculty_id'] ? 'selected' : ''; ?>><?php echo $faculty_data['faculty_name']; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="flex items-center justify-center gap-3 font-semibold cursor-pointer h-[45px]  bg-section-bg rounded px-4 text-input w-fit">
                    <select name="departmentFilter" id="departmentFilter" class="focus:outline-none" onchange="departmentFilterChange(value);" value="<?php echo isset($_COOKIE['selectedDepartment']) == true ? $_COOKIE['selectedDepartment'] : ''; ?>">
                        <option value="0">Department</option>
                        <?php
                        $department_rs = Database::search("SELECT * FROM `department` WHERE `faculty` = '" . $_COOKIE['selectedFaculty'] . "'");
                        $department_num = $department_rs->num_rows;

                        for ($i = 0; $i < $department_num; $i++) {
                            $department_data = $department_rs->fetch_assoc();
                        ?>
                            <option value="<?php echo $department_data['department_id']; ?>" <?php echo isset($_COOKIE['selectedDepartment']) && $_COOKIE['selectedDepartment'] == $department_data['department_id'] ? 'selected' : ''; ?>><?php echo $department_data['department_name']; ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>

                <div class="flex items-center justify-center gap-3 font-semibold cursor-pointer h-[45px]  bg-section-bg rounded px-4 text-input w-fit">
                    <input type="date" id="eventDateSelector " name="eventDateSelector" onchange="dateFilterChange(value);" class="outline-none bg-section-bg" value="<?php echo isset($_COOKIE['selectedDate']) == true ? $_COOKIE['selectedDate'] : ''; ?>" class="focus:outline-none">
                </div>

                <div onclick="clearFilters();" class="flex items-center justify-center gap-3 px-4 h-[45px] border-2 rounded-[10px] border-primary w-fit cursor-pointer font-semibold"><img src="./assets/./icons/clear.png" alt="clear.png">Clear</div>
            </div>
            <!-- Event Search Bar -->
            <div class="flex items-center justify-between md:mx-auto mx-[25px] my-5 bg-white border-2 border-border h-fit  rounded-[10px] px-1 py-1">
                <input type="text" name="eventSearchBar" id="eventSearchBar" placeholder="Find an event...." class="w-full px-5 border-none outline-none focus:ring-0">
                <button onclick="searchEvent();" class="primary-btn w-[25%]"><img src="./assets/icons/search.png" alt="search icon">Search....</button>
            </div>

        </div>
        <hr class="my-5 text-border">
        <!-- Catogeries -->
        <div class="flex items-center justify-start gap-5 md:mx-[100px] mx-[25px] flex-wrap my-10 text-sm md:text-base">
            <?php
            $category_rs = Database::search("SELECT * FROM `event_categories`");
            $category_num = $category_rs->num_rows;

            ?><div class="px-4 py-1 font-semibold rounded-full cursor-pointer text-primary bg-primary/25" id="cat0">All</div><?php

                                                                                                                                for ($i = 0; $i < $category_num; $i++) {
                                                                                                                                    $category_data = $category_rs->fetch_assoc();

                                                                                                                                ?>
                <div class="px-4 py-1 font-semibold bg-white rounded-full cursor-pointer text-primary bg-primary/25" id="cat<?php echo $category_data['category_id']; ?>"><?php
                                                                                                                                                                            echo $category_data['category_name']; ?>
                </div>
            <?php
                                                                                                                                }
            ?>

        </div>

        <!-- Events -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:mx-[100px] mx-[25px]">

            <?php
            $event_rs = Database::search("SELECT * FROM `event` INNER JOIN `event_categories` ON event.category_id = event_categories.category_id INNER JOIN `event_happening_status` ON event.event_happening_status = event_happening_status.event_happening_status_id INNER JOIN `event_participation_eligibilty` ON event.event_participation_eligibilty = event_participation_eligibilty.event_participation_eligibilty_id INNER JOIN `event_payment_status` ON event.event_payment_status = event_payment_status.event_payment_status_id INNER JOIN `event_image` ON event.event_image_id = event_image.event_image_id ORDER BY `event_date` DESC");
            $event_num = $event_rs->num_rows;
            for ($i = 0; $i < $event_num; $i++) {
                $event_data = $event_rs->fetch_assoc();

            ?>
                <!-- Event Card -->
                <div class="cursor-pointer p-4 bg-white rounded-[10px] shadow-lg w-full h-fit flex flex-col gap-3" onclick="viewEventDetailsPage(<?php echo $event_data['event_id']; ?>);">
                    <div>
                        <img class="w-full rounded" src="<?php echo $event_data['event_image_path']; ?>" class="w-full" alt="event-img">
                    </div>
                    <div>
                        <div class="flex items-center justify-start gap-3">
                            <small class="px-3 py-1 font-semibold rounded-full text-myLightBlue bg-myLightBlue/25"><?php echo ucfirst($event_data['event_participation_eligibilty_name']); ?></small>
                            <small class="px-3 py-1 font-semibold rounded-full text-primary bg-primary/25"><?php echo ucfirst($event_data['event_happening_status_name']); ?></small>
                            <small class="px-3 py-1 font-semibold rounded-full text-sucess-green bg-sucess-green/25"><?php echo ucfirst($event_data['event_payment_status_name']); ?></small>
                        </div>
                        <div class="pt-3">
                            <small class="font-medium text-secondary"><?php echo $event_data['category_name']; ?></small>
                        </div>
                        <p class="pb-3 text-lg font-semibold"><?php echo $event_data['event_name']; ?></p>
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center justify-center gap-3 text-sm font-medium"><img src="./assets/icons/calender.png" alt="calender.png"><?php echo $event_data['event_date']; ?></div>
                            <div class="flex items-center justify-center gap-3 text-sm font-medium"><img src="./assets/icons/clock.png" alt="clock.png"><?php echo date('h:i A', strtotime($event_data['event_time'])); ?></div>
                        </div>
                        <div class="flex items-center justify-start gap-3 text-sm font-medium"><img src="./assets/icons/location.png" alt="location.png"><?php echo $event_data['event_venue']; ?></div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-center gap-3 my-10 text-sm md:text-base">
            <div class="pageBtn">Prev</div>
            <div class="pageBtnActive" onclick="eventLoader();">1</div>
            <div class="pageBtn">2</div>
            <div class="pageBtn">3</div>
            <div class="pageBtn">Next</div>
        </div>
    </main>

    <!-- Footer -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . '/include/footer.php' ?>

    <script src="script.js"></script>
    <!-- flowbite -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>