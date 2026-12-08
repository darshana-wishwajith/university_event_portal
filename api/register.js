// Register page: a form in 2 steps
// Step 1 = about you, Step 2 = faculty details and password

// Fields on each step (used to know which step has an error from the server)
const step1Fields = ["fname", "lname", "regemail", "dob"];

// The account type that is picked: 2 = student, 3 = external, 5 = sponsor
function selectedUserType() {
  return document.querySelector('input[name="usertype"]:checked').value;
}

// Change the form when the account type changes
function userTypeChange() {
  const isStudent = selectedUserType() == 2;

  // Only students have a faculty, department and registration number
  document.getElementById("studentFields").classList.toggle("hidden", !isStudent);
  document.getElementById("regNumberField").classList.toggle("hidden", !isStudent);
  document.getElementById("whatsappField").classList.toggle("col-span-2", !isStudent);
  document.getElementById("organisationField").classList.toggle("hidden", selectedUserType() != 5);

  // Students use their university email, others can use any email
  document.getElementById("emailLabel").textContent = isStudent ? "University email" : "Email address";
  document.getElementById("emailHelper").classList.toggle("hidden", !isStudent);
  document.getElementById("regemail").placeholder = isStudent ? "itt2023123@tec.rjt.ac.lk" : "you@example.com";
}

// Show step 1 or step 2
function showStep(step) {
  document.getElementById("step1").classList.toggle("hidden", step != 1);
  document.getElementById("step1").classList.toggle("flex", step == 1);
  document.getElementById("step2").classList.toggle("hidden", step != 2);
  document.getElementById("step2").classList.toggle("flex", step == 2);

  document.getElementById("stepBar2").className = "h-1 flex-1 rounded-full " + (step == 2 ? "bg-primary-600" : "bg-neutral-200");
  document.getElementById("stepText").textContent = step == 1 ? "Step 1 of 2 · About you" : "Step 2 of 2 · Academic details and password";
}

// Check the step 1 fields before moving on
function goToStep2() {
  let hasError = false;
  step1Fields.forEach(clearFieldError);

  if (document.getElementById("fname").value.trim().length < 2) {
    setFieldError("fname", "Enter your first name.");
    hasError = true;
  }
  if (document.getElementById("lname").value.trim().length < 2) {
    setFieldError("lname", "Enter your last name.");
    hasError = true;
  }
  const email = document.getElementById("regemail").value.trim();
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    setFieldError("regemail", "Enter a valid email address.");
    hasError = true;
  }
  if (document.getElementById("dob").value == "") {
    setFieldError("dob", "Enter your date of birth.");
    hasError = true;
  }

  if (!hasError) {
    showStep(2);
  }
}

function goToStep1() {
  showStep(1);
}

// Load the departments of the chosen faculty into the department list
function loadDepartments(facultyID) {
  const department = document.getElementById("department");

  if (facultyID == "") {
    department.innerHTML = '<option value="">Select a faculty first</option>';
    department.disabled = true;
    return;
  }

  department.innerHTML = "<option>Loading...</option>";
  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      department.innerHTML = '<option value="">Select your department</option>' + this.responseText;
      department.disabled = false;
    }
  };
  request.open("GET", "backend/getDepartments.php?facultyID=" + facultyID, true);
  request.send();
}

// Send the whole form to the server
function register() {
  const allFields = ["fname", "lname", "regemail", "dob", "faculty", "department", "regnumber", "organisation", "wanumber", "regPassword", "agreement"];
  allFields.forEach(function (id) {
    if (document.getElementById(id + "Error")) {
      clearFieldError(id);
    }
  });
  hideFormAlert("formAlert");

  if (!document.getElementById("agreement").checked) {
    setFieldError("agreement", "You must agree to the terms and privacy policy.");
    return;
  }

  const registerBtn = document.getElementById("registerBtn");

  const formData = new FormData();
  formData.append("usertype", selectedUserType());
  formData.append("fname", document.getElementById("fname").value);
  formData.append("lname", document.getElementById("lname").value);
  formData.append("dob", document.getElementById("dob").value);
  formData.append("gender", document.getElementById("gender").value);
  formData.append("regemail", document.getElementById("regemail").value);
  formData.append("faculty", document.getElementById("faculty").value);
  formData.append("department", document.getElementById("department").value);
  formData.append("regnumber", document.getElementById("regnumber").value);
  formData.append("organisation", document.getElementById("organisation").value);
  formData.append("wanumber", document.getElementById("wanumber").value);
  formData.append("regPassword", document.getElementById("regPassword").value);

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const response = JSON.parse(this.responseText);

      if (response.success) {
        // Sponsors wait for an admin, everyone else can sign in now
        window.location.href = response.redirect;
        return;
      }

      setButtonLoading(registerBtn, false);

      // Show each error under its field
      let errorOnStep1 = false;
      for (const field in response.errors) {
        if (document.getElementById(field + "Error")) {
          setFieldError(field, response.errors[field]);
        }
        if (step1Fields.includes(field)) {
          errorOnStep1 = true;
        }
      }

      // Go back to step 1 if the problem is there (for example the email is already used)
      if (errorOnStep1) {
        showStep(1);
      }
      showFormAlert("formAlert", "Please check the form", response.message);
    }
  };

  setButtonLoading(registerBtn, true, "Creating account...");
  request.open("POST", "backend/registerProcess.php", true);
  request.send(formData);
}

// Set up the form for the account type picked when the page opened
userTypeChange();
