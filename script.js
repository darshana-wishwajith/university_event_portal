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

// ============================================
// Form helpers used by the sign in, register and password pages
// ============================================

// Show a red message under an input and give the input a red border
function setFieldError(inputId, message) {
  const input = document.getElementById(inputId);
  const error = document.getElementById(inputId + "Error");
  input.classList.add("input-error");
  error.textContent = message;
  error.classList.remove("hidden");
}

// Remove the red message and border from an input
function clearFieldError(inputId) {
  const input = document.getElementById(inputId);
  const error = document.getElementById(inputId + "Error");
  input.classList.remove("input-error");
  if (error) {
    error.classList.add("hidden");
  }
}

// Show the message box above a form (made by formAlert() in PHP)
function showFormAlert(id, title, text) {
  const alertBox = document.getElementById(id);
  alertBox.querySelector("[data-title]").textContent = title;
  alertBox.querySelector("[data-text]").textContent = text;
  alertBox.classList.remove("hidden");
}

// Hide the message box above a form
function hideFormAlert(id) {
  document.getElementById(id).classList.add("hidden");
}

// Show or hide the text in a password input when the eye button is clicked
function togglePassword(inputId, button) {
  const input = document.getElementById(inputId);
  const isHidden = input.type == "password";

  input.type = isHidden ? "text" : "password";
  button.querySelector(".eye-open").classList.toggle("hidden", isHidden);
  button.querySelector(".eye-closed").classList.toggle("hidden", !isHidden);
  button.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
}

// Give a password a score from 0 to 4
function passwordScore(password) {
  let score = 0;
  if (password.length >= 8) score++;
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
  if (/[0-9]/.test(password)) score++;
  if (/[^A-Za-z0-9]/.test(password)) score++;
  return score;
}

// Fill the strength bars under a password input
function passwordStrength(inputId) {
  const password = document.getElementById(inputId).value;
  const bars = document.getElementById(inputId + "Meter").children;
  const label = document.getElementById(inputId + "Strength");
  const score = passwordScore(password);

  // Words and colours for each score
  const names = ["Too short", "Weak password", "Fair password", "Good password", "Strong password"];
  const colors = ["bg-danger-500", "bg-danger-500", "bg-warning-500", "bg-success-500", "bg-success-500"];
  const textColors = ["text-danger-700", "text-danger-700", "text-warning-700", "text-success-700", "text-success-700"];

  for (let i = 0; i < bars.length; i++) {
    bars[i].className = "h-1 flex-1 rounded-full " + (i < score ? colors[score] : "bg-neutral-200");
  }

  if (password == "") {
    label.className = "mt-1.5 text-xs text-neutral-500";
    label.textContent = "At least 8 characters with a number and a symbol.";
  } else {
    label.className = "mt-1.5 text-xs " + textColors[score];
    label.textContent = names[score];
  }
}

// Show the loading text on a button while waiting for the server
function setButtonLoading(button, isLoading, text) {
  if (isLoading) {
    button.dataset.text = button.innerHTML;
    button.innerHTML = text;
    button.disabled = true;
  } else {
    button.innerHTML = button.dataset.text;
    button.disabled = false;
  }
}

// ============================================
// Tickets
// Pages with a ticket also load these libraries from a CDN:
// qrcode.min.js (QR codes), html2canvas and jsPDF (download as PDF)
// ============================================

// Draw a QR code in every ticket on the page. The QR holds the ticket code.
function drawTicketQRCodes() {
  document.querySelectorAll(".ticket-qr").forEach(function (box) {
    box.innerHTML = "";
    new QRCode(box, {
      text: box.dataset.code,
      width: 128,
      height: 128,
      colorDark: "#232220",
      colorLight: "#ffffff",
    });
  });
}

// Save the ticket on the page as a PDF file
function downloadTicket(button) {
  // Pages with many tickets put each one in a box with data-ticket-wrap
  const wrap = button.closest("[data-ticket-wrap]");
  const ticket = wrap ? wrap.querySelector(".ticket") : document.querySelector(".ticket");
  const code = ticket.querySelector(".ticket-qr").dataset.code;
  setButtonLoading(button, true, "Preparing PDF...");

  // Take a picture of the ticket, then put the picture in a PDF page
  html2canvas(ticket, { scale: 2, backgroundColor: "#ffffff" }).then(function (canvas) {
    const pdf = new jspdf.jsPDF({ orientation: "landscape", unit: "px", format: [canvas.width / 2 + 40, canvas.height / 2 + 40] });
    pdf.addImage(canvas.toDataURL("image/png"), "PNG", 20, 20, canvas.width / 2, canvas.height / 2);
    pdf.save(code + ".pdf");
    setButtonLoading(button, false);
  });
}

// ============================================
// Dashboards
// ============================================

// Open or close the sidebar on small screens
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("-translate-x-full");
  document.getElementById("sidebarScrim").classList.toggle("hidden");
}
