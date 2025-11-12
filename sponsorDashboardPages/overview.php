<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sponsor Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#f7f7f7] font-sans">

    <!-- Top Banner -->
    <div class="max-w-4xl w-full mx-auto rounded-xl overflow-hidden my-2 shadow">
        <div class="flex items-center p-0 bg-gradient-to-r from-teal-300 to-blue-300 relative h-32">
            <div class="absolute inset-0 z-0 flex items-center justify-center">
                <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=550&q=80" alt="bg"
                    class="object-cover w-full h-32 opacity-80" />
            </div>
            <div class="relative z-10 flex w-full items-center p-7">
                <div class="grow">
                    <div class="text-lg text-gray-700 font-medium mb-2">Good Morning!</div>
                    <div class="text-3xl font-bold text-[#222]">Sponsor1</div>
                    <div class="text-sm text-gray-700 mt-1">Sponsor1.uep@gmail.com</div>
                </div>
                <div class="flex flex-col items-end">
                    <div class="text-2xl font-semibold text-[#222]">Huge Thank
                        <span class="text-lg font-normal text-teal-700">for your contribution</span>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="inline-block text-xl mr-2">💰</span>
                        <span class="inline-block text-xl">❤️</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fund Raised Card & Actions -->
    <div class="flex flex-row items-center justify-between max-w-4xl mx-auto mt-8 mb-3">
        <div class="bg-white rounded-xl shadow-md w-[340px] mx-2 p-7 flex flex-col items-center">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-orange-500 text-base font-semibold">Total Fund Raised by Me</span>
                <span class="bg-orange-100 p-1 rounded-full">
                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7M15 10a3 3 0 0 1-6 0V7a3 3 0 0 1 6 0v3z"></path>
                    </svg>
                </span>
            </div>
            <div class="text-4xl font-bold text-gray-700 mb-2 tracking-wider">Rs. 25,350</div>
        </div>
        <div class="mx-2">
            <span class="inline-flex items-center justify-center bg-orange-100 rounded-full w-10 h-10 text-orange-500 text-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20l9-5-7-2-2-7-7 5v9"></path>
                </svg>
            </span>
        </div>
    </div>

    <!-- Tables Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto mb-10">
        <!-- Top Contributions -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="font-bold text-lg mb-3">Top Contributions</div>
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-orange-100">
                        <th class="py-2 px-2 rounded-tl-xl font-semibold">#</th>
                        <th class="py-2 px-2 font-semibold">Event Name</th>
                        <th class="py-2 px-2 font-semibold">Percentage</th>
                        <th class="py-2 px-2 rounded-tr-xl font-semibold">Amount (Rs)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b hover:bg-orange-50">
                        <td class="py-2 px-2">01</td>
                        <td class="py-2 px-2">Event 1</td>
                        <td class="py-2 px-2">2.5%</td>
                        <td class="py-2 px-2">12,250</td>
                    </tr>
                    <tr class="border-b hover:bg-orange-50">
                        <td class="py-2 px-2">02</td>
                        <td class="py-2 px-2">Event 2</td>
                        <td class="py-2 px-2">2.5%</td>
                        <td class="py-2 px-2">12,250</td>
                    </tr>
                    <tr class="border-b hover:bg-orange-50">
                        <td class="py-2 px-2">03</td>
                        <td class="py-2 px-2">Event 3</td>
                        <td class="py-2 px-2">2.5%</td>
                        <td class="py-2 px-2">12,250</td>
                    </tr>
                    <tr class="border-b hover:bg-orange-50">
                        <td class="py-2 px-2">04</td>
                        <td class="py-2 px-2">Event 4</td>
                        <td class="py-2 px-2">2.5%</td>
                        <td class="py-2 px-2">12,250</td>
                    </tr>
                    <tr class="hover:bg-orange-50">
                        <td class="py-2 px-2">05</td>
                        <td class="py-2 px-2">Event 5</td>
                        <td class="py-2 px-2">2.5%</td>
                        <td class="py-2 px-2">12,250</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Latest Sponsor Requests -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <div class="font-bold text-lg mb-3">Latest Sponsor Requests</div>
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-orange-100">
                        <th class="py-2 px-2 rounded-tl-xl font-semibold">#</th>
                        <th class="py-2 px-2 font-semibold">Event Name</th>
                        <th class="py-2 px-2 font-semibold">Requested Date</th>
                        <th class="py-2 px-2 font-semibold">Status</th>
                        <th class="py-2 px-2 rounded-tr-xl font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b hover:bg-orange-50">
                        <td class="py-2 px-2">01</td>
                        <td class="py-2 px-2">Event 1</td>
                        <td class="py-2 px-2">2025-07-09</td>
                        <td class="py-2 px-2"><span class="bg-orange-200 text-orange-700 rounded px-2 py-1 text-xs font-semibold">Pending</span></td>
                        <td class="py-2 px-2">
                            <button class="border-2 border-orange-400 rounded-lg px-4 py-1 text-orange-500 font-semibold text-xs hover:bg-orange-100 transition">View</button>
                        </td>
                    </tr>
                    <tr class="border-b hover:bg-orange-50">
                        <td class="py-2 px-2">02</td>
                        <td class="py-2 px-2">Event 2</td>
                        <td class="py-2 px-2">2025-07-09</td>
                        <td class="py-2 px-2"><span class="bg-green-100 text-green-700 rounded px-2 py-1 text-xs font-semibold">Approved</span></td>
                        <td class="py-2 px-2">
                            <button class="border-2 border-orange-400 rounded-lg px-4 py-1 text-orange-500 font-semibold text-xs hover:bg-orange-100 transition">View</button>
                        </td>
                    </tr>
                    <tr class="border-b hover:bg-green-50">
                        <td class="py-2 px-2">03</td>
                        <td class="py-2 px-2">Event 3</td>
                        <td class="py-2 px-2">2025-07-09</td>
                        <td class="py-2 px-2"><span class="bg-green-100 text-green-700 rounded px-2 py-1 text-xs font-semibold">Approved</span></td>
                        <td class="py-2 px-2">
                            <button class="border-2 border-orange-400 rounded-lg px-4 py-1 text-orange-500 font-semibold text-xs hover:bg-orange-100 transition">View</button>
                        </td>
                    </tr>
                    <tr class="border-b hover:bg-red-50">
                        <td class="py-2 px-2">04</td>
                        <td class="py-2 px-2">Event 4</td>
                        <td class="py-2 px-2">2025-07-09</td>
                        <td class="py-2 px-2"><span class="bg-red-100 text-red-700 rounded px-2 py-1 text-xs font-semibold">Rejected</span></td>
                        <td class="py-2 px-2">
                            <button class="border-2 border-orange-400 rounded-lg px-4 py-1 text-orange-500 font-semibold text-xs hover:bg-orange-100 transition">View</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-green-50">
                        <td class="py-2 px-2">05</td>
                        <td class="py-2 px-2">Event 5</td>
                        <td class="py-2 px-2">2025-07-09</td>
                        <td class="py-2 px-2"><span class="bg-green-100 text-green-700 rounded px-2 py-1 text-xs font-semibold">Approved</span></td>
                        <td class="py-2 px-2">
                            <button class="border-2 border-orange-400 rounded-lg px-4 py-1 text-orange-500 font-semibold text-xs hover:bg-orange-100 transition">View</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>