// function toggleColorMode(){
//     document.documentElement.classList.toggle('dark');
//     alert("Color mode toggled");
// }

function gotoLogin() {
  console.log("Redirecting to login page");
  window.location = "signin.php";
}

const burgerMenuIcon = document.getElementById("burgerMenuIcon");
const closeIcon = document.getElementById("closeIcon");
const offCanvasMobile = document.getElementById("offCanvasMobile");
const mobileNav = document.getElementById("mobileNav");

function toggleMobileMenu() {
  burgerMenuIcon.classList.toggle("hidden");
  closeIcon.classList.toggle("hidden");
  offCanvasMobile.classList.toggle("-left-full");
  offCanvasMobile.classList.toggle("left-0");
}

function adminDashboardViewChanger(view) {
  const adminDashboardCreateEvent = document.getElementById(
    "adminDashboardCreateEvent",
  );
  const adminDashboardOverview = document.getElementById(
    "adminDashboardOverview",
  );
  const adminDashboardManageEvents = document.getElementById(
    "adminDashboardManageEvents",
  );
  const adminDashboardManageGallery = document.getElementById(
    "adminDashboardManageGallery",
  );
  const adminDashboardManageFeedbacks = document.getElementById(
    "adminDashboardManageFeedbacks",
  );
  const adminDashboardManageSponsors = document.getElementById(
    "adminDashboardManageSponsors",
  );

  const views = [
    adminDashboardCreateEvent,
    adminDashboardOverview,
    adminDashboardManageEvents,
    adminDashboardManageGallery,
    adminDashboardManageFeedbacks,
    adminDashboardManageSponsors,
  ];

  adminCurrentPage = document.getElementById("adminCurrentPage");
  const pages = [
    "Create Event",
    "Overview",
    "Manage Events",
    "Manage Gallery",
    "Manage Feedbacks",
    "Manage Sponsors",
  ];

  let iconID = "adminBtnIcon";
  let btnID = "adminBtn";
  for (let i = 0; i < views.length; i++) {
    adminCurrentPage.innerHTML = pages[view];

    view == i
      ? views[i].classList.remove("hidden")
      : views[i].classList.add("hidden");

    if (view == i) {
      document.getElementById(btnID + i).classList.remove("border-border");
      document.getElementById(btnID + i).classList.remove("text-secondary");
      document.getElementById(btnID + i).classList.add("border-primary");
      document.getElementById(btnID + i).classList.add("text-primary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (!active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
        }_active.png`;
      }
    } else {
      document.getElementById(btnID + i).classList.remove("border-primary");
      document.getElementById(btnID + i).classList.remove("text-primary");
      document.getElementById(btnID + i).classList.add("border-border");
      document.getElementById(btnID + i).classList.add("text-secondary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
            .split("_")[0]
        }.png`;
      }

      burgerMenuIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
      offCanvasMobile.classList.toggle("-left-full");
      offCanvasMobile.classList.toggle("left-0");
    }
  }
}

//Super Admin Dashboard
function superAdminDashboardViewChanger(view) {
  console.log("View changed to: " + view);

  const adminDashboardCreateEvent = document.getElementById(
    "adminDashboardCreateEvent",
  );
  const adminDashboardOverview = document.getElementById(
    "adminDashboardOverview",
  );
  const adminDashboardManageEvents = document.getElementById(
    "adminDashboardManageEvents",
  );
  const adminDashboardManageGallery = document.getElementById(
    "adminDashboardManageGallery",
  );
  const adminDashboardManageFeedbacks = document.getElementById(
    "adminDashboardManageFeedbacks",
  );
  const adminDashboardManageSponsors = document.getElementById(
    "adminDashboardManageSponsors",
  );
  const adminDashboardManageUsers = document.getElementById(
    "adminDashboardManageUsers",
  );

  const views = [
    adminDashboardCreateEvent,
    adminDashboardOverview,
    adminDashboardManageEvents,
    adminDashboardManageUsers,
    adminDashboardManageGallery,
    adminDashboardManageFeedbacks,
    adminDashboardManageSponsors,
  ];

  adminCurrentPage = document.getElementById("adminCurrentPage");

  //BreadCrumb links to current page
  const pages = [
    "Create Event",
    "Overview",
    "Manage Events",
    "Manage Users",
    "Manage Gallery",
    "Manage Feedbacks",
    "Manage Sponsors",
  ];

  let iconID = "adminBtnIcon";
  let btnID = "adminBtn";
  for (let i = 0; i < views.length; i++) {
    adminCurrentPage.innerHTML = pages[view];

    view == i
      ? views[i].classList.remove("hidden")
      : views[i].classList.add("hidden");

    if (view == i) {
      document.getElementById(btnID + i).classList.remove("border-border");
      document.getElementById(btnID + i).classList.remove("text-secondary");
      document.getElementById(btnID + i).classList.add("border-primary");
      document.getElementById(btnID + i).classList.add("text-primary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (!active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
        }_active.png`;
      }
    } else {
      document.getElementById(btnID + i).classList.remove("border-primary");
      document.getElementById(btnID + i).classList.remove("text-primary");
      document.getElementById(btnID + i).classList.add("border-border");
      document.getElementById(btnID + i).classList.add("text-secondary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
            .split("_")[0]
        }.png`;
      }

      burgerMenuIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
      offCanvasMobile.classList.toggle("-left-full");
      offCanvasMobile.classList.toggle("left-0");
    }

    toggleMobileMenu();
  }
}

//Super Admin Dashboard

function studentDashboardViewChanger(view) {
  const studentDashboardOverview = document.getElementById(
    "studentDashboardOverview",
  );
  const studentDashboardManageEvents = document.getElementById(
    "studentDashboardManageEvents",
  );
  const studentDashboardManageGallery = document.getElementById(
    "studentDashboardManageGallery",
  );
  const studentDashboardManageFeedbacks = document.getElementById(
    "studentDashboardManageFeedbacks",
  );

  const views = [
    studentDashboardOverview,
    studentDashboardManageEvents,
    studentDashboardManageGallery,
    studentDashboardManageFeedbacks,
  ];

  const pages = ["Overview", "My Events", "My Media", "My Feedbacks"];
  const studentCurrentPage = document.getElementById("studentCurrentPage");

  let iconID = "studentBtnIcon";
  let btnID = "studentBtn";
  for (let i = 0; i < views.length; i++) {
    studentCurrentPage.innerHTML = pages[view];

    view == i
      ? views[i].classList.remove("hidden")
      : views[i].classList.add("hidden");

    if (view == i) {
      document.getElementById(btnID + i).classList.remove("border-border");
      document.getElementById(btnID + i).classList.remove("text-secondary");
      document.getElementById(btnID + i).classList.add("border-primary");
      document.getElementById(btnID + i).classList.add("text-primary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (!active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
        }_active.png`;
      }
    } else {
      document.getElementById(btnID + i).classList.remove("border-primary");
      document.getElementById(btnID + i).classList.remove("text-primary");
      document.getElementById(btnID + i).classList.add("border-border");
      document.getElementById(btnID + i).classList.add("text-secondary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
            .split("_")[0]
        }.png`;
      }

      burgerMenuIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
      offCanvasMobile.classList.toggle("-left-full");
      offCanvasMobile.classList.toggle("left-0");
    }
  }
}

//Sponsor Dashboard

function sponsorDashboardViewChanger(view) {
  const sponsorDashboardOverview = document.getElementById(
    "sponsorDashboardOverview",
  );
  const sponsorDashboardSponsorshipRequests = document.getElementById(
    "sponsorDashboardSponsorshipRequests",
  );
  const sponsorDashboardmanageSponsorships = document.getElementById(
    "sponsorDashboardmanageSponsorships",
  );
  const sponsorDashboardSettings = document.getElementById(
    "sponsorDashboardSettings",
  );

  const views = [
    sponsorDashboardOverview,
    sponsorDashboardSponsorshipRequests,
    sponsorDashboardmanageSponsorships,
    sponsorDashboardSettings,
  ];

  const pages = [
    "Overview",
    "Sponsorship Requests",
    "Manage Sponsorships",
    "Settings",
  ];
  const sponsorCurrentPage = document.getElementById("sponsorCurrentPage");

  let iconID = "sponsorBtnIcon";
  let btnID = "sponsorBtn";
  for (let i = 0; i < views.length; i++) {
    sponsorCurrentPage.innerHTML = pages[view];

    view == i
      ? views[i].classList.remove("hidden")
      : views[i].classList.add("hidden");

    if (view == i) {
      document.getElementById(btnID + i).classList.remove("border-border");
      document.getElementById(btnID + i).classList.remove("text-secondary");
      document.getElementById(btnID + i).classList.add("border-primary");
      document.getElementById(btnID + i).classList.add("text-primary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (!active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
        }_active.png`;
      }
    } else {
      document.getElementById(btnID + i).classList.remove("border-primary");
      document.getElementById(btnID + i).classList.remove("text-primary");
      document.getElementById(btnID + i).classList.add("border-border");
      document.getElementById(btnID + i).classList.add("text-secondary");

      let active = document
        .getElementById(iconID + i)
        .src.split("/")[6]
        .includes("_active.png");
      if (active) {
        document.getElementById(iconID + i).src = `./assets/icons/${
          document
            .getElementById(iconID + i)
            .src.split("/")[6]
            .split(".")[0]
            .split("_")[0]
        }.png`;
      }

      burgerMenuIcon.classList.toggle("hidden");
      closeIcon.classList.toggle("hidden");
      offCanvasMobile.classList.toggle("-left-full");
      offCanvasMobile.classList.toggle("left-0");
    }
  }
}
//Sponsor Dashboard

// function openNotificationPanel(){
//    notificationCenter.classList.remove("!hidden");
//    event.stopPropagation();
// }

// const notificationCenter = document.getElementById("notificationCenter");
// document.addEventListener('click', () => {
//     notificationCenter.classList.add("!hidden");
// });

function gotoDashboard(userRole) {
  if (userRole == "super admin") {
    window.location = "superAdminDashboard.php";
  } else if (userRole == "admin") {
    window.location = "adminDashboard.php";
  } else if (userRole == "internal student" || userRole == "external user") {
    window.location = "studentDashboard.php";
  } else if (userRole == "sponsor") {
    window.location = "sponsorDashboard.php";
  } else if (userRole == "staff member") {
    window.location = "staffDashboard.php";
  }
}

// ============================================
// AJAX Event Loading Logic (No Refresh)
// ============================================

let currentCategory = 0;
let currentPage = 1;

// Initial Load
document.addEventListener("DOMContentLoaded", () => {
  loadEvents();
});

function loadEvents(page = 1) {
  currentPage = page;
  const faculty = document.getElementById("facultyFilter").value;
  const department = document.getElementById("departmentFilter").value;
  const date = document.getElementById("eventDateSelector").value;
  const search = document.getElementById("eventSearchBar").value;

  const container = document.getElementById("eventsGridContainer");

  // Show Loading or Opacity
  container.style.opacity = "0.5";

  const xhr = new XMLHttpRequest();
  // Build URL
  let url = `loadEvents.php?page=${page}&category=${currentCategory}&faculty=${faculty}&department=${department}&date=${date}&search=${encodeURIComponent(search)}`;

  xhr.open("GET", url, true);
  xhr.onreadystatechange = function () {
    if (this.readyState === 4 && this.status === 200) {
      container.innerHTML = this.responseText;
      container.style.opacity = "1";
    }
  };
  xhr.send();
}

function facultyFilterChange(id) {
  // 1. Fetch Departments
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "backend/getDepartments.php?facultyID=" + id, true);
  xhr.onreadystatechange = function () {
    if (this.readyState === 4 && this.status === 200) {
      // Keep "Department" as the first option so the filter can be cleared
      document.getElementById("departmentFilter").innerHTML =
        '<option value="0">Department</option>' + this.responseText;
      // 2. Load Events after departments are updated
      loadEvents(1);
    }
  };
  xhr.send();
}

function departmentFilterChange(id) {
  loadEvents(1);
}

function dateFilterChange(date) {
  loadEvents(1);
}

function searchEvent() {
  loadEvents(1);
}

// Debounce Search Input (Optional but good UX)
document
  .getElementById("eventSearchBar")
  .addEventListener("keyup", function (e) {
    if (e.key === "Enter") searchEvent();
  });

function categoryFilter(categoryId) {
  currentCategory = categoryId;

  // Visual update for category pills
  const allPills = document.querySelectorAll(".category-pill"); // Need to add class in PHP
  allPills.forEach((pill) => {
    // Reset styles
    pill.classList.remove("bg-orange-100", "text-primary");
    pill.classList.add(
      "bg-white",
      "text-gray-600",
      "border",
      "border-gray-200",
    );
  });

  // Active Style
  const activePill = document.getElementById("cat" + categoryId);
  if (activePill) {
    activePill.classList.remove(
      "bg-white",
      "text-gray-600",
      "border",
      "border-gray-200",
    );
    activePill.classList.add("bg-orange-100", "text-primary");
  }

  loadEvents(1);
}

function clearFilters() {
  currentCategory = 0;
  document.getElementById("facultyFilter").value = "0";
  document.getElementById("departmentFilter").value = "0";
  document.getElementById("eventDateSelector").value = "";
  document.getElementById("eventSearchBar").value = "";

  // Reset Category Visuals
  categoryFilter(0); // This calls loadEvents(1) internally
}

function changePage(page) {
  loadEvents(page);
  // Smooth scroll to top of grid
  document
    .getElementById("eventsGridContainer")
    .scrollIntoView({ behavior: "smooth" });
}

function eventLoader(page) {
  // Handle the event when a specific page is loaded
  console.log("Event loaded for page:", page);
}

function viewEventDetailsPage(eventID) {
  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (this.readyState === 4 && this.status === 200) {
      console.log("Event Details fetched for event ID:", eventID);
      window.location = "eventReview.php?eventId=" + eventID;
    }
  };
  request.open("GET", "eventReview.php?eventId=" + eventID, true);
  request.send();
}

function viewEventPayment(eventId) {
  window.location = "paidEventPage.php?eventId=" + eventId;
}

function downloadTicket(eventId) {
  window.location = "ticketReview.php?eventId=" + eventId;
}

function downloadTKT() {
  alert("Ticket Downloaded Successfully!");
}
