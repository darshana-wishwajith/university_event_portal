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

    <main class="bg-[#F8F9FA]">
        
        <!-- Hero Section / Carousel -->
        <!-- Custom Simple Carousel -->
        <div class="relative w-full max-w-[1400px] mx-auto mb-10 h-[300px] md:h-[450px] overflow-hidden rounded-b-[20px] md:rounded-[0px] md:rounded-b-[0px]">
             <!-- Slides Container -->
            <div id="carouselSlides" class="relative w-full h-full flex transition-transform duration-700 ease-in-out">
                <!-- Slide 1 -->
                <div class="min-w-full h-full relative">
                    <img src="./assets/Annoucements/am1.png" class="object-cover w-full h-full" alt="Slide 1">
                    <!-- Text Overlay similar to design -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/20 text-center">
                         <!-- Design text is usually in image, but if not: -->
                         <!-- <h1 class="text-4xl md:text-6xl font-bold text-white drop-shadow-lg mb-2">University Event Portal!</h1> -->
                         <!-- <p class="text-white text-xl italic drop-shadow-md">"From Noticeboard to Dashboard"</p> -->
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="min-w-full h-full relative">
                     <img src="./assets/Annoucements/am1.png" class="object-cover w-full h-full" alt="Slide 2">
                </div>
                <!-- Slide 3 -->
                <div class="min-w-full h-full relative">
                     <img src="./assets/Annoucements/am1.png" class="object-cover w-full h-full" alt="Slide 3">
                </div>
            </div>
            
            <!-- Indicators -->
            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-3">
                <button onclick="goToSlide(0)" class="w-3 h-3 rounded-full bg-primary shadow-sm transition-all carousel-dot"></button>
                <button onclick="goToSlide(1)" class="w-3 h-3 rounded-full bg-gray-300 shadow-sm hover:bg-white transition-all carousel-dot"></button>
                <button onclick="goToSlide(2)" class="w-3 h-3 rounded-full bg-gray-300 shadow-sm hover:bg-white transition-all carousel-dot"></button>
            </div>
        </div>

        <!-- Filter & Search Section (Design Match: Two Rows) -->
        <div class="max-w-[1200px] mx-auto px-4 md:px-0 -mt-8 relative z-10 mb-12">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 flex flex-col gap-6">
                
                <!-- Row 1: Filters -->
                <div class="flex flex-wrap items-center gap-4 border-b border-gray-100 pb-6 md:border-b-0 md:pb-0">
                    <!-- Filter Button (Static/Visual) -->
                    <div class="flex items-center gap-2 px-5 py-2.5 border border-primary rounded-lg text-primary font-bold text-sm bg-orange-50/50">
                        <img src="./assets/icons/filter.png" alt="filter" class="w-4 h-4"> Filter
                    </div>

                    <!-- Dropdowns Container -->
                    <div class="flex flex-wrap items-center gap-3">
                         <!-- Faculty -->
                        <div class="relative group">
                            <select name="facultyFilter" id="facultyFilter" onchange="facultyFilterChange(value);" 
                                class="appearance-none bg-gray-50 text-gray-700 text-base font-semibold cursor-pointer hover:bg-gray-100 border border-transparent hover:border-gray-200 rounded-lg px-4 py-2.5 pr-8 focus:outline-primary">
                                <option value="0">Faculty</option>
                                <?php
                                $faculty_rs = Database::search("SELECT * FROM `faculty`");
                                while ($faculty_data = $faculty_rs->fetch_assoc()) {
                                ?>
                                    <option value="<?php echo $faculty_data['faculty_id']; ?>" <?php echo isset($_COOKIE['selectedFaculty']) && $_COOKIE['selectedFaculty'] == $faculty_data['faculty_id'] ? 'selected' : ''; ?>>
                                        <?php echo $faculty_data['faculty_name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <!-- Down Arrow Icon Override -->
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <!-- Department -->
                         <div class="relative group">
                            <select name="departmentFilter" id="departmentFilter" onchange="departmentFilterChange(value);" 
                                class="appearance-none bg-gray-50 text-gray-700 text-base font-semibold cursor-pointer hover:bg-gray-100 border border-transparent hover:border-gray-200 rounded-lg px-4 py-2.5 pr-8 focus:outline-primary">
                                <option value="0">Department</option>
                                <?php
                                if(isset($_COOKIE['selectedFaculty'])){
                                     $department_rs = Database::search("SELECT * FROM `department` WHERE `faculty` = '" . $_COOKIE['selectedFaculty'] . "'");
                                     while ($department_data = $department_rs->fetch_assoc()) {
                                    ?>
                                        <option value="<?php echo $department_data['department_id']; ?>" <?php echo isset($_COOKIE['selectedDepartment']) && $_COOKIE['selectedDepartment'] == $department_data['department_id'] ? 'selected' : ''; ?>>
                                            <?php echo $department_data['department_name']; ?>
                                        </option>
                                    <?php 
                                     }
                                }
                                ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <!-- Date -->
                        <div class="relative group">
                            <input type="date" id="eventDateSelector" onchange="dateFilterChange(value);" 
                            class="bg-gray-50 text-gray-700 text-base font-semibold cursor-pointer hover:bg-gray-100 border border-transparent hover:border-gray-200 rounded-lg px-4 py-2 focus:outline-primary" 
                            value="<?php echo isset($_COOKIE['selectedDate']) ? $_COOKIE['selectedDate'] : ''; ?>">
                        </div>
                    </div>

                     <!-- Clear Button (Right Aligned in this row logic? Or next to filters? Design has it at end) -->
                     <div class="ml-auto" onclick="clearFilters();">
                        <button class="flex items-center gap-2 px-6 py-2.5 border border-red-200 rounded-lg text-red-500 font-bold text-base hover:bg-red-50 transition-colors">
                            <img src="./assets/icons/clear.png" alt="clear" class="w-4 h-4"> Clear
                        </button>
                    </div>
                </div>

                <!-- Row 2: Search Bar -->
                <div class="w-full">
                    <div class="flex items-center w-full border border-gray-300 rounded-lg overflow-hidden h-[50px] focus-within:ring-2 focus-within:ring-primary/20 transition-all">
                        <div class="pl-4 pr-2 text-gray-400">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="eventSearchBar" placeholder="Find an event...." 
                            value="<?php echo isset($_COOKIE['eventSearch']) ? $_COOKIE['eventSearch'] : ''; ?>"
                            class="flex-1 px-2 py-2 text-base outline-none text-gray-700 placeholder-gray-400 h-full">
                        
                        <button onclick="searchEvent();" class="bg-primary text-white px-8 h-full text-base font-bold flex items-center gap-2 hover:bg-[#d84e0e] transition-colors">
                            Search...
                        </button>
                    </div>
                </div>

            </div>
        </div>

        <script>
            // Simple Carousel Script
            let currentSlide = 0;
            const slidesContainer = document.getElementById('carouselSlides');
            const dots = document.querySelectorAll('.carousel-dot');
            const totalSlides = 3; // Fixed for now

            function goToSlide(index) {
                currentSlide = index;
                // Update transform
                slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Update dots
                dots.forEach((dot, i) => {
                    if(i === currentSlide){
                        dot.classList.remove('bg-gray-300');
                        dot.classList.add('bg-primary');
                    } else {
                        dot.classList.add('bg-gray-300');
                        dot.classList.remove('bg-primary');
                    }
                });
            }

            // Auto advance
            setInterval(() => {
                let next = (currentSlide + 1) % totalSlides;
                goToSlide(next);
            }, 5000);
        </script>

        <!-- Categories -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <div class="flex flex-wrap items-center justify-center gap-3">
                 <div class="px-6 py-2 rounded-full font-semibold text-sm cursor-pointer transition-colors bg-orange-100 text-primary category-pill" 
                      id="cat0" onclick="categoryFilter(0)">All Events</div>
                 <?php
                 $category_rs = Database::search("SELECT * FROM `event_categories`");
                 while ($category_data = $category_rs->fetch_assoc()) {
                 ?>
                    <div class="px-6 py-2 rounded-full font-semibold text-sm cursor-pointer transition-colors bg-white text-gray-600 border border-gray-200 hover:bg-orange-50 category-pill" 
                         id="cat<?php echo $category_data['category_id']; ?>"
                         onclick="categoryFilter(<?php echo $category_data['category_id']; ?>)">
                        <?php echo $category_data['category_name']; ?>
                    </div>
                 <?php } ?>
            </div>
        </div>

        <!-- Events Grid (Loaded via AJAX) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">
            <div id="eventsGridContainer" class="min-h-[400px]">
                <!-- Loading State -->
                <div class="flex items-center justify-center h-64">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . '/include/footer.php' ?>

    <script src="script.js"></script>
    <!-- flowbite -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>