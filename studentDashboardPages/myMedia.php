<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Media Gallery</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            font-size: 1rem;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-100 font-sans" style="font-size:1rem;">
    <!-- Header -->
    <header class="w-full bg-orange-100 flex items-center justify-between p-4">
        <div class="flex items-center space-x-2 ml-2">
            <span class="font-semibold text-lg" style="color: #888;">University</span>
            <span class="font-bold text-lg text-orange-600">Event Portal</span>
        </div>

    </header>
    <!-- Main Content -->
    <main class="flex flex-col items-center w-full px-2 pb-12">
        <h1 class="text-4xl font-bold mt-8 mb-6 tracking-tight">Media Gallery</h1>
        <hr class="w-full max-w-5xl border-gray-300 mb-8">
        <div class="flex w-full max-w-5xl items-center mb-6">
            <button
                class="flex items-center gap-1 px-4 py-2 rounded border border-gray-300 bg-white hover:bg-gray-200 shadow text-base font-medium mr-2">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v16a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                Filter
            </button>
            <div class="flex-grow"></div>
            <input type="text" class="border border-gray-300 rounded-l px-4 py-2 w-72"
                placeholder="Find a specific Album....">
            <button class="bg-orange-500 text-white px-4 py-2 rounded-r hover:bg-orange-600 transition font-medium">
                <span class="mr-2">&#128269;</span> Search...
            </button>
        </div>
        <hr class="w-full max-w-5xl border-gray-300 mb-8">
        <!-- Albums Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-5xl">
            <!-- Album Card 1 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col items-start">
                <div class="relative w-full h-48">
                    <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=600&q=80"
                        alt="Convocation Album" class="object-cover w-full h-full">
                    <div class="absolute bottom-2 left-2 flex items-center space-x-3">
                        <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">112 Photos</span>
                        <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">13 Videos</span>
                    </div>
                </div>
                <div class="p-4 w-full">
                    <div class="font-bold text-lg mb-1">Convocation Album</div>
                    <div class="text-gray-700 text-base mb-1">2025-06-12</div>
                    <div class="text-red-600 font-semibold text-base mb-2"><span id="likes1">10</span> LIKES</div>
                    <button onclick="like('likes1')"
                        class="flex items-center gap-2 px-4 py-2 rounded border border-gray-300 text-blue-800 hover:bg-blue-50 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 9l-3-3m1 6V4m-8 16a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12z" />
                        </svg>
                        LIKE
                    </button>
                </div>
            </div>
            <!-- Album Card 2 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col items-start">
                <div class="relative w-full h-48">
                    <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=600&q=80"
                        alt="Freshers Night" class="object-cover w-full h-full">
                    <div class="absolute bottom-2 left-2 flex items-center space-x-3">
                        <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">65 Photos</span>
                        <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">15 Videos</span>
                    </div>
                </div>
                <div class="p-4 w-full">
                    <div class="font-bold text-lg mb-1">Freshers Night 23 Applied Science</div>
                    <div class="text-gray-700 text-base mb-1">2025-06-03</div>
                    <div class="text-red-600 font-semibold text-base mb-2"><span id="likes2">10</span> LIKES</div>
                    <button onclick="like('likes2')"
                        class="flex items-center gap-2 px-4 py-2 rounded border border-gray-300 text-blue-800 hover:bg-blue-50 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 9l-3-3m1 6V4m-8 16a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12z" />
                        </svg>
                        LIKE
                    </button>
                </div>
            </div>
            <!-- Album Card 3 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col items-start">
                <div class="relative w-full h-48">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80"
                        alt="Convocation Album 2" class="object-cover w-full h-full">
                    <div class="absolute bottom-2 left-2 flex items-center space-x-3">
                        <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">54 Photos</span>
                        <span class="bg-black bg-opacity-70 text-white text-xs px-3 py-1 rounded">08 Videos</span>
                    </div>
                </div>
                <div class="p-4 w-full">
                    <div class="font-bold text-lg mb-1">Convocation Album</div>
                    <div class="text-gray-700 text-base mb-1">2025-07-07</div>
                    <div class="text-red-600 font-semibold text-base mb-2"><span id="likes3">10</span> LIKES</div>
                    <button onclick="like('likes3')"
                        class="flex items-center gap-2 px-4 py-2 rounded border border-gray-300 text-blue-800 hover:bg-blue-50 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 9l-3-3m1 6V4m-8 16a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12z" />
                        </svg>
                        LIKE
                    </button>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer class="bg-black text-gray-300 text-center text-xs py-3 w-full mt-auto">
        © 2025 All Rights Reserved | University Event Portal | V1.0
    </footer>
    <!-- JS for Likes -->
    <script>
        function like(id) {
            let el = document.getElementById(id);
            let likes = parseInt(el.textContent.replace(/[^\d]/g, ""));
            el.textContent = (likes + 1);
        }
    </script>
</body>

</html>