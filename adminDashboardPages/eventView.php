<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kadapatha - Film Reviewing Event</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 font-sans text-gray-800">

    <div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg overflow-hidden mt-8">
        <!-- Header Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <img src="./assets/Event_Images/event_img_placeholder.png" alt="Kadapatha Event"
                    class="w-full h-full object-cover" />
            </div>
            <div class="p-6">
                <h1 class="text-2xl font-bold">
                    Kadapatha - <span class="text-gray-700 font-medium">A Film Reviewing Event</span>
                </h1>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mt-3">
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">Private</span>
                    <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">Ongoing Event</span>
                    <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-sm">Paid</span>
                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">Entertainment</span>
                </div>

                <!-- Date and Participants -->
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold">📅 2025-04-26</span>
                        <span>| 🕡 06:30 PM</span>
                    </div>
                    <p>📍 New faculty premises - Faculty of Technology</p>
                    <p>👥 Participants : Only Technology Students</p>
                </div>

                <!-- Description -->
                <div class="mt-4">
                    <h2 class="font-semibold text-gray-700 mb-1">Description</h2>
                    <p class="text-sm leading-relaxed text-gray-600">
                        Kadapatha can be introduced as a program organized to enhance the aesthetic appreciation and
                        critical thinking of university students.
                        In this program, a film is screened and followed by an analytical discussion of the movie. It
                        helps students gain a deeper understanding
                        of society, culture, and life, while also improving their critical thinking skills.
                    </p>
                </div>

                <!-- Buttons -->
                <div class="mt-5 flex gap-3">
                    <button class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md">
                        Pay For Register
                    </button>
                    <button class="bg-gray-300 text-gray-600 font-semibold px-4 py-2 rounded-md force:bg-orange-100">
                        Download Ticket
                    </button>
                </div>
            </div>
        </div>

        <!-- Fund Section -->
        <div class="border-t mt-6 p-6 grid md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-bold mb-3">Fund Raised</h3>
                <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                    <div class="bg-orange-500 h-3 rounded-full" style="width: 75%;"></div>
                </div>
                <div class="text-sm text-gray-600 mb-2">75%</div>

                <h4 class="font-semibold text-gray-700 mt-4 mb-2">Budget</h4>
                <div class="space-y-1 text-sm">
                    <p>Current Balance: <span class="font-semibold">Rs.75,000</span></p>
                    <p>Due: <span class="font-semibold">Rs.25,000</span></p>
                    <p class="font-bold text-gray-800">Total: Rs.100,000</p>
                </div>
            </div>

            <!-- Sponsors -->
            <div>
                <h3 class="font-bold mb-3">Sponsors</h3>
                <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                    <thead class="bg-orange-100 text-gray-700">
                        <tr>
                            <th class="py-2 px-3 text-left">#</th>
                            <th class="py-2 px-3 text-left">Sponsor Name</th>
                            <th class="py-2 px-3 text-left">Profile</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr class="hover:bg-orange-50">
                            <td class="px-3 py-2">01</td>
                            <td>Sponsor 1</td>
                            <td>🧑</td>
                        </tr>
                        <tr class="hover:bg-orange-50">
                            <td class="px-3 py-2">02</td>
                            <td>Sponsor 2</td>
                            <td>🧑</td>
                        </tr>
                        <tr class="hover:bg-orange-50">
                            <td class="px-3 py-2">03</td>
                            <td>Sponsor 3</td>
                            <td>🧑</td>
                        </tr>
                        <tr class="hover:bg-orange-50">
                            <td class="px-3 py-2">04</td>
                            <td>Sponsor 4</td>
                            <td>🧑</td>
                        </tr>
                        <tr class="hover:bg-orange-50">
                            <td class="px-3 py-2">05</td>
                            <td>Sponsor 5</td>
                            <td>🧑</td>
                        </tr>
                    </tbody>
                </table>

                <button class="mt-4 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded-md">
                    Be a Sponsor
                </button>
            </div>
        </div>



        <!-- Participant Feedbacks -->
        <div class="py-6">
            <h2 class="font-bold mb-4">Participant Feedbacks</h2>
            <div class="flex space-x-6 overflow-x-auto scrollbar-thin scrollbar-thumb-gray-300 pb-2">
                <div class="m-2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>

                <div class="m2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>
                <div class="m2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>
                <div class="m2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>
                <div class="m2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>
                <div class="m2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>
                <div class="m2">
                    <div class="min-w-[250px] bg-gray-100 flex items-center justify-center h-48 rounded">
                        <span class="text-gray-500">No Feedbacks yet</span>
                    </div>
                </div>
            </div>
        </div>


        <hr class="my-8" />

        <!-- Event Media Gallery -->
        <div>
            <h2 class="font-semibold text-lg mb-4">Event Media Gallery</h2>
            <!-- Gallery Main Area -->
            <div
                class="relative bg-gray-100 h-64 rounded-lg flex items-center justify-center text-gray-500 text-xl mb-6">
                <!-- Left Arrow -->
                <button id="gallery-prev" class="absolute left-4 top-1/2 -translate-y-1/2 p-2">
                    <span class="text-3xl">&#8592;</span>
                </button>
                <!-- Center Text -->
                <span>No Available Media</span>
                <!-- Right Arrow -->
                <button id="gallery-next" class="absolute right-4 top-1/2 -translate-y-1/2 p-2">
                    <span class="text-3xl">&#8594;</span>
                </button>
            </div>
            <!-- Gallery Thumbnails -->
            <div class="flex gap-4">
                <div class="flex-1 h-28 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                    No Available Media</div>
                <div class="flex-1 h-28 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                    No Available Media</div>
                <div class="flex-1 h-28 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                    No Available Media</div>
                <div class="flex-1 h-28 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 text-sm">
                    No Available Media</div>
            </div>
        </div>

        <!-- JS for navigation (mock, as there is no real media yet) -->
        <script>
            document.getElementById('gallery-prev').onclick = function () {
                alert('Previous media (none available)');
            };
            document.getElementById('gallery-next').onclick = function () {
                alert('Next media (none available)');
            };
        </script>



    </div>

</body>

</html>