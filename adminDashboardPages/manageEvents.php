<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Events Table</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="bg-[#fafafa] text-gray-700">

    <div class="max-w-6xl mx-auto">

        <!-- Search & Filters -->
        <div class="flex flex-wrap items-center gap-4 mb-6">
            <input id="searchInput" type="text" placeholder="Search event name..."
                class="px-4 py-2 border border-gray-700 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-orange-400; focus:border-white" />

            <select id="statusFilter"
                class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-400">
                <option value="">All Status</option>
                <option value="Approved">Approved</option>
                <option value="Pending">Pending</option>
                <option value="Rejected">Rejected</option>
            </select>
        </div>

        <!-- Table Header -->
        <div class="grid grid-cols-6 px-6 py-3 text-sm font-semibold text-gray-700 bg-gray-200 rounded-t-lg">
            <div>Event Name</div>
            <div>Author</div>
            <div>Shared with</div>
            <div>Date</div>
            <div>Status</div>
            <div class="text-right">More</div>
        </div>

        <!-- Table Rows Container -->
        <div id="tableBody" class="mt-2 space-y-3"></div>

        <!-- Pagination -->
        <div class="flex items-center justify-center gap-3 mt-6 text-sm" id="pagination"></div>
    </div>

    <!-- Event Details -->
    <div id="modal" class="fixed inset-0 items-center justify-center hidden bg-black/40">
        <div class="bg-white rounded-lg p-6 w-[420px] shadow-lg">
            <h2 class="mb-3 text-lg font-semibold">Event Details</h2>
            <p id="modalContent" class="text-sm text-gray-600"></p>
            <div class="mt-5 text-right">
                <button onclick="closeModal()"
                    class="px-4 py-2 text-white bg-orange-500 rounded-lg hover:bg-orange-600">Close</button>
            </div>
        </div>
    </div>

    <script>
        // Sample Data
        const data = Array.from({ length: 50 }, (_, i) => ({
            name: `Event ${i + 1}`,
            author: `User ${((i % 5) + 1)}`,
            shared: 'Department',
            date: '2025-01-01',
            status: ['Approved', 'Pending', 'Rejected'][i % 3]
        }));

        const rowsPerPage = 7;
        let currentPage = 1;

        function renderTable() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const statusValue = document.getElementById('statusFilter').value;

            let filtered = data.filter(item =>
                item.name.toLowerCase().includes(searchValue) &&
                (statusValue ? item.status === statusValue : true)
            );

            const start = (currentPage - 1) * rowsPerPage;
            const paginated = filtered.slice(start, start + rowsPerPage);

            const tableBody = document.getElementById('tableBody');
            tableBody.innerHTML = '';

            paginated.forEach(item => {
                let statusColor = item.status === 'Approved' ? 'text-green-600' : item.status === 'Pending' ? 'text-yellow-600' : 'text-red-600';

                tableBody.innerHTML += `
      <div class="grid items-center grid-cols-6 px-6 py-3 text-sm transition bg-white border border-gray-100 rounded-lg shadow-sm hover:shadow-md">
        <div>${item.name}</div>
        <div>${item.author}</div>
        <div>${item.shared}</div>
        <div>${item.date}</div>
        <div class="font-medium ${statusColor}">${item.status}</div>
        <div class="text-right">
          <button onclick="openModal('${item.name}', '${item.status}')" class="px-4 py-1 text-orange-500 transition border border-orange-500 rounded-lg hover:bg-orange-500 hover:text-white">View</button>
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
                pagination.innerHTML += `<button onclick="changePage(${currentPage - 1})" class="px-4 py-2 text-orange-500 border border-orange-400 rounded-lg">Prev</button>`;
            } else {
                pagination.innerHTML += `<button class="px-4 py-2 text-gray-500 border border-gray-400 rounded-lg">Prev</button>`;
            }


            for (let i = 1; i <= totalPages; i++) {
                pagination.innerHTML += `<button onclick="changePage(${i})" class="px-3 py-1 ${i === currentPage ? 'bg-orange-500 text-white' : 'border border-orange-400 text-orange-500'} rounded-lg">${i}</button>`;
            }

            if (totalPages == currentPage) {
                pagination.innerHTML += `<button class="px-4 py-2 text-gray-500 border border-gray-400 rounded-lg">Next</button>`;
            } else {
                pagination.innerHTML += `<button onclick="changePage(${currentPage + 1})" class="px-4 py-2 text-orange-500 border border-orange-400 rounded-lg">Next</button>`;
            }

        }

        function changePage(num) {
            currentPage = num;
            renderTable();
        }

        function openModal(name, status) {
            document.getElementById('modalContent').innerText = `${name} is currently ${status}.`;
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('modal').classList.add('flex');
        }
        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
            document.getElementById('modal').classList.remove('flex');
        }

        document.getElementById('searchInput').addEventListener('input', renderTable);
        document.getElementById('statusFilter').addEventListener('change', renderTable);

        renderTable();
    </script>

</body>

</html>