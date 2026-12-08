<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Event Details</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'; ?>
</head>

<body class="p-0 m-0 font-sans bg-gray-900">
    <?php
        
        include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/header.php';
    ?>

    <main class="max-w-full p-10 mx-auto mt-0 bg-white shadow-2xl">
        <?php
        // Only accept a number as the event id
        $eventId = (int)($_GET['eventId'] ?? 0);
        $event_rs = Database::prepared("SELECT * FROM `event` INNER JOIN `event_categories` ON event.category_id = event_categories.category_id INNER JOIN `event_happening_status` ON event.event_happening_status = event_happening_status.event_happening_status_id INNER JOIN `event_participation_eligibilty` ON event.event_participation_eligibilty = event_participation_eligibilty.event_participation_eligibilty_id INNER JOIN `event_payment_status` ON event.event_payment_status = event_payment_status.event_payment_status_id INNER JOIN `event_image` ON event.event_image_id = event_image.event_image_id WHERE `event`.`event_id` = ?", "i", [$eventId]);

        $event_data = $event_rs->fetch_assoc();
        // Show the 404 page when the event does not exist
        if (!$event_data) {
            echo "<script>window.location = '404.php';</script>";
            exit();
        }
        $_SESSION['event_details'] = $event_data;
        // setcookie("eventData", json_encode($event_data), time() + (86400), "/");
        
        ?>
        <!-- Top Info Section -->
        <div class="flex flex-row gap-10 mb-10">
            <div class="flex-shrink-0">
                <img src="<?php echo htmlspecialchars($event_data['event_image_path']); ?>" alt="Kadapatha Film Poster"
                    class="w-[350px] rounded-lg shadow-lg mt-1 mb-1 object-cover" />
            </div>
            <div class="flex flex-col justify-start flex-1 py-2">
                <h1 class="mb-2 text-3xl font-normal text-gray-700">
                    <span class="font-bold text-gray-900"><?php echo htmlspecialchars($event_data['event_name']); ?></span> 
                </h1>
                <div class="mb-3 space-x-2">
                    <span
                        class="inline-block px-3 py-1 text-sm font-semibold text-teal-700 bg-teal-100 rounded-full"><?php echo htmlspecialchars(ucfirst($event_data['event_participation_eligibilty_name'])); ?></span>
                    <span
                        class="inline-block px-3 py-1 text-sm font-semibold text-orange-600 bg-orange-100 rounded-full"><?php echo htmlspecialchars(ucfirst($event_data['event_happening_status_name'])); ?></span>
                    <span
                        class="inline-block px-3 py-1 text-sm font-semibold text-red-600 bg-red-100 rounded-full"><?php echo htmlspecialchars(ucfirst($event_data['event_payment_status_name'])); ?></span>
                    <span
                        class="inline-block px-3 py-1 text-sm font-semibold text-blue-700 bg-blue-100 rounded-full"><?php echo htmlspecialchars(ucfirst($event_data['category_name'])); ?></span>
                </div>
                <div class="flex flex-row items-center gap-4 mb-2 text-base text-gray-600">
                    <!-- Calendar SVG -->
                    <svg fill="#333" viewBox="0 0 24 24" class="w-5 h-5 opacity-60">
                        <path
                            d="M12 7V3.25a.75.75 0 0 1 1.5 0V7h3A3.75 3.75 0 0 1 20.25 10.75v6A3.75 3.75 0 0 1 16.5 20.5h-9A3.75 3.75 0 0 1 3.25 16.75v-6A3.75 3.75 0 0 1 7 7h3Zm-1.5 0V3.25a2.25 2.25 0 1 1 4.5 0V7h3A5.25 5.25 0 0 1 20.25 12.25v6A5.25 5.25 0 0 1 16.5 23.5h-9A5.25 5.25 0 0 1 2.25 18.25v-6A5.25 5.25 0 0 1 6 7h3Z">
                        </path>
                    </svg>
                    <span><?php echo htmlspecialchars($event_data['event_date']); ?></span>
                    <!-- Time SVG -->
                    <svg fill="#333" viewBox="0 0 24 24" class="w-5 h-5 opacity-60">
                        <path
                            d="M12 8a4 4 0 1 1 0 8 4 4 0 0 1 0-8Zm0-1.5a5.5 5.5 0 1 0 0 11A5.5 5.5 0 0 0 12 6.5Zm3.25 8.25c0-.414.336-.75.75-.75H18a.75.75 0 0 1 0 1.5h-2A.75.75 0 0 1 15.25 14.75ZM8.25 14.75a.75.75 0 0 1-.75-.75H5.5a.75.75 0 0 1 0-1.5h2a.75.75 0 0 1 .75.75v.75Zm7.44-8.504.073.207a.75.75 0 0 1-1.373.7L13.15 6.49a.75.75 0 1 1 1.374-.7l1.166 1.215zm-7.44.004A.75.75 0 0 1 8.96 6.5l-1.166 1.213a.75.75 0 0 1-1.373-.7l.073-.206a.75.75 0 1 1 1.373.693zm6.01-2.023a.75.75 0 0 1 1.19.883l-.167.261a.75.75 0 1 1-1.19-.885l.167-.259zm-4.96.88-.167.26a.75.75 0 0 1-1.19-.883l.167-.26a.75.75 0 1 1 1.19.883z">
                        </path>
                    </svg>
                    <span><?php echo date('h:i A', strtotime($event_data['event_time'])); ?></span>
                </div>
                <div class="flex flex-row items-center gap-4 mb-2 text-base text-yellow-800">
                    <svg fill="#b8840c" viewBox="0 0 24 24" class="w-5 h-5 opacity-80">
                        <path
                            d="M12 3.25a.75.75 0 0 1 .75.75v7.1a7.25 7.25 0 1 1-1.5 0V4A.75.75 0 0 1 12 3.25ZM12 19.75a6.25 6.25 0 1 0 0-12.5 6.25 6.25 0 0 0 0 12.5Z">
                        </path>
                    </svg>
                    <span><?php echo htmlspecialchars($event_data['event_venue']); ?></span>
                </div>
                <div class="flex flex-row items-center gap-4 mb-3 text-base text-blue-800">
                    <svg fill="#607d8b" viewBox="0 0 24 24" class="w-5 h-5 opacity-80">
                        <circle cx="12" cy="7" r="4" />
                        <path d="M12 13c-4.418 0-8 2.239-8 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2c0-2.761-3.582-5-8-5z">
                        </path>
                    </svg>
                    <span>Participants : <?php  echo $event_data['event_participation_eligibilty_name'] == 'public' ? 'Anyone' : 'Faculty Students'?></span>
                </div>
                <div class="mb-4 text-base text-gray-700 event-description">
                    <b>Description</b><br>
                    <?php echo htmlspecialchars($event_data['event_description']); ?>
                </div>
                <div class="flex gap-4 mt-4">
                    <button class="px-6 py-2 font-semibold text-white bg-green-500 rounded-lg hover:bg-green-600"
                        id="payRegisterBtn" onclick="viewEventPayment(<?php echo htmlspecialchars($event_data['event_id']); ?>);">Pay For Register</button>
                    <button class="px-6 py-2 font-semibold text-gray-400 bg-gray-200 rounded-lg cursor-not-allowed"
                        disabled id="downloadTicketBtn">Download Ticket</button>
                </div>
            </div>
        </div>
        <?php
        ?>


        <!-- Info Row: Fund/Sponsor -->
        <div class="flex flex-row gap-10 mb-10">
            <!-- Fund Section -->
            <div class="flex-1 bg-white rounded-lg shadow p-6 min-w-[300px] min-h-[130px]">
                <h3 class="mb-3 text-base font-semibold">Fund Raised</h3>
                <div class="flex items-center w-full h-6 mb-1 bg-gray-200 rounded-lg">
                    <div class="flex items-center justify-center h-6 text-sm font-bold text-white bg-orange-400 rounded-l-lg"
                        style="width:75%;">75%</div>
                </div>
                <div class="flex justify-between mb-2 text-sm text-gray-500">
                    <span>0%</span>
                    <span>100%</span>
                </div>
                <table class="w-full mt-4 text-sm table-auto">
                    <tr>
                        <td class="py-1 pr-3">Current Balance</td>
                        <td>Rs.75, 000</td>
                    </tr>
                    <tr>
                        <td class="py-1 pr-3">Due</td>
                        <td>Rs.25, 000</td>
                    </tr>
                    <tr class="font-semibold">
                        <td class="py-1 pr-3">Total</td>
                        <td>Rs.100, 000</td>
                    </tr>
                </table>
            </div>
            <!-- Sponsors Section -->
            <div class="flex-1 bg-white rounded-lg shadow p-10 min-w-[300px] min-h-[130px]">
                <h3 class="mb-3 text-base font-semibold">Sponsors</h3>
                <table class="w-full mb-3 text-sm table-auto">
                    <thead>
                        <tr class="font-semibold text-orange-900 bg-orange-200">
                            <th class="py-2 pl-2 rounded-tl-lg">#</th>
                            <th>Sponsor Name</th>
                            <th class="rounded-tr-lg">Profile</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b">
                            <td>01</td>
                            <td>Sponsor 1</td>
                            <td><span
                                    class="inline-block font-semibold leading-7 text-center text-white bg-orange-600 rounded-full w-7 h-7">F</span>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td>02</td>
                            <td>Sponsor 2</td>
                            <td><span
                                    class="inline-block font-semibold leading-7 text-center text-white bg-orange-600 rounded-full w-7 h-7">F</span>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td>03</td>
                            <td>Sponsor 3</td>
                            <td><span
                                    class="inline-block font-semibold leading-7 text-center text-white bg-orange-600 rounded-full w-7 h-7">F</span>
                            </td>
                        </tr>
                        <tr class="border-b">
                            <td>04</td>
                            <td>Sponsor 4</td>
                            <td><span
                                    class="inline-block font-semibold leading-7 text-center text-white bg-orange-600 rounded-full w-7 h-7">F</span>
                            </td>
                        </tr>
                        <tr>
                            <td>05</td>
                            <td>Sponsor 5</td>
                            <td><span
                                    class="inline-block font-semibold leading-7 text-center text-white bg-orange-600 rounded-full w-7 h-7">F</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button
                    class="float-right py-2 font-semibold text-white bg-orange-500 rounded-lg hover:bg-orange-600 px-7"
                    id="beSponsorBtn">Be a Sponsor</button>
            </div>
        </div>

        <!-- Feedback Section -->
        <div class="mb-10">
            <h3 class="mb-3 text-base font-semibold">Participant Feedbacks</h3>
            <div class="flex gap-8">
                <div
                    class="flex-1 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center min-h-[110px] text-gray-400 font-medium">
                    No Feedbacks yet
                </div>
                <div
                    class="flex-1 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center min-h-[110px] text-gray-400 font-medium">
                    No Feedbacks yet
                </div>
                <div
                    class="flex-1 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center min-h-[110px] text-gray-400 font-medium">
                    No Feedbacks yet
                </div>
            </div>
        </div>

        <!-- Media Gallery Section -->
        <div class="mb-4">
            <h3 class="mb-3 text-base font-semibold">Event Media Gallery</h3>
            <div
                class="relative bg-gray-100 border border-gray-200 rounded-lg min-h-[160px] flex flex-col items-center justify-center mb-2">
                <span class="absolute text-2xl text-gray-400 transform -translate-y-1/2 cursor-pointer left-2 top-1/2"
                    id="mediaLeft">&larr;</span>
                <span class="absolute text-2xl text-gray-400 transform -translate-y-1/2 cursor-pointer right-2 top-1/2"
                    id="mediaRight">&rarr;</span>
                <span class="text-base text-gray-400">No Available Media</span>
            </div>
            <div class="flex gap-4 mt-4">
                <div
                    class="bg-gray-200 text-gray-400 rounded flex items-center justify-center min-w-[140px] min-h-[46px]">
                    No Available Media</div>
                <div
                    class="bg-gray-200 text-gray-400 rounded flex items-center justify-center min-w-[140px] min-h-[46px]">
                    No Available Media</div>
                <div
                    class="bg-gray-200 text-gray-400 rounded flex items-center justify-center min-w-[140px] min-h-[46px]">
                    No Available Media</div>
                <div
                    class="bg-gray-200 text-gray-400 rounded flex items-center justify-center min-w-[140px] min-h-[46px]">
                    No Available Media</div>
            </div>
        </div>
    </main>


    <script>
    
        document.getElementById('downloadTicketBtn').onclick = function() {
            alert('Ticket download will be available once registration is complete.');
        };
        document.getElementById('beSponsorBtn').onclick = function() {
            alert('Sponsor registration functionality coming soon!');
        };
        document.getElementById('mediaLeft').onclick = function() {
            alert('No media to show. Upload to gallery coming soon!');
        };
        document.getElementById('mediaRight').onclick = function() {
            alert('No media to show. Upload to gallery coming soon!');
        };
    </script>
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php';
    ?>
    <script src="script.js"></script>
</body>

</html>