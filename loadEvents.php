<?php
// Returns the event cards for the browse page (called by api/events.js)
include "database/DBConnection.php";
include "include/components.php";

// Get Filters
$search = $_GET['search'] ?? '';
$category = (int)($_GET['category'] ?? 0);
$faculty = (int)($_GET['faculty'] ?? 0);
$department = (int)($_GET['department'] ?? 0);
$when = $_GET['when'] ?? 'upcoming';
$price = (int)($_GET['price'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));

$results_per_page = 8;

// Draft events are hidden from the public
$conditions = ["`event`.`is_published` = 1"];
$types = "";
$values = [];

// Add one condition for each filter the user picked (values are sent separately with ?)
if ($search != '') {
    $conditions[] = "(`event`.`event_name` LIKE ? OR `event`.`event_venue` LIKE ? OR `event`.`event_description` LIKE ?)";
    $types .= "sss";
    $values[] = "%" . $search . "%";
    $values[] = "%" . $search . "%";
    $values[] = "%" . $search . "%";
}

if ($category != 0) {
    $conditions[] = "`event`.`category_id` = ?";
    $types .= "i";
    $values[] = $category;
}

if ($faculty != 0) {
    $conditions[] = "`event`.`faculty_id` = ?";
    $types .= "i";
    $values[] = $faculty;
}

if ($department != 0) {
    $conditions[] = "`event`.`department_id` = ?";
    $types .= "i";
    $values[] = $department;
}

if ($price == 1 || $price == 2) {
    $conditions[] = "`event`.`event_payment_status` = ?";
    $types .= "i";
    $values[] = $price;
}

// Date filter (these use no user text, so they can be written directly)
if ($when == 'upcoming') {
    $conditions[] = "`event`.`event_date` >= CURDATE()";
} else if ($when == 'week') {
    $conditions[] = "`event`.`event_date` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
} else if ($when == 'month') {
    $conditions[] = "`event`.`event_date` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
} else if ($when == 'past') {
    $conditions[] = "`event`.`event_date` < CURDATE()";
}

$where = count($conditions) > 0 ? " WHERE " . implode(" AND ", $conditions) : "";

// Past events: newest first. Upcoming events: soonest first
$order = $when == 'past' ? "DESC" : "ASC";

// Count all results for the pagination
$total_results = Database::prepared("SELECT COUNT(*) AS `total` FROM `event`" . $where, $types, $values)->fetch_assoc()['total'];
$total_pages = ceil($total_results / $results_per_page);

// Get only the events of this page
$offset = ($page - 1) * $results_per_page;
$event_rs = Database::prepared(eventSelectQuery() . $where . " ORDER BY `event`.`event_date` $order LIMIT $offset, $results_per_page", $types, $values);

// Hidden value that api/events.js reads to show "8 events"
echo '<input type="hidden" id="totalResults" value="' . (int)$total_results . '">';

if ($event_rs->num_rows == 0) {
    $title = $search != '' ? 'No events match "' . $search . '"' : 'No events match your filters';
    echo '<div class="card">' . emptyState($title, 'Try fewer words, another category, or clear the filters.', 'Clear filters', 'clearFilters();') . '</div>';
    exit();
}

echo '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">';
while ($event_data = $event_rs->fetch_assoc()) {
    echo eventCard($event_data);
}
echo '</div>';

// Pagination Controls
if ($total_pages > 1) {
    echo '<nav class="flex items-center justify-center gap-1.5 mt-10" aria-label="Pages">';

    // Previous page
    $disabled = $page <= 1 ? 'disabled' : '';
    echo '<button class="icon-btn border border-neutral-200 bg-white disabled:opacity-40" ' . $disabled . ' onclick="changePage(' . ($page - 1) . ')" aria-label="Previous page">' . icon('chevron-left', 'w-[18px] h-[18px]') . '</button>';

    // Page numbers
    for ($p = 1; $p <= $total_pages; $p++) {
        $active = $p == $page ? 'bg-primary-600 text-white' : 'text-neutral-600 hover:bg-neutral-100';
        echo '<button class="w-9 h-9 rounded-[10px] text-xs font-semibold ' . $active . '" onclick="changePage(' . $p . ')">' . $p . '</button>';
    }

    // Next page
    $disabled = $page >= $total_pages ? 'disabled' : '';
    echo '<button class="icon-btn border border-neutral-200 bg-white disabled:opacity-40" ' . $disabled . ' onclick="changePage(' . ($page + 1) . ')" aria-label="Next page">' . icon('chevron-right', 'w-[18px] h-[18px]') . '</button>';

    echo '</nav>';
}
?>
