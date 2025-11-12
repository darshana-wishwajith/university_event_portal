<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Chat with Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center font-sans">

    <div class="w-full max-w-md mx-auto bg-white rounded-xl shadow-lg p-0 flex flex-col min-h-[610px]">
        <!-- Header -->
        <div class="flex justify-between items-center p-5 border-b">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Chat with Admin</h2>
            </div>
            <div class="flex space-x-2">
                <img src="https://cdn-icons-png.flaticon.com/128/126/126486.png" class="w-7 h-7 rounded-full" alt="icon1">
                <img src="https://cdn-icons-png.flaticon.com/128/126/126486.png" class="w-7 h-7 rounded-full" alt="icon2">
            </div>
        </div>
        <!-- Chat Messages -->
        <div id="chatArea" class="flex-1 px-4 py-6 flex flex-col space-y-4 overflow-y-auto">
            <!-- Examples -->
            <div class="flex items-start">
                <img src="https://cdn-icons-png.flaticon.com/128/2202/2202112.png" class="w-7 h-7 rounded-full mr-2" alt="user">
                <div class="bg-gray-100 rounded-xl px-4 py-2 text-gray-800 w-fit max-w-[65%]">You have post outlook licenses</div>
            </div>
            <div class="flex justify-end items-start">
                <div class="bg-teal-100 rounded-xl px-4 py-2 text-teal-900 w-fit max-w-[65%]">Asset process</div>
            </div>
            <div class="flex items-start">
                <img src="https://cdn-icons-png.flaticon.com/128/2202/2202112.png" class="w-7 h-7 rounded-full mr-2" alt="user">
                <div class="bg-gray-100 rounded-xl px-4 py-2 text-gray-800 w-fit max-w-[65%]">Admin Support!</div>
            </div>
            <div class="flex items-start">
                <img src="https://cdn-icons-png.flaticon.com/128/2202/2202112.png" class="w-7 h-7 rounded-full mr-2" alt="user">
                <div class="bg-gray-100 rounded-xl px-4 py-2 text-gray-800 w-fit max-w-[65%]">Return tom pass.</div>
            </div>
            <div class="flex items-start">
                <img src="https://cdn-icons-png.flaticon.com/128/2202/2202112.png" class="w-7 h-7 rounded-full mr-2" alt="user">
                <div class="bg-gray-100 rounded-xl px-4 py-2 text-gray-800 w-fit max-w-[65%]">The tentative cost of narrowing sizing tissue</div>
            </div>
            <div class="flex justify-end items-start">
                <div class="bg-teal-100 rounded-xl px-4 py-2 text-teal-900 w-fit max-w-[65%]">Resolved your setup.</div>
            </div>
        </div>
        <!-- Input area -->
        <div class="px-5 py-4 border-t">
            <div class="mb-1 text-sm font-semibold text-gray-500">Last Type:</div>
            <form id="chatForm" class="flex items-center gap-2">
                <input id="chatInput" type="text" placeholder="Leave message" class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:border-orange-400 text-base" />
                <button type="submit" class="bg-orange-500 text-white px-6 py-2 ml-2 rounded-lg font-bold">Send</button>
            </form>
            <div class="mt-2 text-xs text-gray-400">
                Usage: type text and hit send. Demo: Agent cannot reply, only shows your messages.
            </div>
        </div>
        

    <script>
        const chatArea = document.getElementById('chatArea');
        const chatForm = document.getElementById('chatForm');
        const chatInput = document.getElementById('chatInput');

        chatForm.onsubmit = function(e) {
            e.preventDefault();
            const msg = chatInput.value.trim();
            if (!msg) return;
            // User message - right bubble
            const msgDiv = document.createElement('div');
            msgDiv.className = "flex justify-end items-start";
            msgDiv.innerHTML = `<div class="bg-teal-100 rounded-xl px-4 py-2 text-teal-900 w-fit max-w-[65%]">${msg}</div>`;
            chatArea.appendChild(msgDiv);
            chatInput.value = '';
            chatArea.scrollTop = chatArea.scrollHeight;
        };
    </script>
</body>

</html>