// Actions used on the dashboard pages (student, staff and sponsor)

// Send data to a backend file and give the JSON answer to the callback function.
// data can be a normal object or a FormData (for files).
function sendToServer(url, data, callback) {
  let formData = data;
  if (!(data instanceof FormData)) {
    formData = new FormData();
    for (const key in data) {
      formData.append(key, data[key]);
    }
  }

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (this.readyState == 4) {
      if (this.status == 200) {
        callback(JSON.parse(this.responseText));
      } else {
        callback({ success: false, message: "Something went wrong. Please try again." });
      }
    }
  };
  request.open("POST", url, true);
  request.send(formData);
}

// ---------- Feedback popup ----------
let feedbackEventId = 0;
let feedbackRating = 0;

function openFeedback(eventId, eventName) {
  feedbackEventId = eventId;
  document.getElementById("feedbackEventName").textContent = eventName;
  document.getElementById("feedbackText").value = "";
  setRating(0);
  clearFieldError("feedbackText");
  document.getElementById("ratingError").classList.add("hidden");
  openModal("feedbackModal");
}

// Colour the stars up to the one that was clicked
function setRating(stars) {
  feedbackRating = stars;
  document.querySelectorAll("#starRow .star").forEach(function (star, index) {
    star.classList.toggle("text-warning-500", index < stars);
    star.classList.toggle("text-neutral-300", index >= stars);
  });
}

function sendFeedback() {
  const button = document.getElementById("feedbackBtn");
  const ratingError = document.getElementById("ratingError");
  clearFieldError("feedbackText");
  ratingError.classList.add("hidden");

  const data = {
    eventId: feedbackEventId,
    rating: feedbackRating,
    text: document.getElementById("feedbackText").value,
    visibility: document.querySelector('input[name="visibility"]:checked').value,
  };

  setButtonLoading(button, true, "Sending...");
  sendToServer("backend/feedbackProcess.php", data, function (result) {
    setButtonLoading(button, false);

    if (result.success) {
      closeModal("feedbackModal");
      alert(result.message);
      location.reload();
    } else if (result.errors) {
      if (result.errors.rating) {
        ratingError.textContent = result.errors.rating;
        ratingError.classList.remove("hidden");
      }
      if (result.errors.feedbackText) {
        setFieldError("feedbackText", result.errors.feedbackText);
      }
    } else {
      alert(result.message);
    }
  });
}

// ---------- Upload popup ----------
let uploadEventId = 0;

function openUpload(eventId, eventName) {
  uploadEventId = eventId;
  document.getElementById("uploadEventName").textContent = eventName;
  document.getElementById("mediaFiles").value = "";
  showChosenFiles();
  openModal("uploadModal");
}

// List the chosen files with their size
function showChosenFiles() {
  const files = document.getElementById("mediaFiles").files;
  const list = document.getElementById("chosenFiles");
  document.getElementById("mediaFilesError").classList.add("hidden");
  list.innerHTML = "";

  for (let i = 0; i < files.length; i++) {
    const sizeMB = (files[i].size / 1024 / 1024).toFixed(1);
    const row = document.createElement("div");
    row.className = "flex items-center gap-3 p-3 rounded-xl border border-neutral-200";
    row.innerHTML = '<span class="flex-1 min-w-0"><span class="block text-sm font-semibold text-neutral-900 truncate"></span><span class="block text-xs text-neutral-500">' + sizeMB + " MB</span></span>";
    // textContent keeps strange file names from breaking the page
    row.querySelector("span span").textContent = files[i].name;
    list.appendChild(row);
  }

  document.getElementById("uploadBtnText").textContent = files.length > 0 ? "Submit " + files.length + " file" + (files.length == 1 ? "" : "s") : "Submit files";
}

function uploadMedia() {
  const files = document.getElementById("mediaFiles").files;
  const error = document.getElementById("mediaFilesError");
  const button = document.getElementById("uploadBtn");

  if (files.length == 0) {
    error.textContent = "Choose at least one file.";
    error.classList.remove("hidden");
    return;
  }

  const formData = new FormData();
  formData.append("eventId", uploadEventId);
  for (let i = 0; i < files.length; i++) {
    formData.append("media[]", files[i]);
  }

  setButtonLoading(button, true, "Uploading...");
  sendToServer("backend/uploadMediaProcess.php", formData, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      closeModal("uploadModal");
      alert(result.message);
    } else {
      error.textContent = result.message;
      error.classList.remove("hidden");
    }
  });
}

// ---------- Cancel registration popup ----------
let cancelEventId = 0;

function openCancel(eventId, eventName, isPaid) {
  cancelEventId = eventId;
  let text = "You'll lose your seat at " + eventName + ".";
  if (isPaid) {
    text += " Paid tickets are refunded within 5 working days (simulated).";
  }
  document.getElementById("cancelText").textContent = text;
  openModal("cancelModal");
}

function cancelRegistration() {
  const button = document.getElementById("cancelBtn");
  setButtonLoading(button, true, "Cancelling...");

  sendToServer("backend/cancelRegistrationProcess.php", { eventId: cancelEventId }, function (result) {
    setButtonLoading(button, false);
    closeModal("cancelModal");
    if (result.success) {
      location.reload();
    } else {
      alert(result.message);
    }
  });
}

// ---------- Notifications ----------
function markAllRead(button) {
  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/notificationProcess.php", { action: "readAll" }, function () {
    location.reload();
  });
}

// ---------- Staff invitations ----------
let openInvitationId = 0;

// Fill the details popup with the data saved on the clicked button
function openInvitation(button) {
  const invitation = JSON.parse(button.dataset.invitation);
  openInvitationId = invitation.id;

  document.getElementById("invitationEvent").textContent = invitation.event;
  document.getElementById("invitationFrom").textContent = invitation.from;
  document.getElementById("invitationRole").textContent = invitation.role;
  document.getElementById("invitationDate").textContent = invitation.date;
  document.getElementById("invitationTime").textContent = invitation.time;
  document.getElementById("invitationVenue").textContent = invitation.venue;
  document.getElementById("invitationMessage").textContent = invitation.message || "No message.";

  // Answered invitations can only be read, not changed
  const note = document.getElementById("invitationNote");
  const isWaiting = invitation.status == "invited";
  note.value = invitation.note || "";
  note.disabled = !isWaiting;
  document.getElementById("invitationButtons").classList.toggle("hidden", !isWaiting);
  clearFieldError("invitationNote");

  openModal("invitationModal");
}

// Accept or decline. The note box only exists on the Invitations page
function answerInvitation(invitationId, answer, button) {
  const note = document.getElementById("invitationNote");
  const data = { invitationId: invitationId, answer: answer, note: note ? note.value : "" };

  setButtonLoading(button, true, answer == "accepted" ? "Accepting..." : "Declining...");
  sendToServer("backend/invitationProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else if (result.errors) {
      for (const field in result.errors) {
        setFieldError(field, result.errors[field]);
      }
    } else {
      alert(result.message);
    }
  });
}

// ---------- Sponsor proposals ----------

// Save a draft or submit the proposal form. A FormData is used because it can carry the file.
function saveProposal(action, button) {
  ["proposalEvent", "amount", "offer", "returnRequest", "attachment"].forEach(clearFieldError);
  hideFormAlert("proposalAlert");

  const formData = new FormData();
  formData.append("action", action);
  formData.append("sponsorshipId", document.getElementById("sponsorshipId").value);
  formData.append("eventId", document.getElementById("proposalEvent").value);
  formData.append("amount", document.getElementById("amount").value);
  formData.append("type", document.getElementById("sponsorshipType").value);
  formData.append("offer", document.getElementById("offer").value);
  formData.append("returnRequest", document.getElementById("returnRequest").value);

  const file = document.getElementById("attachment").files[0];
  if (file) {
    formData.append("attachment", file);
  }

  setButtonLoading(button, true, action == "draft" ? "Saving..." : "Sending...");
  sendToServer("backend/proposalProcess.php", formData, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      window.location = result.redirect;
    } else if (result.errors) {
      for (const field in result.errors) {
        setFieldError(field, result.errors[field]);
      }
      showFormAlert("proposalAlert", "Check the form", "Some details need fixing before we can save.");
    } else {
      alert(result.message);
    }
  });
}

// Withdraw a proposal from the popup
function withdrawProposal(sponsorshipId) {
  const button = document.getElementById("withdrawBtn");
  setButtonLoading(button, true, "Withdrawing...");
  sendToServer("backend/proposalProcess.php", { action: "withdraw", sponsorshipId: sponsorshipId }, function (result) {
    setButtonLoading(button, false);
    closeModal("withdrawModal");
    if (result.success) {
      location.reload();
    } else {
      alert(result.message);
    }
  });
}

// ---------- Messages (sponsors and admins) ----------
function sendChatMessage(sponsorshipId) {
  const button = document.getElementById("sendMessageBtn");
  const message = document.getElementById("chatMessage").value;
  clearFieldError("chatMessage");

  setButtonLoading(button, true, "Sending...");
  sendToServer("backend/messageProcess.php", { sponsorshipId: sponsorshipId, message: message }, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else if (result.errors) {
      setFieldError("chatMessage", result.errors.chatMessage);
    } else {
      alert(result.message);
    }
  });
}
