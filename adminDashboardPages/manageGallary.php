<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manage Gallery</title>
</head>
<body>
    Admin Dashboard - Manage Gallery
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Events Page</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->

    <style>
        /* Custom glow animation */
        @keyframes glow {
            0% {
                text-shadow: 0 0 0px rgba(255, 165, 0, 0.4);
            }

            50% {
                text-shadow: 0 0 8px rgba(255, 165, 0, 0.8);
            }

            100% {
                text-shadow: 0 0 0px rgba(255, 165, 0, 0.4);
            }
        }

        .glow {
            animation: glow 1.5s ease-in-out infinite;
        }
    </style>
</head>

<body class="font-sans bg-gray-100">

    <!-- Header -->
    <header class="flex items-center justify-between p-4 bg-gray-100">
        <button
            class="flex items-center gap-1 px-3 py-1 text-sm bg-white border border-gray-300 rounded hover:bg-gray-50">
            ⚙ Filter
        </button>

        <div class="flex items-center">
            <input type="text" placeholder="Find My Events..."
                class="w-56 px-3 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-1 focus:ring-orange-400" />
            <button class="px-4 py-2 text-sm text-white bg-orange-500 rounded-r-md hover:bg-orange-600">
                🔍 Search
            </button>
        </div>
    </header>

    <!-- Events Section -->
    <main class="p-6 mx-auto mt-6 bg-white rounded-lg max-w-7xl">

        <!-- Tabs -->
        <div class="flex mb-6 border-b border-gray-200 justify-evenly">
            <button class="px-6 py-3 font-semibold text-orange-500 border-b-2 border-orange-500 tab-btn glow"
                data-tab="upcoming">
                Upcoming Events
            </button>
            <button class="px-6 py-3 text-gray-600 transition tab-btn hover:text-orange-400" data-tab="ongoing">
                Ongoing Events
            </button>
            <button class="px-6 py-3 text-gray-600 transition tab-btn hover:text-orange-400" data-tab="past">
                Past Events
            </button>
        </div>

        <!-- Upcoming Events -->
        <div id="upcoming" class="grid grid-cols-1 gap-6 event-grid sm:grid-cols-2 lg:grid-cols-3">
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
        </div>

        <!-- Ongoing Events -->
        <div id="ongoing" class="grid grid-cols-1 gap-6 event-grid sm:grid-cols-2 lg:grid-cols-3">
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
        </div>

        <!-- Past Events -->
        <div id="past" class="grid grid-cols-1 gap-6 event-grid sm:grid-cols-2 lg:grid-cols-3">
            <div class="bg-gray-300 rounded-lg h-72"></div>
            <div class="bg-gray-300 rounded-lg h-72"></div>
        </div>

    </main>

    <!-- Script -->
    <script>
        const tabs = document.querySelectorAll('.tab-btn');
        const sections = document.querySelectorAll('.event-grid');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Reset all tabs
                tabs.forEach(t => {
                    t.classList.remove('text-orange-500', 'border-orange-500', 'font-semibold', 'border-b-2', 'glow');
                    t.classList.add('text-gray-600');
                });

                // Hide all sections
                sections.forEach(sec => sec.classList.add('hidden'));

                // Activate clicked tab
                tab.classList.add('text-orange-500', 'border-b-2', 'border-orange-500', 'font-semibold', 'glow');
                tab.classList.remove('text-gray-600');

                // Show related section
                document.getElementById(tab.dataset.tab).classList.remove('hidden');
            });
        });
    </script>

</body>

</html>