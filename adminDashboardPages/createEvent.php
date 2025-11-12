<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Event Form</title>
    <style>
        body {
            font-family: Inter, sans-serif;
        }
    </style>
</head>

<body class="bg-[#fafafa] p-10 text-gray-700">

    <div class="max-w-4xl p-8 mx-auto bg-white border border-gray-200 shadow-sm rounded-xl">

        <h2 class="mb-6 text-2xl font-semibold">Create Event</h2>

        <!-- Event Name -->
        <label class="block mb-1 text-sm">Event Name</label>
        <input type="text"
            class="w-full px-3 py-2 mb-5 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400" />

        <!-- Event Type -->
        <label class="block mb-1 text-sm">Event Type</label>
        <select
            class="w-full px-3 py-2 mb-5 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option>(Drop Box)</option>
        </select>

        <!-- Description -->
        <label class="block mb-1 text-sm">Description (Optional)</label>
        <textarea
            class="w-full h-32 px-3 py-2 mb-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>

        <!-- Location -->
        <h3 class="mb-2 text-base font-medium">Location :</n>
        </h3>

        <label class="block mb-1 text-sm">Location Name</label>
        <input type="text"
            class="w-full px-3 py-2 mb-4 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400" />

        <label class="block mb-1 text-sm">Location Address</label>
        <input type="text"
            class="w-full px-3 py-2 mb-8 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400" />

        <!-- Date and Time -->
        <h3 class="mb-2 text-base font-medium">Date/Time :</h3>

        <div class="grid grid-cols-2 gap-6 mb-2">
            <div>
                <label class="block mb-1 text-sm">Date Start</label>
                <input type="date"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400" />
            </div>
            <div>
                <label class="block mb-1 text-sm">Time Start</label>
                <input type="time"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400" />
            </div>
        </div>

        <button class="mb-8 text-sm text-orange-500 hover:underline">+ Add End Date/Time</button>

        <!-- Other Setup -->
        <h3 class="mb-3 text-base font-medium">Other Setup :</h3>

        <!-- Selling Tickets -->
        <p class="mb-1 text-sm">Are you selling tickets to this event?</p>
        <div class="flex items-center gap-8 mb-6">
            <label class="flex items-center gap-2"><input type="radio" name="tickets" /> Yes</label>
            <label class="flex items-center gap-2"><input type="radio" name="tickets" /> No</label>
            <label class="flex items-center gap-2"><input type="radio" name="tickets" /> I'm not sure.</label>
        </div>

        <!-- Public or Private -->
        <p class="mb-1 text-sm">Is your event public or private?</p>
        <div class="flex items-center gap-8 mb-6">
            <label class="flex items-center gap-2"><input type="radio" name="visibility" /> Public</label>
            <label class="flex items-center gap-2"><input type="radio" name="visibility" /> Private</label>
        </div>

        <!-- Participation -->
        <label class="block mb-1 text-sm">Participation</label>
        <select
            class="w-full px-3 py-2 mb-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option>(Drop Box)</option>
        </select>

        <!-- Button -->
        <button
            class="px-6 py-3 font-medium text-orange-500 transition border-2 border-orange-500 rounded-full hover:bg-orange-500 hover:text-white">Create
            Now</button>

    </div>

</body>

</html>