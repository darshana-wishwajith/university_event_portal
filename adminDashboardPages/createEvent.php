<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Event Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: Inter, sans-serif;
        }
    </style>
</head>

<body class="bg-[#fafafa] p-10 text-gray-700">

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-200">

        <h2 class="text-2xl font-semibold mb-6">Create Event</h2>

        <!-- Event Name -->
        <label class="block text-sm mb-1">Event Name</label>
        <input type="text"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mb-5 focus:outline-none focus:ring-2 focus:ring-orange-400" />

        <!-- Event Type -->
        <label class="block text-sm mb-1">Event Type</label>
        <select
            class="w-full border border-gray-300 rounded-md px-3 py-2 mb-5 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option>(Drop Box)</option>
        </select>

        <!-- Description -->
        <label class="block text-sm mb-1">Description (Optional)</label>
        <textarea
            class="w-full border border-gray-300 rounded-md px-3 py-2 h-32 mb-8 focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>

        <!-- Location -->
        <h3 class="font-medium text-base mb-2">Location :</n>
        </h3>

        <label class="block text-sm mb-1">Location Name</label>
        <input type="text"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-orange-400" />

        <label class="block text-sm mb-1">Location Address</label>
        <input type="text"
            class="w-full border border-gray-300 rounded-md px-3 py-2 mb-8 focus:outline-none focus:ring-2 focus:ring-orange-400" />

        <!-- Date and Time -->
        <h3 class="font-medium text-base mb-2">Date/Time :</h3>

        <div class="grid grid-cols-2 gap-6 mb-2">
            <div>
                <label class="block text-sm mb-1">Date Start</label>
                <input type="date"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400" />
            </div>
            <div>
                <label class="block text-sm mb-1">Time Start</label>
                <input type="time"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-400" />
            </div>
        </div>

        <button class="text-sm text-orange-500 hover:underline mb-8">+ Add End Date/Time</button>

        <!-- Other Setup -->
        <h3 class="font-medium text-base mb-3">Other Setup :</h3>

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
        <label class="block text-sm mb-1">Participation</label>
        <select
            class="w-full border border-gray-300 rounded-md px-3 py-2 mb-10 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option>(Drop Box)</option>
        </select>

        <!-- Button -->
        <button
            class="px-6 py-3 border-2 border-orange-500 text-orange-500 font-medium rounded-full hover:bg-orange-500 hover:text-white transition">Create
            Now</button>

    </div>

</body>

</html>