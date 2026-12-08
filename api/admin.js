// Admin and super admin dashboard pages.
// sendToServer(), openModal() and the form helpers come from script.js and api/dashboard.js

// Show the errors under the fields, or a pop-up message when there is no field
function showErrors(result) {
  if (result.errors) {
    for (const field in result.errors) {
      setFieldError(field, result.errors[field]);
    }
  } else {
    alert(result.message);
  }
}

// ---------- Events ----------
let deleteEventId = 0;

function askDeleteEvent(eventId, eventName) {
  deleteEventId = eventId;
  document.getElementById("deleteEventModalText").textContent =
    eventName + " will be removed. Events that already have registrations, sponsors or media can't be deleted.";
  openModal("deleteEventModal");
}

function deleteEvent() {
  const button = document.getElementById("deleteEventModalBtn");
  setButtonLoading(button, true, "Deleting...");
  sendToServer("backend/eventProcess.php", { action: "delete", eventId: deleteEventId }, function (result) {
    setButtonLoading(button, false);
    closeModal("deleteEventModal");
    if (result.success) {
      window.location = result.redirect;
    } else {
      alert(result.message);
    }
  });
}

// Show the chosen poster before it is uploaded
function showPosterPreview(input) {
  if (input.files.length == 0) {
    return;
  }
  const preview = document.getElementById("posterPreview");
  preview.src = URL.createObjectURL(input.files[0]);
  preview.classList.remove("hidden");
}

// Save the event form. publish = 1 publishes it, 0 keeps it as a draft
// Load the departments of the chosen faculty into the event form
function loadEventDepartments(facultyId) {
  const department = document.getElementById("department");

  if (facultyId == 0) {
    department.innerHTML = '<option value="0">Pick a faculty first</option>';
    department.disabled = true;
    return;
  }

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      department.innerHTML = '<option value="0">Whole faculty</option>' + request.responseText;
      department.disabled = false;
    }
  };
  request.open("GET", "backend/getDepartments.php?facultyID=" + facultyId, true);
  request.send();
}

function saveEvent(publish, button) {
  const fields = ["eventName", "category", "department", "description", "eventDate", "startTime", "endTime", "venue", "ticketPrice", "capacity", "deadline", "budgetGoal", "poster"];
  fields.forEach(clearFieldError);
  hideFormAlert("eventAlert");

  const formData = new FormData();
  formData.append("action", "save");
  formData.append("publish", publish);
  formData.append("eventId", document.getElementById("eventId").value);
  formData.append("name", document.getElementById("eventName").value);
  formData.append("category", document.getElementById("category").value);
  formData.append("faculty", document.getElementById("faculty").value);
  formData.append("department", document.getElementById("department").value);
  formData.append("description", document.getElementById("description").value);
  formData.append("date", document.getElementById("eventDate").value);
  formData.append("startTime", document.getElementById("startTime").value);
  formData.append("endTime", document.getElementById("endTime").value);
  formData.append("venue", document.getElementById("venue").value);
  formData.append("pricing", document.getElementById("pricing").value);
  formData.append("ticketPrice", document.getElementById("ticketPrice").value);
  formData.append("capacity", document.getElementById("capacity").value);
  formData.append("deadline", document.getElementById("deadline").value);
  formData.append("budgetGoal", document.getElementById("budgetGoal").value);
  formData.append("openToExternal", document.getElementById("openToExternal").checked ? 1 : 2);

  const poster = document.getElementById("poster").files[0];
  if (poster) {
    formData.append("poster", poster);
  }

  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/eventProcess.php", formData, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      window.location = result.redirect;
    } else {
      showErrors(result);
      if (result.errors) {
        showFormAlert("eventAlert", "Check the form", "Some details need fixing before the event can be saved.");
        window.scrollTo({ top: 0, behavior: "smooth" });
      }
    }
  });
}

// ---------- Invite staff ----------

// Hide the staff rows that don't match the search
function filterStaff(text) {
  text = text.toLowerCase();
  document.querySelectorAll(".staff-row").forEach(function (row) {
    row.classList.toggle("hidden", !row.dataset.search.includes(text));
  });
}

// Show "Send 2 invitations" on the button
function countInvites() {
  const count = document.querySelectorAll('#inviteModal input[type="checkbox"]:checked').length;
  document.getElementById("sendInvitesText").textContent =
    count == 0 ? "Send invitations" : "Send " + count + " invitation" + (count == 1 ? "" : "s");
}

function sendInvitations() {
  const button = document.getElementById("sendInvitesBtn");
  clearFieldError("inviteStaff");

  // Join the ticked emails with commas
  const emails = [];
  document.querySelectorAll('#inviteModal input[type="checkbox"]:checked').forEach(function (box) {
    emails.push(box.value);
  });

  const data = {
    eventId: document.getElementById("inviteEventId").value,
    emails: emails.join(","),
    role: document.getElementById("inviteRole").value,
    message: document.getElementById("inviteMessage").value,
  };

  setButtonLoading(button, true, "Sending...");
  sendToServer("backend/inviteStaffProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      alert(result.message);
      location.reload();
    } else {
      showErrors(result);
    }
  });
}

// ---------- Participants ----------
function toggleCheckIn(eventId, email, button) {
  sendToServer("backend/checkInProcess.php", { eventId: eventId, email: email }, function (result) {
    if (!result.success) {
      alert(result.message);
      return;
    }
    // Change the button without reloading the page
    button.classList.toggle("btn-success", result.checkedIn == 1);
    button.classList.toggle("btn-outline", result.checkedIn == 0);
    button.textContent = result.checkedIn == 1 ? "Checked in" : "Check in";
  });
}

// ---------- Feedback ----------
let reviewFeedbackId = 0;

function openFeedbackReview(button) {
  const feedback = JSON.parse(button.dataset.feedback);
  reviewFeedbackId = feedback.id;

  document.getElementById("reviewSub").textContent = feedback.event + " · submitted " + feedback.date;
  document.getElementById("reviewName").textContent = feedback.name;
  document.getElementById("reviewRole").textContent = feedback.role;
  document.getElementById("reviewStars").textContent = "★".repeat(feedback.rating) + "☆".repeat(5 - feedback.rating);
  document.getElementById("reviewContent").textContent = feedback.content;
  document.getElementById("reviewVisibility").textContent = feedback.visibility;
  document.getElementById("reviewAttendance").textContent = feedback.attendance;

  // Hide the button for the status it already has
  document.getElementById("approveFeedbackBtn").classList.toggle("hidden", feedback.status == "approved");
  document.getElementById("rejectFeedbackBtn").classList.toggle("hidden", feedback.status == "rejected");

  openModal("reviewModal");
}

function moderateFeedback(decision, button) {
  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/feedbackModerationProcess.php", { feedbackId: reviewFeedbackId, decision: decision }, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else {
      alert(result.message);
    }
  });
}

// ---------- Sponsorships ----------
function decideSponsorship(sponsorshipId, decision, button) {
  clearFieldError("decisionNote");
  const data = {
    sponsorshipId: sponsorshipId,
    decision: decision,
    note: document.getElementById("decisionNote").value,
  };

  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/sponsorshipDecisionProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      // Go back to the list without the popup
      const url = new URL(window.location.href);
      url.searchParams.delete("id");
      window.location = url.toString();
    } else {
      showErrors(result);
    }
  });
}

// ---------- Gallery ----------
function countSelectedMedia() {
  document.getElementById("selectedCount").textContent = document.querySelectorAll(".media-check:checked").length;
}

function moderateMedia(action, button) {
  const ids = [];
  document.querySelectorAll(".media-check:checked").forEach(function (box) {
    ids.push(box.value);
  });
  if (ids.length == 0) {
    alert("Tick at least one photo or video first.");
    return;
  }

  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/galleryProcess.php", { action: action, ids: ids.join(",") }, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else {
      alert(result.message);
    }
  });
}

function showGalleryFiles(input) {
  document.getElementById("galleryFileNames").textContent = input.files.length + " file" + (input.files.length == 1 ? "" : "s") + " chosen";
  document.getElementById("galleryUploadText").textContent = "Upload " + input.files.length + " file" + (input.files.length == 1 ? "" : "s");
}

function uploadGalleryMedia() {
  const button = document.getElementById("galleryUploadBtn");
  clearFieldError("galleryFiles");

  const formData = new FormData();
  formData.append("action", "upload");
  formData.append("eventId", document.getElementById("uploadEvent").value);
  formData.append("publishNow", document.getElementById("publishNow").checked ? 1 : 0);
  const files = document.getElementById("galleryFiles").files;
  for (let i = 0; i < files.length; i++) {
    formData.append("media[]", files[i]);
  }

  setButtonLoading(button, true, "Uploading...");
  sendToServer("backend/galleryProcess.php", formData, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else {
      showErrors(result);
    }
  });
}

// ---------- Announcements ----------

// Open the popup empty (button = null) or filled with an announcement to edit
function editAnnouncement(button) {
  ["announcementTitle", "announcementBody", "announcementDate"].forEach(clearFieldError);
  const announcement = button ? JSON.parse(button.dataset.announcement) : null;

  document.getElementById("announcementHeading").textContent = announcement ? "Edit announcement" : "New announcement";
  document.getElementById("announcementId").value = announcement ? announcement.id : 0;
  document.getElementById("announcementTitle").value = announcement ? announcement.title : "";
  document.getElementById("announcementBody").value = announcement ? announcement.body : "";
  document.getElementById("announcementCategory").value = announcement ? announcement.category : "General";
  document.getElementById("announcementAudience").value = announcement ? announcement.audience : "everyone";
  // Today's date as YYYY-MM-DD for a new announcement
  document.getElementById("announcementDate").value = announcement ? announcement.date : new Date().toISOString().slice(0, 10);

  openModal("announcementModal");
}

// draft = 1 saves a draft, 0 publishes (or schedules for a future date)
function saveAnnouncement(draft, button) {
  ["announcementTitle", "announcementBody", "announcementDate"].forEach(clearFieldError);
  const data = {
    action: "save",
    draft: draft,
    announcementId: document.getElementById("announcementId").value,
    title: document.getElementById("announcementTitle").value,
    body: document.getElementById("announcementBody").value,
    category: document.getElementById("announcementCategory").value,
    audience: document.getElementById("announcementAudience").value,
    date: document.getElementById("announcementDate").value,
  };

  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/announcementProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else {
      showErrors(result);
    }
  });
}

let deleteAnnouncementId = 0;

function askDeleteAnnouncement(announcementId) {
  deleteAnnouncementId = announcementId;
  openModal("deleteAnnouncementModal");
}

function deleteAnnouncement() {
  const button = document.getElementById("deleteAnnouncementModalBtn");
  setButtonLoading(button, true, "Deleting...");
  sendToServer("backend/announcementProcess.php", { action: "delete", announcementId: deleteAnnouncementId }, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else {
      alert(result.message);
    }
  });
}
