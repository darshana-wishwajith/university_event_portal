<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Paid Event Registration</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body >
<?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php' ?>
    <div class="container flex-1 w-full min-h-screen p-0 bg-white">
        <!-- Navigation -->
        
        <!-- Main Content -->
        <div class="flex flex-row items-start justify-between gap-10 mx-12 mt-8 main-flex">
            <!-- Left -->
            <div class="flex-1 pt-8 pb-10 pl-3 left-panel pr-7">
                <div class="mb-10 text-3xl font-bold tracking-tight text-gray-900 title-main">Paid Event Registration
                </div>
                <div class="mb-1 text-lg font-bold text-orange-500 sec-title">Event Details</div>
                <hr class="mb-5 border-0 border-t-2 border-orange-500 dashed">
                <div class="mb-3 text-base text-gray-700 event-info"><b class="text-gray-900">Event Name:</b> Kadapatha
                    - A Film Reviewing Event</div>
                <div class="mb-3 text-base text-gray-700 event-info"><b class="text-gray-900">Event ID:</b> #457468994
                </div>
                <div class="mb-3 text-base text-gray-700 event-info"><b class="text-gray-900">Date:</b> 2025-04-24</div>
                <div class="mb-3 text-base text-gray-700 event-info"><b class="text-gray-900">Available Ticket
                        Count:</b> 25 Tickets</div>
                <div class="mt-8 mb-1 text-lg font-bold text-orange-500 sec-title">User Details</div>
                <hr class="mb-5 border-0 border-t-2 border-orange-500 dashed">
                <div class="mb-3 text-base text-gray-700 user-info"><b class="text-gray-900">Current User:</b> Darshana
                    Bandara</div>
                <div class="mb-3 text-base text-gray-700 user-info"><b class="text-gray-900">Email:</b>
                    itt2023123@tec.rjt.ac.lk</div>
                <div class="mt-8 text-base user-login"><a href="#" class="text-blue-600 underline">Login as a different
                        user</a></div>
            </div>
            <!-- Right -->
            <div class="right-panel bg-white rounded-2xl shadow-xl min-w-[410px] max-w-[480px] ml-6 px-8 py-10">
                <div class="mb-2 text-2xl font-bold text-gray-800 event-name">Kadapatha - A Film Reviewing Event</div>
                <div class="mb-4 text-base leading-relaxed text-gray-700 event-desc">
                    Kadapatha can be introduced as a program organized to enhance the aesthetic appreciation and
                    critical thinking of university students. In this program, a film is screened and followed by an
                    analytical discussion of the movie. It helps students gain a deeper understanding of society,
                    culture, and life, while also improving their critical thinking skills.
                </div>
                <div class="flex items-center justify-between mb-4 text-base text-gray-700 event-row">
                    <span class="font-semibold text-gray-800 price-label">Price</span>
                    <span>Rs. 100.00</span>
                </div>
                <div class="flex items-center justify-between mb-4 text-base text-gray-700 event-row">
                    <span class="font-semibold text-gray-800 price-label">Ticket QTY</span>
                    <div class="flex items-center gap-3 ticket-group">
                        <button
                            class="px-5 py-2 text-2xl font-bold text-orange-800 transition bg-orange-100 rounded-lg ticket-btn hover:bg-orange-300 active:bg-orange-400"
                            id="btn-minus">-</button>
                        <input type="text" id="ticketQty"
                            class="w-16 py-3 mx-2 text-xl font-bold text-center text-gray-900 bg-white border-0 rounded-lg ticket-qty focus:outline-none"
                            value="2" readonly />
                        <button
                            class="px-5 py-2 text-2xl font-bold text-orange-800 transition bg-orange-100 rounded-lg ticket-btn hover:bg-orange-300 active:bg-orange-400"
                            id="btn-plus">+</button>
                    </div>
                </div>
                <hr class="border-0 border-t-[1.5px] border-gray-200 my-5">
                <div class="flex items-center justify-between mb-2 text-base text-gray-700 event-row">
                    <span>Sub Total</span>
                    <span id="subtotal">Rs.200.00</span>
                </div>
                <div class="flex items-center justify-between mb-2 text-base text-gray-700 event-row">
                    <span>Tax 5%</span>
                    <span id="tax">Rs.5.00</span>
                </div>
                <div class="flex items-center justify-between mt-2 text-2xl font-bold total-row"
                    style="color: #009d2b;">
                    <span>Total</span>
                    <span id="grandTotal" style="color: #009d2b;">Rs.205.00</span>
                </div>
                <div class="flex gap-5 mt-8 btn-row">
                    <button
                        class="px-6 py-2 font-bold text-gray-600 bg-gray-200 rounded-lg btn-cancel text-12px hover:bg-gray-300"
                        onclick="window.location.href='#'">Cancel</button>
                    <button
                        class="px-6 py-2 font-bold text-white transition bg-green-500 rounded-lg btn-pay text-12px hover:bg-green-600"
                        id="payNowBtn">Pay Now</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    
    <script>
        // Ticket quantity, subtotal, tax, total
        let qty = 2;
        const maxTickets = 25;
        const price = 100;
        const taxRate = 5; // percent

        function updateDisplay() {
            document.getElementById('ticketQty').value = String(qty).padStart(2, '0');
            document.getElementById('subtotal').textContent = "Rs." + (qty * price).toFixed(2);
            const tax = ((qty * price) * taxRate / 100);
            document.getElementById('tax').textContent = "Rs." + tax.toFixed(2);
            document.getElementById('grandTotal').textContent = "Rs." + (qty * price + tax).toFixed(2);
        }
        document.getElementById('btn-plus').onclick = function () {
            if (qty < maxTickets) qty += 1;
            updateDisplay();
        }
        document.getElementById('btn-minus').onclick = function () {
            if (qty > 1) qty -= 1;
            updateDisplay();
        }
        document.getElementById('payNowBtn').onclick = function () {
            alert("Payment feature coming soon!");
        };
        updateDisplay();
    </script>
   <div class="text-white bg-black">
     <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php' ?>
   </div>
   
</body>

</html>