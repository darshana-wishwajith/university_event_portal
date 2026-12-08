// ============================================
// Browse events page: load the event cards without refreshing the page
// ============================================

// Load the first page as soon as the page opens
document.addEventListener("DOMContentLoaded", function () {
  loadEvents(1);
});

// Search when the user presses Enter, or after they stop typing for a moment
let searchTimer;
document.getElementById("eventSearchBar").addEventListener("input", function () {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(function () {
    loadEvents(1);
  }, 400);
});

// Ask the server for one page of events that match the filters
function loadEvents(page) {
  const container = document.getElementById("eventsGridContainer");

  const filters = {
    page: page,
    search: document.getElementById("eventSearchBar").value,
    category: document.getElementById("categoryFilter").value,
    faculty: document.getElementById("facultyFilter").value,
    department: document.getElementById("departmentFilter").value,
    when: document.getElementById("dateFilter").value,
    price: document.getElementById("priceFilter").value,
  };

  // Build the url, for example loadEvents.php?page=1&search=robot
  let url = "loadEvents.php?";
  for (const key in filters) {
    url += key + "=" + encodeURIComponent(filters[key]) + "&";
  }

  // Fade the old cards while waiting
  container.style.opacity = "0.5";

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      container.innerHTML = request.responseText;
      container.style.opacity = "1";

      // The server puts the number of results in a hidden element
      const total = document.getElementById("totalResults");
      const count = total ? parseInt(total.value) : 0;
      document.getElementById("resultsCount").textContent = count + (count == 1 ? " event" : " events");
      document.getElementById("resultsTitle").textContent = filters.search ? "Search results" : "All events";
    }
  };
  request.open("GET", url, true);
  request.send();
}

// When a faculty is picked, load its departments, then reload the events
function facultyFilterChange(facultyId) {
  const departmentFilter = document.getElementById("departmentFilter");

  if (facultyId == 0) {
    departmentFilter.innerHTML = '<option value="0">All departments</option>';
    departmentFilter.disabled = true;
    loadEvents(1);
    return;
  }

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      departmentFilter.innerHTML = '<option value="0">All departments</option>' + request.responseText;
      departmentFilter.disabled = false;
      loadEvents(1);
    }
  };
  request.open("GET", "backend/getDepartments.php?facultyID=" + facultyId, true);
  request.send();
}

// Reset every filter to its default value
function clearFilters() {
  document.getElementById("eventSearchBar").value = "";
  document.getElementById("categoryFilter").value = "0";
  document.getElementById("facultyFilter").value = "0";
  document.getElementById("dateFilter").value = "all";
  document.getElementById("priceFilter").value = "0";
  facultyFilterChange(0);
}

// Go to another page of results and scroll back to the top of the list
function changePage(page) {
  loadEvents(page);
  document.getElementById("resultsTitle").scrollIntoView({ behavior: "smooth" });
}
