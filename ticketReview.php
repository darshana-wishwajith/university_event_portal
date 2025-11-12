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

<body class="flex flex-col min-h-screen font-sans bg-gray-100" style="font-size:1rem;">
    <?php session_start(); 
    ?>
    <div class="flex flex-col items-center justify-center flex-1 min-h-screen">
        <div class="flex flex-col items-center w-full max-w-xl p-8 bg-white shadow-lg rounded-xl">
            <!-- Ticket -->
            <div id="ticket-area" class="flex items-center justify-center w-full px-4 py-6 mb-6 rounded-md shadow-lg bg-gradient-to-r from-orange-100 to-white"
                style="min-height:180px;">
                <!-- Left section -->
                <div class="flex flex-col justify-between flex-1 pr-4">
                    <div>
                        <span class="inline-block mb-2 text-lg font-bold text-black"><?php echo $_SESSION['event_details']['event_name']; ?></span>
                        <div class="text-gray-700">Presented By,
                            <span class="font-semibold text-gray-900"><?php echo $_SESSION['event_details']['event_venue']; ?></span>
                        </div>
                        <div class="mt-4 text-gray-500">Content: <?php echo $_SESSION['event_details']['event_description']; ?></div>
                    </div>
                    <div class="flex justify-between mt-4 text-xs text-gray-800">
                        <div>RS. PRICE: 100/-</div>
                        <div><?php echo $_SESSION['event_details']['event_venue']; ?></div>
                        <div>12.12.2025 <span class="ml-1"> 2PM-5PM</span></div>
                    </div>
                </div>
                <!-- QR section -->
                <div class="flex flex-col items-center pl-6 border-l border-gray-300">
                    <div class="mb-2 text-xs text-gray-700">Ticket scanning location!</div>
                    <!-- Replace src with your QR code image or dynamic generation -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=EVENT-TICKET"
                        alt="QR Code" class="w-20 h-20 mb-2 bg-white rounded shadow" />
                    <span class="text-xs text-gray-600">TICKET NUMBER!</span>
                </div>
            </div>
            <!-- Download Button -->
            <button id="download-btn"
                class="flex items-center justify-center w-full px-8 py-2 font-semibold text-center text-orange-500 transition border-2 border-orange-500 rounded-lg hover:bg-orange-500 hover:text-white" onclick="downloadTKT();">
                Download
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                </svg>
            </button>
        </div>
        <div class="mt-10">
            <a href="index.php" class="underline">Back to Home
        </a>
        </div>
    </div>
    <script src="script.js">
        
    </script>
</body>

</html>