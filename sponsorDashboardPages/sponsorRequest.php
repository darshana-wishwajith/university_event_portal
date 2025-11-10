<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event Table Alignment with Modal Popup</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f7f6f3] min-h-screen">
  <div class="max-w-6xl mx-auto mt-8">
    <table class="w-full border-separate border-spacing-y-4">
      <thead>
        <tr class="bg-[#eaeaea] rounded-lg">
          <th class="px-4 py-4 text-left font-semibold text-lg text-[#232220] rounded-tl-lg">Event Name</th>
          <th class="px-4 py-4 text-left font-semibold text-lg text-[#232220]">Sponsor</th>
          <th class="px-4 py-4 text-left font-semibold text-lg text-[#232220]">Budget</th>
          <th class="px-4 py-4 text-left font-semibold text-lg text-[#232220]">Date</th>
          <th class="px-4 py-4 text-left font-semibold text-lg text-[#232220]">Status</th>
          <th class="px-4 py-4 text-left font-semibold text-lg text-[#232220] rounded-tr-lg">More</th>
        </tr>
      </thead>
      <tbody>
        <!-- Repeat rows as needed -->
        <tr class="bg-white rounded-lg shadow border border-[#ebebeb]">
          <td class="px-4 py-4 font-medium text-[#232220]">Event 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Sponsor 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Budget</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Date</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Approved</td>
          <td class="px-4 py-4 flex justify-normal">
            <button onclick="openModal()" class="px-5 py-1 border-2 border-[#f58220] rounded-lg text-[#f58220] font-semibold hover:bg-[#f58220] hover:text-white transition">View</button>
          </td>
        </tr>
        <tr class="bg-white rounded-lg shadow border border-[#ebebeb]">
          <td class="px-4 py-4 font-medium text-[#232220]">Event 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Sponsor 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Budget</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Date</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Approved</td>
          <td class="px-4 py-4 flex justify-normal">
            <button onclick="openModal()" class="px-5 py-1 border-2 border-[#f58220] rounded-lg text-[#f58220] font-semibold hover:bg-[#f58220] hover:text-white transition">View</button>
          </td>
        </tr>
        <tr class="bg-white rounded-lg shadow border border-[#ebebeb]">
          <td class="px-4 py-4 font-medium text-[#232220]">Event 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Sponsor 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Budget</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Date</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Approved</td>
          <td class="px-4 py-4 flex justify-normal">
            <button onclick="openModal()" class="px-5 py-1 border-2 border-[#f58220] rounded-lg text-[#f58220] font-semibold hover:bg-[#f58220] hover:text-white transition">View</button>
          </td>
        </tr>
        <tr class="bg-white rounded-lg shadow border border-[#ebebeb]">
          <td class="px-4 py-4 font-medium text-[#232220]">Event 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Sponsor 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Budget</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Date</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Approved</td>
          <td class="px-4 py-4 flex justify-normal">
            <button onclick="openModal()" class="px-5 py-1 border-2 border-[#f58220] rounded-lg text-[#f58220] font-semibold hover:bg-[#f58220] hover:text-white transition">View</button>
          </td>
        </tr>
        <tr class="bg-white rounded-lg shadow border border-[#ebebeb]">
          <td class="px-4 py-4 font-medium text-[#232220]">Event 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Sponsor 1</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Budget</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Date</td>
          <td class="px-4 py-4 font-medium text-[#232220]">Approved</td>
          <td class="px-4 py-4 flex justify-normal">
            <button onclick="openModal()" class="px-5 py-1 border-2 border-[#f58220] rounded-lg text-[#f58220] font-semibold hover:bg-[#f58220] hover:text-white transition">View</button>
          </td>
        </tr>
        
      </tbody>
    </table>
  </div>
  <div class="flex justify-center gap-2 mt-7 mb-3">
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">Prev</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-white bg-[#f58220] rounded-lg text-xs font-medium">1</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">2</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">3</button>
            <button class="px-4 py-1 border-2 border-[#f58220] text-[#f58220] rounded-lg text-xs font-medium hover:bg-[#f58220] hover:text-white transition">Next</button>
        </div>

  <!-- Modal Popup -->
  <div id="modalSponsor" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
    <div class="relative bg-white rounded-xl shadow-2xl max-w-sm w-full mx-4 border-4 border-blue-200">
      <div class="p-3 pb-0">
        <!-- Close button could be added here if needed -->
        <div class="w-full h-16 rounded-t-xl bg-gray-200 mb-[-35px]"></div>
        <div class="bg-[#f58220] rounded-full w-20 h-20 flex items-center justify-center -mt-10 shadow-md mx-auto">
          <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 17a4 4 0 0 0-8 0"/>
          </svg>
        </div>
      </div>
      <div class="text-center mt-2 mb-2">
        <div class="font-semibold text-base mt-2">Sponsor Name</div>
        <div class="font-bold text-xl mt-2">Event Name</div>
      </div>
      <div class="px-6">
        <div class="text-xs text-gray-700 mt-4 mb-6 text-left border-b pb-3">Posted Date</div>
      </div>
      <div class="flex justify-center gap-5 mt-3 mb-5">
        <button class="px-5 py-2 bg-green-500 text-white rounded-lg font-semibold hover:bg-green-600 transition">Approve Sponsor</button>
        <button class="px-5 py-2 bg-red-500 text-white rounded-lg font-semibold hover:bg-red-600 transition">Reject Sponsor</button>
      </div>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('modalSponsor').classList.remove('hidden');
      document.getElementById('modalSponsor').classList.add('flex');
    }
    function closeModal() {
      document.getElementById('modalSponsor').classList.add('hidden');
      document.getElementById('modalSponsor').classList.remove('flex');
    }
    // Optional: Add a close button to modal, call closeModal() when used
    // Or allow clicking the overlay to close:
    document.getElementById('modalSponsor').addEventListener('click', function(e) {
      if (e.target === this) closeModal();
    });
  </script>
</body>
</html>
