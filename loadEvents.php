<?php
include "database/DBConnection.php";

// Get Filters
$category = isset($_GET['category']) ? $_GET['category'] : 0;
$faculty = isset($_GET['faculty']) ? $_GET['faculty'] : 0;
$department = isset($_GET['department']) ? $_GET['department'] : 0;
$date = isset($_GET['date']) ? $_GET['date'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$results_per_page = 8;
$offset = ($page - 1) * $results_per_page;

// Build Query
$base_query = "SELECT event.*, 
                event_categories.category_name, 
                event_happening_status.event_happening_status_name, 
                event_participation_eligibilty.event_participation_eligibilty_name, 
                event_payment_status.event_payment_status_name,
                event_image.event_image_path
          FROM `event` 
          LEFT JOIN `event_categories` ON event.category_id = event_categories.category_id 
          LEFT JOIN `event_happening_status` ON event.event_happening_status = event_happening_status.event_happening_status_id 
          LEFT JOIN `event_participation_eligibilty` ON event.event_participation_eligibilty = event_participation_eligibilty.event_participation_eligibilty_id 
          LEFT JOIN `event_payment_status` ON event.event_payment_status = event_payment_status.event_payment_status_id 
          LEFT JOIN `event_image` ON event.event_image_id = event_image.event_image_id";

$conditions = [];
$types = "";
$values = [];

// Add one condition for each filter the user picked (values are sent separately with ?)
if ($category != 0) {
    $conditions[] = "event.category_id = ?";
    $types .= "i";
    $values[] = (int)$category;
}

if (!empty($date)) {
    $conditions[] = "DATE(event.event_date) = ?";
    $types .= "s";
    $values[] = $date;
}

if (!empty($search)) {
    $conditions[] = "event.event_name LIKE ?";
    $types .= "s";
    $values[] = "%" . $search . "%";
}

if (count($conditions) > 0) {
    $base_query .= " WHERE " . implode(" AND ", $conditions);
}

// Get Total for Pagination
$count_rs = Database::prepared($base_query, $types, $values);
$total_results = $count_rs->num_rows;
$total_pages = ceil($total_results / $results_per_page);

// Final Query
if ($page < 1) $page = 1;
$offset = ($page - 1) * $results_per_page;
$query = $base_query . " ORDER BY `event_date` DESC LIMIT $offset, $results_per_page";
$event_rs = Database::prepared($query, $types, $values);
$event_num = $event_rs->num_rows;

if ($event_num > 0) {
    echo '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">';
    for ($i = 0; $i < $event_num; $i++) {
        $event_data = $event_rs->fetch_assoc();

        $eligibility = $event_data['event_participation_eligibilty_name'] ?? 'Public';
        $status = $event_data['event_happening_status_name'] ?? 'Upcoming';
        $payment = $event_data['event_payment_status_name'] ?? 'Free';
        $category = $event_data['category_name'] ?? 'General';
        $imagePath = $event_data['event_image_path'] ?? './assets/default_event.jpg';
        if(empty($imagePath)) $imagePath = './assets/default_event.jpg';

        $eligibilityColor = "bg-blue-100 text-blue-800";
        $statusColor = "bg-orange-100 text-orange-800";
        $paymentColor = "bg-green-100 text-green-800";
?>
        <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-shadow cursor-pointer overflow-hidden border border-gray-100 flex flex-col h-full group"
            onclick="viewEventDetailsPage(<?php echo (int)$event_data['event_id']; ?>);">

            <!-- Image -->
            <div class="h-52 overflow-hidden relative"> <!-- Standard Height -->
                <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="event" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            </div>

            <!-- Card Body -->
            <div class="p-4 flex flex-col flex-1">
                <!-- Pills (Top of Body) -->
                <div class="flex flex-wrap gap-2 mb-3">
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold <?php echo $eligibilityColor; ?>">
                        <?php echo htmlspecialchars(ucfirst($eligibility)); ?>
                    </span>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold <?php echo $statusColor; ?>">
                        <?php echo htmlspecialchars(ucfirst($status)); ?>
                    </span>
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold <?php echo $paymentColor; ?>">
                        <?php echo htmlspecialchars(ucfirst($payment)); ?>
                    </span>
                </div>

                <!-- Category -->
                <div class="text-[10px] text-secondary font-semibold mb-1 uppercase tracking-wide">
                    <?php echo htmlspecialchars($category); ?>
                </div>

                <!-- Title -->
                <h3 class="text-xl font-bold text-gray-900 leading-snug mb-4 line-clamp-2 font-poppins">
                    <?php echo htmlspecialchars($event_data['event_name']); ?>
                </h3>

                <!-- Meta Data -->
                <div class="mt-auto space-y-2.5">
                    <div class="flex items-center justify-between text-xs text-secondary font-medium">
                        <div class="flex items-center gap-1.5">
                            <img src="./assets/icons/calender.png" alt="calendar" class="w-3.5 h-3.5 icon-orange">
                            <?php echo $event_data['event_date']; ?>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <img src="./assets/icons/clock.png" alt="clock" class="w-3.5 h-3.5 icon-orange">
                            <?php echo date('h:i A', strtotime($event_data['event_time'])); ?>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 text-xs text-secondary font-medium">
                        <img src="./assets/icons/location.png" alt="location" class="w-3.5 h-3.5 icon-orange">
                        <span class="truncate"><?php echo htmlspecialchars($event_data['event_venue']); ?></span>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
    echo '</div>'; // End Grid

    // Pagination Controls
    if ($total_pages > 1) {
        echo '<div class="flex items-center justify-center gap-2 mt-12 mb-8 font-poppins">';
        
        // Prev
        if ($page > 1) {
            echo '<button onclick="changePage('.($page-1).')" class="px-4 py-1.5 bg-white border border-gray-300 rounded text-sm font-semibold text-secondary hover:text-primary transition-colors">Prev</button>';
        } else {
            echo '<button class="px-4 py-1.5 bg-gray-50 border border-gray-200 rounded text-sm font-semibold text-gray-300 cursor-not-allowed">Prev</button>';
        }

        // Numbers
        for ($p = 1; $p <= $total_pages; $p++) {
            $activeClass = ($p == $page) ? "bg-primary text-white border-primary" : "bg-white border-gray-300 text-secondary hover:bg-gray-50";
            echo '<button onclick="changePage('.$p.')" class="w-8 h-8 flex items-center justify-center border rounded text-xs font-bold transition-all '.$activeClass.'">'.$p.'</button>';
        }

        // Next
        if ($page < $total_pages) {
            echo '<button onclick="changePage('.($page+1).')" class="px-4 py-1.5 bg-white border border-gray-300 rounded text-sm font-semibold text-primary hover:bg-orange-50 transition-colors">Next</button>';
        } else {
             echo '<button class="px-4 py-1.5 bg-gray-50 border border-gray-200 rounded text-sm font-semibold text-gray-300 cursor-not-allowed">Next</button>';
        }

        echo '</div>';
    }

} else {
    echo '<div class="col-span-full py-20 text-center text-gray-500 font-poppins">
            <p class="text-lg font-semibold">No events found matching your criteria.</p>
            <p class="text-sm text-gray-400 mt-2">Try clearing filters or adjusting your search.</p>
          </div>';
}
?>
