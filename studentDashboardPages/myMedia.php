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

<body class="min-h-screen font-sans bg-gray-100" style="font-size:1rem;">

    <!-- Main Content -->
    <main class="flex flex-col items-center w-full px-2 pb-12">
        <h1 class="mt-8 mb-6 text-4xl font-bold tracking-tight">Media Gallery</h1>
        <hr class="w-full max-w-5xl mb-8 border-gray-300">
        <div class="flex items-center w-full max-w-5xl mb-6">
            <button
                class="flex items-center gap-1 px-4 py-2 mr-2 text-base font-medium bg-white border border-gray-300 rounded shadow hover:bg-gray-200">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v16a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                Filter
            </button>
            <div class="flex-grow"></div>
            <input type="text" class="px-4 py-2 border border-gray-300 rounded-l w-72"
                placeholder="Find a specific Album....">
            <button class="px-4 py-2 font-medium text-white transition bg-orange-500 rounded-r hover:bg-orange-600">
                <span class="mr-2">&#128269;</span> Search...
            </button>
        </div>
        <hr class="w-full max-w-5xl mb-8 border-gray-300">
        <!-- Albums Grid -->
        <div class="grid w-full max-w-5xl grid-cols-1 gap-8 md:grid-cols-3">
            <!-- Album Card 1 -->
            <div class="flex flex-col items-start overflow-hidden bg-white shadow-lg rounded-xl">
                <div class="relative w-full h-48">
                    <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=600&q=80"
                        alt="Convocation Album" class="object-cover w-full h-full">
                    <div class="absolute flex items-center space-x-3 bottom-2 left-2">
                        <span class="px-3 py-1 text-xs text-white bg-black rounded bg-opacity-70">112 Photos</span>
                        <span class="px-3 py-1 text-xs text-white bg-black rounded bg-opacity-70">13 Videos</span>
                    </div>
                </div>
                <div class="w-full p-4">
                    <div class="mb-1 text-lg font-bold">Convocation Album</div>
                    <div class="mb-1 text-base text-gray-700">2025-06-12</div>
                    <div class="mb-2 text-base font-semibold text-red-600"><span id="likes1">10</span> LIKES</div>
                    <button onclick="like('likes1')"
                        class="flex items-center gap-2 px-4 py-2 font-medium text-blue-800 border border-gray-300 rounded hover:bg-blue-50">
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
            <div class="flex flex-col items-start overflow-hidden bg-white shadow-lg rounded-xl">
                <div class="relative w-full h-48">
                    <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=600&q=80"
                        alt="Freshers Night" class="object-cover w-full h-full">
                    <div class="absolute flex items-center space-x-3 bottom-2 left-2">
                        <span class="px-3 py-1 text-xs text-white bg-black rounded bg-opacity-70">65 Photos</span>
                        <span class="px-3 py-1 text-xs text-white bg-black rounded bg-opacity-70">15 Videos</span>
                    </div>
                </div>
                <div class="w-full p-4">
                    <div class="mb-1 text-lg font-bold">Freshers Night 23 Applied Science</div>
                    <div class="mb-1 text-base text-gray-700">2025-06-03</div>
                    <div class="mb-2 text-base font-semibold text-red-600"><span id="likes2">10</span> LIKES</div>
                    <button onclick="like('likes2')"
                        class="flex items-center gap-2 px-4 py-2 font-medium text-blue-800 border border-gray-300 rounded hover:bg-blue-50">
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
            <div class="flex flex-col items-start overflow-hidden bg-white shadow-lg rounded-xl">
                <div class="relative w-full h-48">
                    <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80"
                        alt="Convocation Album 2" class="object-cover w-full h-full">
                    <div class="absolute flex items-center space-x-3 bottom-2 left-2">
                        <span class="px-3 py-1 text-xs text-white bg-black rounded bg-opacity-70">54 Photos</span>
                        <span class="px-3 py-1 text-xs text-white bg-black rounded bg-opacity-70">08 Videos</span>
                    </div>
                </div>
                <div class="w-full p-4">
                    <div class="mb-1 text-lg font-bold">Convocation Album</div>
                    <div class="mb-1 text-base text-gray-700">2025-07-07</div>
                    <div class="mb-2 text-base font-semibold text-red-600"><span id="likes3">10</span> LIKES</div>
                    <button onclick="like('likes3')"
                        class="flex items-center gap-2 px-4 py-2 font-medium text-blue-800 border border-gray-300 rounded hover:bg-blue-50">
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
    <footer class="w-full py-3 mt-auto text-xs text-center text-gray-300 bg-black">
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