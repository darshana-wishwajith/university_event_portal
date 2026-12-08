// Super admin pages: users and admins.
// sendToServer(), openModal() and showErrors() come from api/dashboard.js and api/admin.js

// ---------- Users ----------

// Email of the person shown in the drawer
let drawerEmail = "";

// Fill the drawer with the person's details and open it
function openUserDrawer(button) {
  const person = JSON.parse(button.dataset.user);
  drawerEmail = person.email;

  // First letters of the first two words, like "KP"
  const words = person.name.split(" ");
  document.getElementById("drawerInitials").textContent = (words[0][0] + (words[1] ? words[1][0] : "")).toUpperCase();
  document.getElementById("drawerName").textContent = person.name;
  document.getElementById("drawerEmail").textContent = person.email;

  // Same colours as the badge() helper in PHP
  const styles = { 1: "success", 2: "neutral", 3: "warning" };
  document.getElementById("drawerBadge").innerHTML =
    '<span class="badge badge-' + styles[person.status] + '"><span class="badge-dot"></span>' + person.statusName + "</span>";

  // One row for each fact
  const facts = document.getElementById("drawerFacts");
  facts.innerHTML = "";
  for (const label in person.facts) {
    const row = document.createElement("div");
    row.className = "flex justify-between gap-4 py-2 border-b border-neutral-100";
    const term = document.createElement("dt");
    term.className = "text-neutral-500";
    term.textContent = label;
    const value = document.createElement("dd");
    value.className = "font-medium text-neutral-900 text-right";
    value.textContent = person.facts[label] === null ? "-" : person.facts[label];
    row.append(term, value);
    facts.append(row);
  }

  document.getElementById("drawerRole").value = person.role;

  // Status 1 = active, 2 = inactive, 3 = sponsor waiting for approval
  document.getElementById("deactivateBtn").classList.toggle("hidden", person.status != 1);
  document.getElementById("activateBtn").classList.toggle("hidden", person.status == 1);
  document.getElementById("activateText").textContent = person.status == 3 ? "Approve" : "Activate";

  openModal("userDrawer");
}

// Send one action about the person in the drawer, then reload the list
function manageUser(data, button, loadingText) {
  data.email = drawerEmail;
  setButtonLoading(button, true, loadingText);
  sendToServer("backend/userManageProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      alert(result.message);
      location.reload();
    } else {
      showErrors(result);
    }
  });
}

function changeUserRole(button) {
  manageUser({ action: "role", role: document.getElementById("drawerRole").value }, button, "Saving...");
}

function resetUserPassword(button) {
  if (confirm("Email a new temporary password to " + drawerEmail + "?")) {
    manageUser({ action: "resetPassword" }, button, "Sending...");
  }
}

// status 1 = activate (or approve), 2 = deactivate
function setUserStatus(status, button) {
  manageUser({ action: "status", status: status }, button, "Saving...");
}

function addStaffUser(button) {
  const fields = ["newFname", "newLname", "newEmail", "newPhone", "newDob"];
  fields.forEach(clearFieldError);

  const data = {
    action: "addStaff",
    fname: document.getElementById("newFname").value,
    lname: document.getElementById("newLname").value,
    email: document.getElementById("newEmail").value,
    phone: document.getElementById("newPhone").value,
    dob: document.getElementById("newDob").value,
    gender: document.getElementById("newGender").value,
    faculty: document.getElementById("newFaculty").value,
  };

  setButtonLoading(button, true, "Creating...");
  sendToServer("backend/userManageProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      alert(result.message);
      location.reload();
    } else {
      showErrors(result);
    }
  });
}

// ---------- Admins ----------

// active = 1 switches the admin on, 0 switches them off
function setAdminActive(email, active, button) {
  if (active == 0 && !confirm("Switch off this admin? They won't be able to sign in until you switch them on again.")) {
    return;
  }
  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/adminManageProcess.php", { action: "active", email: email, active: active }, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      location.reload();
    } else {
      alert(result.message);
    }
  });
}

function addAdmin(button) {
  ["adminName", "adminEmail", "adminUnit"].forEach(clearFieldError);
  const data = {
    action: "add",
    name: document.getElementById("adminName").value,
    email: document.getElementById("adminEmail").value,
    unit: document.getElementById("adminUnit").value,
  };

  setButtonLoading(button, true, "Saving...");
  sendToServer("backend/adminManageProcess.php", data, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      alert(result.message);
      location.reload();
    } else {
      showErrors(result);
    }
  });
}
