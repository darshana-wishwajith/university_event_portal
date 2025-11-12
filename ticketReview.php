<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Event Ticket Download</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            font-size: 1rem;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-gray-100 font-sans" style="font-size:1rem;">
    <div class="flex flex-1 items-center justify-center min-h-screen">
        <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-xl flex flex-col items-center">
            <!-- Ticket (Sample Design) -->
            <div id="ticket-area" class="bg-gradient-to-r from-orange-100 to-white shadow-lg rounded-md 
                flex items-center justify-center mb-6 px-4 py-6 w-full"
                style="min-height:180px;">
                <!-- Left section -->
                <div class="flex-1 flex flex-col justify-between pr-4">
                    <div>
                        <span class="inline-block font-bold text-black text-lg mb-2">EVENT NAME!</span>
                        <div class="text-gray-700">Presented By,</div>
                        <div class="mt-4 text-gray-500">Content</div>
                    </div>
                    <div class="mt-4 flex justify-between text-gray-800 text-xs">
                        <div>RS. PRICE: 100/-</div>
                        <div>Location!</div>
                        <div>12.12.2025 <span class="ml-1"> 2PM-5PM</span></div>
                    </div>
                </div>
                <!-- QR section -->
                <div class="flex flex-col items-center pl-6 border-l border-gray-300">
                    <div class="text-gray-700 text-xs mb-2">Ticket scanning location!</div>
                    <!-- Replace src with your QR code image or dynamic generation -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=EVENT-TICKET"
                        alt="QR Code" class="bg-white rounded h-20 w-20 mb-2 shadow" />
                    <span class="text-gray-600 text-xs">TICKET NUMBER!</span>
                </div>
            </div>
            <!-- Download Button -->
            <button id="download-btn"
                class="border-2 border-orange-500 text-orange-500 rounded-lg px-8 py-2 font-semibold text-center transition hover:bg-orange-500 hover:text-white flex items-center justify-center w-full">
                Download
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                </svg>
            </button>
        </div>
    </div>
    <script>
        // Download ticket as image
        document.getElementById('download-btn').onclick = function() {
            // Simple download logic: take screenshot using 'html2canvas'
            // Requires html2canvas library if true image download is needed
            alert('Download feature coming soon!');
        };
    </script>
</body>

</html>