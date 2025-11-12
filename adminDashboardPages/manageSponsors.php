<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Events Table</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#fafafa] p-8 text-gray-700">

    <div class="max-w-6xl mx-auto">

        <!-- Search -->
        <div class="flex flex-wrap gap-4 mb-6 items-center">
            <input id="searchInput" type="text" placeholder="Search event name..."
                class="px-4 py-2 border border-gray-700 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-white" />
        </div>

        <!-- Table Header -->
        <div class="grid grid-cols-5 bg-gray-200 rounded-t-lg px-6 py-3 text-sm font-semibold text-gray-700">
            <div>Sponser Name</div>
            <div>Event</div>
            <div>Shared with</div>
            <div>Date</div>
            <div class="text-right">More</div>
        </div>

        <!-- Table Rows Container -->
        <div id="tableBody" class="space-y-3 mt-2"></div>

        <!-- Pagination -->
        <div class="flex justify-center items-center gap-3 mt-6 text-sm" id="pagination"></div>
    </div>

    <!-- Event Details Modal -->
    <div id="modal" class="fixed inset-0 bg-black/40 hidden items-center justify-center">
        <div class="bg-white rounded-lg p-6 w-[420px] shadow-lg">
            <h2 class="text-lg font-semibold mb-3">Event Details</h2>
            <p id="modalContent" class="text-sm text-gray-600"></p>
            <div class="text-right mt-5">
                <button onclick="closeModal()"
                    class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600">Close</button>
            </div>
        </div>
    </div>

    <script>
        // Sample Data without status
        const data = Array.from({ length: 8 }, (_, i) => ({
            name: `Sponsor ${i + 1}`,
            event: `Event ${((i % 5) + 1)}`,
            shared: 'Department',
            date: '2025-01-01'
        }));

        const rowsPerPage = 9;
        let currentPage = 1;

        function renderTable() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();

            let filtered = data.filter(item =>
                item.name.toLowerCase().includes(searchValue)
            );

            const start = (currentPage - 1) * rowsPerPage;
            const paginated = filtered.slice(start, start + rowsPerPage);

            const tableBody = document.getElementById('tableBody');
            tableBody.innerHTML = '';

            paginated.forEach(item => {
                tableBody.innerHTML += `
      <div class="rounded-lg bg-white shadow-sm border border-gray-100 px-6 py-3 grid grid-cols-5 items-center text-sm hover:shadow-md transition">
        <div>${item.name}</div>
        <div>${item.event}</div>
        <div>${item.shared}</div>
        <div>${item.date}</div>
        <div class="text-right">
          <button onclick="openModal('${item.name}')" class="px-4 py-1 border border-orange-500 text-orange-500 rounded-lg hover:bg-orange-500 hover:text-white transition">View</button>
        </div>
      </div>`;
            });

            renderPagination(filtered.length);
        }

        function renderPagination(total) {
            const totalPages = Math.ceil(total / rowsPerPage);
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = '';

            if (currentPage > 1) {
                pagination.innerHTML += `<button onclick="changePage(${currentPage - 1})" class="px-4 py-2 border border-orange-400 text-orange-500 rounded-lg">Prev</button>`;
            } else {
                pagination.innerHTML += `<button class="px-4 py-2 border border-gray-400 text-gray-500 rounded-lg">Prev</button>`;
            }

            for (let i = 1; i <= totalPages; i++) {
                pagination.innerHTML += `<button onclick="changePage(${i})" class="px-3 py-1 ${i === currentPage ? 'bg-orange-500 text-white' : 'border border-orange-400 text-orange-500'} rounded-lg">${i}</button>`;
            }

            if (currentPage < totalPages) {
                pagination.innerHTML += `<button onclick="changePage(${currentPage + 1})" class="px-4 py-2 border border-orange-400 text-orange-500 rounded-lg">Next</button>`;
            } else {
                pagination.innerHTML += `<button class="px-4 py-2 border border-gray-400 text-gray-500 rounded-lg">Next</button>`;
            }
        }

        function changePage(num) {
            currentPage = num;
            renderTable();
        }

        function openModal(name) {
            document.getElementById('modalContent').innerText = `Event: ${name}`;
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('modal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
            document.getElementById('modal').classList.remove('flex');
        }

        document.getElementById('searchInput').addEventListener('input', () => { currentPage = 1; renderTable(); });

        renderTable();
    </script>

</body>

</html>