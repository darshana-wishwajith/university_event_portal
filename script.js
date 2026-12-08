function gotoLogin() {
  window.location = "signin.php";
}

const burgerMenuIcon = document.getElementById("burgerMenuIcon");
const closeIcon = document.getElementById("closeIcon");
const offCanvasMobile = document.getElementById("offCanvasMobile");
const mobileNav = document.getElementById("mobileNav");

function toggleMobileMenu() {
  burgerMenuIcon.classList.toggle("hidden");
  closeIcon.classList.toggle("hidden");

  // Old dashboard menus slide in from the left, the new navbar menu just shows or hides
  if (offCanvasMobile.classList.contains("-left-full") || offCanvasMobile.classList.contains("left-0")) {
    offCanvasMobile.classList.toggle("-left-full");
    offCanvasMobile.classList.toggle("left-0");
  } else {
    offCanvasMobile.classList.toggle("hidden");
  }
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
// Popups (modals) used by many pages
// ============================================

// Show a popup by its id
function openModal(id) {
  const modal = document.getElementById(id);
  modal.classList.remove("hidden");
  modal.classList.add("flex");
  document.body.classList.add("overflow-hidden");
}

// Hide a popup by its id
function closeModal(id) {
  const modal = document.getElementById(id);
  modal.classList.add("hidden");
  modal.classList.remove("flex");
  document.body.classList.remove("overflow-hidden");
}

// Close any open popup with the Escape key
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape") {
    document.querySelectorAll("[data-modal].flex").forEach(function (modal) {
      closeModal(modal.id);
    });
  }
});

// Show an announcement card's full text in the announcement popup
function openAnnouncement(card) {
  document.getElementById("announcementTitle").textContent = card.dataset.title;
  document.getElementById("announcementDate").textContent = card.dataset.date;
  document.getElementById("announcementBody").textContent = card.dataset.body;

  const image = document.getElementById("announcementImage");
  if (card.dataset.image) {
    image.src = card.dataset.image;
    image.classList.remove("hidden");
  } else {
    image.classList.add("hidden");
  }

  openModal("announcementModal");
}
