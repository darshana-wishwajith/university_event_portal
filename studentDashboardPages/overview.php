<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Overview</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body>
    <main class="p-8">
        <div class="flex flex-col gap-y-11">
            <!-- header-->
            <div class="flex items-center justify-between p-4 overflow-hidden rounded shadow-lg card"
                style="background:linear-gradient(90deg,#ff8a00 0%, #ffd1a9 100%);">
                <div class="flex items-center gap-4">
                    <div>
                        <h2 class="text-3xl font-extrabold text-black">Stu.Name</h2>
                        <div class="text-sm text-black/90">student@uep.tec.rjt.ac.lk</div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="px-4 py-3 rounded-lg bg-white/80">
                        <div class="text-xs text-gray-700"> Events You’ve Registered For</div>
                        <div class="text-2xl font-bold text-center">06</div>

                    </div>

                    <div class="hidden px-4 py-3 rounded-lg bg-white/80 md:block">
                        <div class="text-xs text-gray-700">Feedback You've Submitted</div>
                        <div class="text-2xl font-bold text-center">04</div>

                    </div>

                    <div class="hidden px-4 py-3 rounded-lg bg-white/80 md:block">
                        <div class="text-xs text-gray-700">Your Next Upcoming Event</div>
                        <div class="text-xs font-bold text-center">July 20, 2025</div>
                    </div>
                </div>
            </div>
            <!-- stat cards -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="p-6 text-center border rounded shadow-md card">
                    <div class="inline-block mb-2 tiny-badge">Upcoming Events</div>
                    <div class="mt-2 text-6xl font-extrabold">06</div>
                </div>

                <div class="p-6 text-center border rounded shadow-md card">
                    <div class="inline-block mb-2 tiny-badge">Ongoing Events</div>
                    <div class="mt-2 text-6xl font-extrabold">02</div>
                </div>

                <div class="p-6 text-center border rounded shadow-md card">
                    <div class="inline-block mb-2 tiny-badge">Past Events</div>
                    <div class="mt-2 text-6xl font-extrabold">24</div>
                </div>
            </div>

            <!-- lower cards -->
            <div class="grid grid-cols-1 gap-6 border rounded shadow-lg ">
                <div class="col-span-2 p-6 card">
                    <div class="flex gap-6">
                        <div class="w-1/2">
                            <h4 class="font-semibold">Recent Event You Attended</h4>
                            <div class="p-3 mt-3 border rounded-lg shadow-md bg-gray-50">
                                <img src="./assets/Event_Images/event_img_placeholder.png" alt="event"
                                    class="object-cover w-full rounded-md h-36">
                                <div class="mt-3 text-sm text-gray-600">Entertainment<br /><strong>Kadapatha - Film
                                        Reviewing
                                        Event</strong>
                                    <div class="text-xs text-orange-500">Faculty of Technology</div>
                                </div>
                                <button class="px-4 py-2 mt-3 text-white bg-orange-500 rounded-md">View
                                    More</button>
                            </div>
                        </div>

                        <div class="w-1/2">
                            <h4 class="font-semibold">My Top-Rated Events</h4>
                            <div class="p-3 mt-3 border rounded-lg shadow-md bg-gray-50">
                                <img src="./assets/Event_Images/event_img_placeholder.png" alt="event"
                                    class="object-cover w-full rounded-md h-36">
                                <div class="mt-3 text-sm text-gray-600">Entertainment<br /><strong>Kadapatha - Film
                                        Reviewing
                                        Event</strong>
                                    <div class="text-xs text-orange-500">Faculty of Technology</div>
                                </div>
                                <button class="px-4 py-2 mt-3 text-white bg-orange-500 rounded-md">View
                                    More</button>
                            </div>
                        </div>

                        <div class="w-1/2">
                            <h4 class="font-semibold">Event Highlights</h4>
                            <div class="p-3 mt-3 border rounded-lg shadow-md bg-gray-50">
                                <img src="./assets/Event_Images/event_img_placeholder.png" alt="event"
                                    class="object-cover w-full rounded-md h-36">
                                <div class="mt-3 text-sm text-gray-600">Entertainment<br /><strong>Kadapatha - Film
                                        Reviewing
                                        Event</strong>
                                    <div class="text-xs text-orange-500">Faculty of Technology</div>
                                </div>
                                <button class="px-4 py-2 mt-3 text-white bg-orange-500 rounded-md">View
                                    More</button>
                            </div>
                        </div>

                        <div class="w-1/2">
                            <h4 class="font-semibold">Suggested Event</h4>
                            <div class="p-3 mt-3 border rounded-lg shadow-md bg-gray-50">
                                <img src="./assets/Event_Images/event_img_placeholder.png" alt="event"
                                    class="object-cover w-full rounded-md h-36">
                                <div class="mt-3 text-sm text-gray-600">Entertainment<br /><strong>Kadapatha - Film
                                        Reviewing
                                        Event</strong>
                                    <div class="text-xs text-orange-500">Faculty of Technology</div>
                                </div>
                                <button class="px-4 py-2 mt-3 text-white bg-orange-500 rounded-md">View
                                    More</button>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </main>

</body>

</html>