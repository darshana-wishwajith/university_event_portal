<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Manage Feedbacks</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>
<body class="bg-[#f7f6f3] font-sans">
    <div class="max-w-4xl mx-auto mt-4 mb-6">
        <table class="w-full overflow-hidden bg-white rounded-xl">
            <thead>
                <tr class="bg-[#dfdfdc]">
                    <th class="px-4 py-3 font-semibold text-[#35332f] text-xs text-left">Event Name</th>
                    <th class="px-4 py-3 font-semibold text-[#35332f] text-xs text-left">Author</th>
                    <th class="px-4 py-3 font-semibold text-[#35332f] text-xs text-left">Shared with</th>
                    <th class="px-4 py-3 font-semibold text-[#35332f] text-xs text-left">Date</th>
                    <th class="px-4 py-3 font-semibold text-[#35332f] text-xs text-left">Status</th>
                    <th class="px-4 py-3 font-semibold text-[#35332f] text-xs text-left">More</th>
                </tr>
            </thead>
            <tbody>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 1</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 1</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 2</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 2</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 3</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 3</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 4</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 4</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 5</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 5</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 6</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 6</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 7</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 7</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <tr class="transition bg-white hover:shadow-lg">
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Event 8</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">User 8</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Department</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Date</td>
                    <td class="px-4 py-3 text-[#232220] text-xs font-semibold border-b border-[#efefef]">Approved</td>
                    <td class="px-4 py-3 border-b border-[#efefef]">
                        <button class="view-btn px-4 py-1 border-2 border-[#f58220] bg-white text-black rounded-lg font-semibold text-xs hover:bg-[#f58220] hover:text-white transition">View</button>
                    </td>
                </tr>
                <!-- Add more rows as needed, or dynamically generate them -->
            </tbody>
        </table>
        <div class="flex justify-center gap-2 mb-3 mt-7">
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">Prev</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-white bg-[#f58220] rounded-lg text-xs font-medium">1</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">2</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">3</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">Next</button>
        </div>
    </div>

    <!-- Modal -->
    <div id="feedbackModal" class="fixed inset-0 z-50 items-center justify-center hidden bg-black bg-opacity-40">
        <div class="relative w-full max-w-md mx-auto bg-white shadow-lg rounded-xl p-7">
            <!-- Close/Back Button -->
            <button id="closeModal" class="absolute text-xl font-bold text-gray-600 top-4 left-4 focus:outline-none">&laquo;</button>
            <!-- Banner -->
            <div class="bg-[#dfdfdc] rounded-t-lg h-28 mb-10 w-full"></div>
            <!-- Profile Section -->
            <div class="flex flex-col items-center mb-3 -mt-12">
                <div class="w-24 h-24 bg-[#f58220] rounded-full flex items-center justify-center border-4 border-white shadow-md">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14a5 5 0 100-10 5 5 0 000 10z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20H7a5 5 0 0110 0z" />
                    </svg>
                </div>
                <div class="mt-3 text-lg font-semibold">User Name</div>
            </div>
            <!-- Event Name -->
            <div class="mb-5 text-2xl font-bold text-center">Event Name</div>
            <!-- Feedback -->
            <textarea class="w-full p-3 mb-4 text-sm border-2 border-blue-400 rounded-lg resize-none" placeholder="User Feedback" readonly>User left their feedback here...</textarea>
            <!-- Date -->
            <div class="text-xs text-[#333] mb-1">Date</div>
            <hr class="mb-6">
            <!-- Action Buttons -->
            <div class="flex justify-center gap-8">
                <button class="px-6 py-2 rounded-lg bg-[#4caf50] text-white font-semibold hover:bg-green-700 transition">Approve Feedback</button>
                <button class="px-6 py-2 rounded-lg bg-[#f44336] text-white font-semibold hover:bg-red-700 transition">Reject Feedback</button>
            </div>
        </div>
    </div>

    <script>
      // Show modal on any "View" button click
      document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', function() {
          document.getElementById('feedbackModal').classList.remove('hidden');
        });
      });
      // Hide modal on close button or background
      document.getElementById('closeModal').onclick = function() {
        document.getElementById('feedbackModal').classList.add('hidden');
      };
      document.getElementById('feedbackModal').addEventListener('click', function(e) {
        if (e.target === this) {
          document.getElementById('feedbackModal').classList.add('hidden');
        }
      });
    </script>
</body>
</html>
