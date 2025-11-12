<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Participants</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Custom Tailwind configuration to handle custom colors and the `active` state for page buttons
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-orange': '#f58220', // Main accent color
                        'primary-dark': '#212121', // Main text color
                        'primary-text': '#444', // Filter button text color
                        'light-bg': '#f8f8f7', // Body background
                        'header-bg': '#eeeae4', // Table header background
                        'hover-bg': '#fbf1e6', // Filter button hover background
                        'row-hover-bg': '#fff8f2', // Table row hover background
                        'red-base': '#de0606', // Status switch off
                        'green-base': '#18c943', // Status switch on
                        'green-light': '#e8fff1', // Modal activate button background
                    },
                    boxShadow: {
                        'orange-sm': '0 1px 3px #f582201a',
                        'orange-md': '0 2px 10px #f5822025',
                        'modal': '0 8px 24px rgba(0, 0, 0, 0.17)',
                    },
                },
            },
        }
    </script>

    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 42px;
            height: 25px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #de0606;
            /* Tailwind: bg-red-base */
            border-radius: 30px;
            /* Tailwind: rounded-full */
            transition: background 0.2s;
            /* Tailwind: transition-colors duration-200 */
        }

        .switch input:checked+.slider {
            background-color: #18c943;
            /* Tailwind: bg-green-base */
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 19px;
            width: 19px;
            left: 3px;
            bottom: 3px;
            background-color: #ffffff;
            /* Tailwind: bg-white */
            border-radius: 50%;
            /* Tailwind: rounded-full */
            transition: transform 0.3s;
            /* Tailwind: transition-transform duration-300 */
        }

        .switch input:checked+.slider:before {
            transform: translateX(17px);
        }
    </style>
</head>

<body class="min-h-screen m-0 p-0 font-['Segoe_UI',_Arial,_sans-serif] bg-light-bg text-base">

    <div class="top-bar flex items-center justify-start gap-6 mx-auto mt-8 mb-5 w-[85vw] max-w-[1000px]">
        <button
            class="filter-btn border-2 border-orange-400 bg-white text-primary-text font-semibold py-2.5 px-6 rounded-[10px] text-[0.8rem] flex gap-[7px] items-center transition-all duration-200 cursor-pointer shadow-none hover:bg-hover-bg hover:shadow-orange-sm active:bg-hover-bg active:shadow-orange-sm">
            <svg class="w-5 h-5 text-primary-orange" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M6 12h12M8 18h8" />
            </svg>
            Filter
        </button>
        <div class="search-bar flex-1 flex justify-center items-center gap-2">
            <input
                class="search-input w-[380px] h-[3em] rounded-md border border-orange-400 text-[0.8rem] pl-[18px] bg-white outline-none mr-[0.3em] text-primary-dark"
                type="text" placeholder="Find Users...." />
            <button
                class="search-btn bg-orange-400 text-white text-[0.8rem] font-bold py-2.5 px-4 border-none rounded-md cursor-pointer flex items-center gap-2 shadow-none transition-colors duration-150 hover:bg-[#f07706] active:bg-[#f07706]">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" stroke="currentColor" stroke-width="2" />
                </svg>Search...</button>
        </div>
    </div>
    <div class="table-container bg-gray-0 rounded-xl w-[85vw] max-w-[1000px] mx-auto mb-8 shadow">
        <table class="w-full border-separate border-spacing-0 [&>tbody>tr]:my-5">
            <thead>
                <tr class="bg-header-bg text-[0.8rem]">
                    <th class="text-left font-bold p-4 pl-5">Name</th>
                    <th class="text-left font-bold p-4 pl-5">Email</th>
                    <th class="text-left font-bold p-4 pl-5">Type</th>
                    <th class="text-left font-bold p-4 pl-5">Status</th>
                    <th class="text-left font-bold p-4 pl-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr
                    class="bg-white rounded-[18px] shadow-none transition-all duration-150 text-[0.8rem] hover:shadow-orange-md hover:bg-row-hover-bg hover:z-10">
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User 1</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User1@gmail.com</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        Internal</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg text-center">
                        <button
                            class="show-btn border-2 border-orange-400 bg-white text-primary-orange font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-gray-300">Show</button>
                    </td>
                </tr>
                <tr
                    class="bg-white rounded-[18px] shadow-none transition-all duration-150 text-[0.8rem] hover:shadow-orange-md hover:bg-row-hover-bg hover:z-10">
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User 2</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User2@gmail.com</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        External</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg text-center">
                        <button
                            class="show-btn border-2 border-orange-400 bg-white text-primary-orange font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-gray-300">Show</button>
                    </td>
                </tr>
                <tr
                    class="bg-white rounded-[18px] shadow-none transition-all duration-150 text-[0.8rem] hover:shadow-orange-md hover:bg-row-hover-bg hover:z-10">
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User 3</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User3@gmail.com</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        Internal</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg text-center">
                        <button
                            class="show-btn border-2 border-orange-400 bg-white text-primary-orange font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-gray-300">Show</button>
                    </td>
                </tr>
                <tr
                    class="bg-white rounded-[18px] shadow-none transition-all duration-150 text-[0.8rem] hover:shadow-orange-md hover:bg-row-hover-bg hover:z-10">
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User 4</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User4@gmail.com</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        External</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg text-center">
                        <button
                            class="show-btn border-2 border-orange-400 bg-white text-primary-orange font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-gray-300">Show</button>
                    </td>
                </tr>
                <tr
                    class="bg-white rounded-[18px] shadow-none transition-all duration-150 text-[0.8rem] hover:shadow-orange-md hover:bg-row-hover-bg hover:z-10">
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User 5</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User5@gmail.com</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        Internal</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg text-center">
                        <button
                            class="show-btn border-2 border-orange-400 bg-white text-primary-orange font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-gray-300">Show</button>
                    </td>
                </tr>
                <tr
                    class="bg-white rounded-[18px] shadow-none transition-all duration-150 text-[0.8rem] hover:shadow-orange-md hover:bg-row-hover-bg hover:z-10">
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User 6</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        User6@gmail.com</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        External</td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg">
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider"></span>
                        </label>
                    </td>
                    <td
                        class="p-4 pl-5 text-left font-normal text-[#292929] bg-white align-middle rounded-lg first:rounded-l-lg last:rounded-r-lg text-center">
                        <button
                            class="show-btn border-2 border-orange-400 bg-white text-primary-orange font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-gray-300">Show</button>
                    </td>
                </tr>
                
            
            </tbody>
        </table>
        <div class="pagination flex gap-3 justify-center items-center mt-8 mb-8 text-[0.8rem]">
            <button
                class="page-btn border-2 border-orange-400 bg-white text-primary-orange font-semibold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-white">Prev</button>
            <button
                class="page-btn border-2 border-orange-400 bg-orange-500 text-white font-bold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-white active">1</button>
            <button
                class="page-btn border-2 border-orange-400 bg-white text-primary-orange font-semibold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-white">2</button>
            <button
                class="page-btn border-2 border-orange-400 bg-white text-primary-orange font-semibold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-white">3</button>
            <button
                class="page-btn border-2 border-orange-400 bg-white text-primary-orange font-semibold rounded-lg py-1.5 px-5 text-[0.8rem] cursor-pointer transition-all duration-150 shadow-none hover:bg-orange-400 hover:text-white active:bg-orange-500 active:text-white">Next</button>
        </div>
    </div>
    <div id="userProfileModal"
        class="modal-overlay fixed top-0 left-0 w-screen h-screen bg-black/20 flex items-center justify-center z-[2000]"
        style="display:none;">
        <div
            class="modal-content bg-white rounded-2xl w-[350px] h-[350px] max-w-[90vw] p-6 shadow-modal relative text-base">
            <span class="close-btn absolute top-3.5 right-5 text-2xl text-gray-500 cursor-pointer"
                id="closeModal">&times;</span>
            <div class="profile-header flex items-center gap-4 mb-4">
                <div class="profile-img w-[58px] h-[58px] rounded-full bg-[#fcf0e4] flex items-center justify-center">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="24" fill="#f58220" />
                        <path d="M24 26c4.4 0 8 3.6 8 8v2H16v-2c0-4.4 3.6-8 8-8zm0-4a4 4 0 110-8 4 4 0 010 8z"
                            fill="#fff" />
                    </svg>
                </div>
                <div>
                    <div class="profile-name font-bold text-lg">User Name</div>
                    <div class="profile-email text-sm text-gray-500 my-[2px]">user1@gmail.com</div>
                    <button
                        class="activate-btn bg-green-light text-[#16b818] border-none rounded-lg font-semibold text-[0.85rem] py-[2px] px-3 mt-1 outline-none">Activate</button>
                </div>
            </div>
            <div class="profile-info flex justify-between mb-4">
                <div class="text-center">
                    <div class="label text-gray-600 text-[0.82rem] mb-[2px]">First Seen</div>
                    <div class="value font-semibold text-[0.92rem]">2025.06.16</div>
                </div>
                <div class="text-center">
                    <div class="label text-gray-600 text-[0.82rem] mb-[2px]">Last Seen</div>
                    <div class="value font-semibold text-[0.92rem]">2025.07.16</div>
                </div>
                <div class="text-center">
                    <div class="label text-gray-600 text-[0.82rem] mb-[2px]">User Type</div>
                    <div class="value font-semibold text-[0.92rem]">Internal</div>
                </div>
            </div>
            <div class="edit-fields mt-3 text-base flex flex-col gap-1">
                <label class="flex items-center gap-2 text-[#4e4e4e]">Name
                    <input type="text" value="User"
                        class="border border-gray-300 bg-[#fbfbfb] rounded-md p-1 px-2 text-sm ml-1 w-[120px] mr-[5px]">
                    <input type="text" value=""
                        class="border border-gray-300 bg-[#fbfbfb] rounded-md p-1 px-2 text-sm ml-1 w-[120px] mr-[5px]">
                </label>
            </div>
            <div class="edit-fields mt-3 text-base flex flex-col gap-1">
                <label class="flex items-center gap-2 text-[#4e4e4e]">Department
                    <input type="text" value="Technology"
                        class="border border-gray-300 bg-[#fbfbfb] rounded-md p-1 px-2 text-sm ml-1 w-[120px]">
                </label>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.show-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('userProfileModal').style.display = 'flex';
            });
        });
        document.getElementById('closeModal').onclick = function () {
            document.getElementById('userProfileModal').style.display = 'none';
        };
        // Optional: close modal when clicking outside the modal-content
        document.getElementById('userProfileModal').addEventListener('click', function (e) {
            if (e.target === this) this.style.display = 'none';
        });
    </script>

</body>

</html>