<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Paid Event Registration</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex flex-col justify-between bg-neutral-900 font-sans">

    <div class="container flex-1 w-full min-h-screen bg-white p-0">
        <!-- Navigation -->
        <div
            class="nav-bar flex items-center gap-2 bg-white mx-12 mt-8 px-6 py-4 rounded-lg shadow text-gray-800 text-base font-normal">
            Home / Student Dashboard / Single Event View / <span class="text-orange-500">Payment</span>
        </div>
        <!-- Main Content -->
        <div class="main-flex flex flex-row justify-between gap-10 mx-12 mt-8 items-start">
            <!-- Left -->
            <div class="left-panel flex-1 pt-8 pb-10 pl-3 pr-7">
                <div class="title-main text-3xl font-bold tracking-tight text-gray-900 mb-10">Paid Event Registration
                </div>
                <div class="sec-title text-lg text-orange-500 font-bold mb-1">Event Details</div>
                <hr class="dashed border-0 border-t-2 border-orange-500 mb-5">
                <div class="event-info text-base text-gray-700 mb-3"><b class="text-gray-900">Event Name:</b> Kadapatha
                    - A Film Reviewing Event</div>
                <div class="event-info text-base text-gray-700 mb-3"><b class="text-gray-900">Event ID:</b> #457468994
                </div>
                <div class="event-info text-base text-gray-700 mb-3"><b class="text-gray-900">Date:</b> 2025-04-24</div>
                <div class="event-info text-base text-gray-700 mb-3"><b class="text-gray-900">Available Ticket
                        Count:</b> 25 Tickets</div>
                <div class="sec-title text-lg text-orange-500 font-bold mb-1 mt-8">User Details</div>
                <hr class="dashed border-0 border-t-2 border-orange-500 mb-5">
                <div class="user-info text-base text-gray-700 mb-3"><b class="text-gray-900">Current User:</b> Darshana
                    Bandara</div>
                <div class="user-info text-base text-gray-700 mb-3"><b class="text-gray-900">Email:</b>
                    itt2023123@tec.rjt.ac.lk</div>
                <div class="user-login mt-8 text-base"><a href="#" class="text-blue-600 underline">Login as a different
                        user</a></div>
            </div>
            <!-- Right -->
            <div class="right-panel bg-white rounded-2xl shadow-xl min-w-[410px] max-w-[480px] ml-6 px-8 py-10">
                <div class="event-name text-2xl font-bold mb-2 text-gray-800">Kadapatha - A Film Reviewing Event</div>
                <div class="event-desc text-base text-gray-700 leading-relaxed mb-4">
                    Kadapatha can be introduced as a program organized to enhance the aesthetic appreciation and
                    critical thinking of university students. In this program, a film is screened and followed by an
                    analytical discussion of the movie. It helps students gain a deeper understanding of society,
                    culture, and life, while also improving their critical thinking skills.
                </div>
                <div class="event-row flex justify-between items-center mb-4 text-base text-gray-700">
                    <span class="price-label font-semibold text-gray-800">Price</span>
                    <span>Rs. 100.00</span>
                </div>
                <div class="event-row flex justify-between items-center mb-4 text-base text-gray-700">
                    <span class="price-label font-semibold text-gray-800">Ticket QTY</span>
                    <div class="ticket-group flex items-center gap-3">
                        <button
                            class="ticket-btn bg-orange-100 text-orange-800 font-bold text-2xl px-5 py-2 rounded-lg hover:bg-orange-300 active:bg-orange-400 transition"
                            id="btn-minus">-</button>
                        <input type="text" id="ticketQty"
                            class="ticket-qty bg-white text-gray-900 font-bold text-xl text-center w-16 py-3 mx-2 rounded-lg border-0 focus:outline-none"
                            value="2" readonly />
                        <button
                            class="ticket-btn bg-orange-100 text-orange-800 font-bold text-2xl px-5 py-2 rounded-lg hover:bg-orange-300 active:bg-orange-400 transition"
                            id="btn-plus">+</button>
                    </div>
                </div>
                <hr class="border-0 border-t-[1.5px] border-gray-200 my-5">
                <div class="event-row flex justify-between items-center mb-2 text-base text-gray-700">
                    <span>Sub Total</span>
                    <span id="subtotal">Rs.200.00</span>
                </div>
                <div class="event-row flex justify-between items-center mb-2 text-base text-gray-700">
                    <span>Tax 5%</span>
                    <span id="tax">Rs.5.00</span>
                </div>
                <div class="total-row flex justify-between items-center text-2xl font-bold mt-2"
                    style="color: #009d2b;">
                    <span>Total</span>
                    <span id="grandTotal" style="color: #009d2b;">Rs.205.00</span>
                </div>
                <div class="btn-row flex gap-5 mt-8">
                    <button
                        class="btn-cancel bg-gray-200 text-gray-600 font-bold text-12px px-6 py-2 rounded-lg hover:bg-gray-300"
                        onclick="window.location.href='#'">Cancel</button>
                    <button
                        class="btn-pay bg-green-500 text-white font-bold text-12px px-6 py-2 rounded-lg hover:bg-green-600 transition"
                        id="payNowBtn">Pay Now</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="bg-neutral-900 text-gray-400 text-center text-sm py-4 mt-2 border-t-2 border-neutral-800">
        © 2025 All Rights Reserved | University Event Portal | V1.0
    </footer>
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
</body>

</html>