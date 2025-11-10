<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Overview</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
  <main class="p-8">
    <div class="flex flex-col gap-y-11">
      <!-- header / hero -->
      <div class="card p-4 flex items-center justify-between overflow-hidden rounded shadow-lg"
        style="background:linear-gradient(90deg,#ff8a00 0%, #ffd1a9 100%);">
        <div class="flex items-center gap-4">
          <div>
            <h2 class="text-3xl font-extrabold text-black">techAdmin</h2>
            <div class="text-sm text-black/90">admin@uep.tec.rjt.ac.lk</div>
          </div>
        </div>

        <div class="flex gap-4 items-center">
          <div class="px-4 py-3 bg-white/80 rounded-lg">
            <div class="text-xs text-gray-700">Registered Users</div>
            <div class="text-2xl font-bold">320</div>
            <div class="text-xs text-gray-600">120 Students • 67 Staff</div>
          </div>

          <div class="px-4 py-3 bg-white/80 rounded-lg hidden md:block">
            <div class="text-xs text-gray-700">Monthly Insights</div>
            <div class="text-xs text-gray-500">12 New Users • 05 Events</div>
            <div class="text-xs text-gray-500">65 Participants • 02 Sponsors</div>

          </div>

          <div class="px-4 py-3 bg-white/80 rounded-lg hidden md:block">
            <div class="text-xs text-gray-700">Annual Insights</div>
            <div class="text-xs text-gray-500">12 New Users • 05 Events</div>
            <div class="text-xs text-gray-500">65 Participants • 02 Sponsors</div>
          </div>
        </div>
      </div>

      <!-- stat cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="card p-6 text-center border rounded shadow-md">
          <div class="tiny-badge inline-block mb-2">Upcoming Events</div>
          <div class="text-6xl font-extrabold mt-2">06</div>
        </div>

        <div class="card p-6 text-center border rounded shadow-md">
          <div class="tiny-badge inline-block mb-2">Ongoing Events</div>
          <div class="text-6xl font-extrabold mt-2">02</div>
        </div>

        <div class="card p-6 text-center border rounded shadow-md">
          <div class="tiny-badge inline-block mb-2">Past Events</div>
          <div class="text-6xl font-extrabold mt-2">24</div>
        </div>
      </div>

      <!-- lower cards -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 border rounded shadow-lg">
        <div class="card p-6 col-span-2">
          <div class="flex gap-6">
            <div class="w-1/2">
              <h4 class="font-semibold">Event of the month</h4>
              <div class="mt-3 bg-gray-50 rounded-lg p-3 shadow-md border">
                <img src="./assets/Event_Images/event_img_placeholder.png" alt="event"
                  class="rounded-md w-full h-36 object-cover">
                <div class="mt-3 text-sm text-gray-600">Entertainment<br /><strong>Kadapatha - Film Reviewing
                    Event</strong>
                  <div class="text-xs text-orange-500">Faculty of Technology</div>
                </div>
                <button class="mt-3 py-2 px-4 bg-orange-500 text-white rounded-md">View More</button>
              </div>
            </div>

            <div class="w-1/2">
              <h4 class="font-semibold">Event of the year</h4>
              <div class="mt-3 bg-gray-50 rounded-lg p-3 shadow-md border">
                <img src="./assets/Event_Images/event_img_placeholder.png" alt="event"
                  class="rounded-md w-full h-36 object-cover">
                <div class="mt-3 text-sm text-gray-600">Entertainment<br /><strong>Kadapatha - Film Reviewing
                    Event</strong>
                  <div class="text-xs text-orange-500">Faculty of Technology</div>
                </div>
                <button class="mt-3 py-2 px-4 bg-orange-500 text-white rounded-md">View More</button>
              </div>
            </div>
          </div>
        </div>

        <div class="card p-6">
          <h4 class="font-semibold text-orange-500">Top Sponsors</h4>
          <table class="w-full mt-4 text-sm">
            <thead>
              <tr class="text-left text-xs text-gray-500">
                <th class="w-12">#</th>
                <th>Name</th>
                <th class="text-right">Profile</th>
              </tr>
            </thead>
            <tbody>
              <tr class="border-t">
                <td class="py-2">01</td>
                <td>Sponsor 1</td>
                <td class="text-right">●</td>
              </tr>
              <tr class="border-t">
                <td class="py-2">02</td>
                <td>Sponsor 2</td>
                <td class="text-right">●</td>
              </tr>
              <tr class="border-t">
                <td class="py-2">03</td>
                <td>Sponsor 3</td>
                <td class="text-right">●</td>
              </tr>
              <tr class="border-t">
                <td class="py-2">04</td>
                <td>Sponsor 4</td>
                <td class="text-right">●</td>
              </tr>
              <tr class="border-t">
                <td class="py-2">05</td>
                <td>Sponsor 5</td>
                <td class="text-right">●</td>
              </tr>
            </tbody>
          </table>
          <div class="text-xs text-gray-400 mt-3">*This ranking based on the amount of fund raised by each sponsor</div>
        </div>
      </div>

</body>

</html>