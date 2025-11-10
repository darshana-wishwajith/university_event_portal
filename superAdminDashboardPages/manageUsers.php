<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Super Admin Dashboard - Manage Users</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#faf9f7] font-sans">

<!-- Filter & Search Bar -->
<section class="flex items-center max-w-4xl mx-auto mt-5 mb-4">
  <!-- Filter Button -->
  <button class="flex items-center gap-2 px-6 h-12 border-2 rounded-md border-orange-500 font-semibold text-[#1a1a1a] bg-white mr-4 hover:bg-orange-50 transition shadow-none">
    <!-- Inline SVG for filter icon -->
    <svg class="w-5 h-5 text-[#232220]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M6 12h12M8 18h8" />
    </svg>
    Filter
  </button>

  <!-- Search Input and Button -->
  <div class="flex-1 flex items-center relative">
    <input
      type="text"
      placeholder="Find Users...."
      class="w-full h-12 border rounded-md border-gray-300 px-5 text-base placeholder-gray-400 outline-none focus:ring-0"
    />
    <button
      class="flex items-center justify-center absolute right-1 top-1 h-10 rounded-md bg-[#f58220] text-white font-semibold px-5 text-base hover:bg-orange-600 transition shadow-none"
      style="width:140px;"
    >
      <svg class="w-5 h-5 text-white mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
        <line x1="21" y1="21" x2="16.65" y2="16.65" stroke="currentColor" stroke-width="2"/>
      </svg>
      Search....
    </button>
  </div>
</section>



  <!-- Table & Pagination -->
  <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md p-6">
    <table class="w-full border-separate border-spacing-y-2">
      <thead>
        <tr class="bg-gray-300">
          <th class="px-2 py-2 font-semibold text-gray-900 text-center text-base rounded-tl-xl text-[0.8rem]">Name</th>
          <th class="px-4 py-3 font-semibold text-gray-900 text-center text-base text-[0.8rem]">Email</th>
          <th class="px-4 py-3 font-semibold text-gray-900 text-center text-base text-[0.8rem]">Type</th>
          <th class="px-4 py-3 font-semibold text-gray-900 text-center text-base text-[0.8rem]">Status</th>
          <th class="px-4 py-3 font-semibold text-gray-900 text-center text-base rounded-tr-xl text-[0.8rem]">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">User 1</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">user1@gmail.com</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">Internal</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <!-- Toggle Switch -->
            <label class="inline-flex items-center cursor-pointer">
              <input type="checkbox" checked class="sr-only peer">
              <div class="w-10 h-6 bg-green-500 rounded-full peer peer-checked:bg-red-500 relative transition-all">
                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:left-5"></div>
              </div>
            </label>
          </td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <button class="show-btn px-4 py-1 border-2 border-orange-500 text-orange-500 rounded-md font-semibold hover:bg-orange-300 transition text-base">Show</button>
          </td>
        </tr>
        <!-- Repeat rows for User 2 - User 5; update info as needed -->
        <tr>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">User 2</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">user2@gmail.com</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">External</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <label class="inline-flex items-center cursor-pointer">
              <input type="checkbox" checked class="sr-only peer">
              <div class="w-10 h-6 bg-green-500 rounded-full peer peer-checked:bg-red-500 relative transition-all">
                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:left-5"></div>
              </div>
            </label>
          </td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <button class="show-btn px-4 py-1 border-2 border-orange-500 text-orange-500 rounded-md font-semibold hover:bg-orange-300 transition text-base">Show</button>
          </td>
        </tr>
        <tr>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">User 3</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">user3@gmail.com</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">External</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <label class="inline-flex items-center cursor-pointer">
              <input type="checkbox" checked class="sr-only peer">
              <div class="w-10 h-6 bg-green-500 rounded-full peer peer-checked:bg-red-500 relative transition-all">
                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:left-5"></div>
              </div>
            </label>
          </td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <button class="show-btn px-4 py-1 border-2 border-orange-500 text-orange-500 rounded-md font-semibold hover:bg-orange-300 transition text-base">Show</button>
          </td>
        </tr>
        <tr>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">User 4</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">user4@gmail.com</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">External</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <label class="inline-flex items-center cursor-pointer">
              <input type="checkbox" checked class="sr-only peer">
              <div class="w-10 h-6 bg-green-500 rounded-full peer peer-checked:bg-red-500 relative transition-all">
                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:left-5"></div>
              </div>
            </label>
          </td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <button class="show-btn px-4 py-1 border-2 border-orange-500 text-orange-500 rounded-md font-semibold hover:bg-orange-300 transition text-base">Show</button>
          </td>
        </tr>
        <tr>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">User 5</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">user5@gmail.com</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center text-base font-medium text-[0.8rem]">External</td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <label class="inline-flex items-center cursor-pointer">
              <input type="checkbox" checked class="sr-only peer">
              <div class="w-10 h-6 bg-green-500 rounded-full peer peer-checked:bg-red-500 relative transition-all">
                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:left-5"></div>
              </div>
            </label>
          </td>
          <td class="bg-white px-4 py-3 rounded-lg shadow text-center">
            <button class="show-btn px-4 py-1 border-2 border-orange-500 text-orange-500 rounded-md font-semibold hover:bg-orange-300 transition text-base">Show</button>
          </td>
        </tr>
        <!-- More users ... -->
      </tbody>
    </table>
    <!-- Pagination -->
    <div class="flex justify-center gap-3 mt-6 mb-2">
      <button class="page-btn px-4 py-1 border-2 border-orange-500 bg-white text-orange-500 rounded-md font-semibold text-base hover:bg-orange-300 transition text-[0.8rem]">Prev</button>
      <button class="page-btn px-4 py-1 border-2 border-orange-500 bg-orange-500 text-white rounded-md font-semibold text-base text-[0.8rem]">1</button>
      <button class="page-btn px-4 py-1 border-2 border-orange-500 bg-white text-orange-500 rounded-md font-semibold text-base hover:bg-orange-300 transition text-[0.8rem]">2</button>
      <button class="page-btn px-4 py-1 border-2 border-orange-500 bg-white text-orange-500 rounded-md font-semibold text-base hover:bg-orange-300 transition text-[0.8rem]">3</button>
      <button class="page-btn px-4 py-1 border-2 border-orange-500 bg-white text-orange-500 rounded-md font-semibold text-base hover:bg-orange-300 transition text-[0.8rem]">Next</button>
    </div>
  </div>

  <!-- Modal -->
  <div id="userModal" class="fixed inset-0 bg-black bg-opacity-40 z-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-xl max-w-lg w-full mx-auto p-8 shadow-lg relative border-2 border-blue-400">
      <!-- Back arrow -->
      <button id="closeModal" class="absolute top-4 left-4 text-gray-600 text-xl font-bold focus:outline-none">&laquo;</button>
      <!-- Banner area -->
      <div class="bg-[#efefef] rounded-lg mb-6 h-24 w-full"></div>
      <!-- User profile -->
      <div class="flex flex-col items-start -mt-14 mb-2 ml-2">
        <div class="w-24 h-24 bg-[#f58220] rounded-full flex items-center justify-center border-4 border-white shadow-md">
          <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14a5 5 0 100-10 5 5 0 000 10z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20H7a5 5 0 0110 0z" />
          </svg>
        </div>
        <div class="font-bold text-lg mt-2">User Name</div>
        <div class="text-gray-700 text-sm">user1@gmail.com</div>
        <div class="flex items-center gap-2 mt-2">
          <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>
          <span class="text-xs px-2 py-1 bg-gray-100 rounded border border-gray-300">Activate</span>
        </div>
      </div>
      <!-- User info grid -->
      <div class="grid grid-cols-3 gap-2 mt-4 text-center text-sm">
        <div>
          <div class="font-semibold">First Seen</div>
          <div class="text-gray-600">Date</div>
        </div>
        <div>
          <div class="font-semibold">Last Seen</div>
          <div class="text-gray-600">Date</div>
        </div>
        <div>
          <div class="font-semibold">User Type</div>
          <div class="text-gray-600">Internal</div>
        </div>
      </div>
      <hr class="my-6">
      <!-- Editable Name -->
      <div class="grid grid-cols-2 gap-6 mb-6 px-2">
        <div>
          <label class="text-sm font-medium mb-2 block">Name</label>
          <input type="text" value="User" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
        </div>
        <div>
          <label class="text-sm font-medium mb-2 block">Name</label>
          <input type="text" value="Name" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
        </div>
      </div>
      <hr class="mb-6">
      <!-- Department -->
      <div class="px-2">
        <label class="text-sm font-medium mb-2 block">Department</label>
        <input type="text" value="Technology" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">
      </div>
    </div>
  </div>

  <script>
    // Show modal when any "Show" button is clicked
    document.querySelectorAll('.show-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.getElementById('userModal').classList.remove('hidden');
      });
    });
    document.getElementById('closeModal').onclick = function() {
      document.getElementById('userModal').classList.add('hidden');
    };
    document.getElementById('userModal').addEventListener('click', function(e) {
      if (e.target === this) {
        document.getElementById('userModal').classList.add('hidden');
      }
    });
  </script>
</body>
</html>
