// Forgot password: 3 pages use this file
// 1. forgotPassword.php -> sendResetCode()
// 2. verifyOTP.php      -> verifyCode(), resendCode()
// 3. resetPassword.php  -> resetPassword()

// Send data to a backend file and give the JSON answer to the callback function
function postForm(url, data, callback) {
  const formData = new FormData();
  for (const key in data) {
    formData.append(key, data[key]);
  }

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (this.readyState == 4) {
      if (this.status == 200) {
        callback(JSON.parse(this.responseText));
      } else {
        callback({ success: false, message: "Something went wrong. Please try again later." });
      }
    }
  };
  request.open("POST", url, true);
  request.send(formData);
}

// ---------- Step 1: send the code ----------
function sendResetCode() {
  const email = document.getElementById("forgotPWEmail").value.trim();
  const button = document.getElementById("sendCodeBtn");

  clearFieldError("forgotPWEmail");
  hideFormAlert("formAlert");

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    setFieldError("forgotPWEmail", "Enter a valid email address.");
    return;
  }

  setButtonLoading(button, true, "Sending...");
  postForm("backend/sendOTP.php", { email: email }, function (result) {
    if (result.success) {
      window.location.href = "verifyOTP.php";
    } else {
      setButtonLoading(button, false);
      setFieldError("forgotPWEmail", result.message);
    }
  });
}

// ---------- Step 2: check the code ----------

// Move to the next box after typing a digit, and back with Backspace
function setUpCodeBoxes() {
  const boxes = document.querySelectorAll(".otp-box");

  boxes.forEach(function (box, index) {
    box.addEventListener("input", function () {
      box.value = box.value.replace(/[^0-9]/g, "");
      if (box.value != "" && index < boxes.length - 1) {
        boxes[index + 1].focus();
      }
    });

    box.addEventListener("keydown", function (e) {
      if (e.key === "Backspace" && box.value == "" && index > 0) {
        boxes[index - 1].focus();
      }
      if (e.key === "Enter") {
        verifyCode();
      }
    });

    // Pasting the whole code fills all the boxes
    box.addEventListener("paste", function (e) {
      const digits = e.clipboardData.getData("text").replace(/[^0-9]/g, "").slice(0, 6);
      e.preventDefault();
      for (let i = 0; i < digits.length; i++) {
        boxes[i].value = digits[i];
      }
      boxes[Math.min(digits.length, 5)].focus();
    });
  });

  boxes[0].focus();
}

function verifyCode() {
  const boxes = document.querySelectorAll(".otp-box");
  const button = document.getElementById("verifyOTPBtn");
  let code = "";
  boxes.forEach(function (box) {
    code += box.value;
  });

  hideFormAlert("formAlert");

  if (code.length != 6) {
    showFormAlert("formAlert", "Enter all 6 digits", "The code is in the email we just sent you.");
    return;
  }

  setButtonLoading(button, true, "Checking...");
  postForm("backend/OTPVerification.php", { otp: code }, function (result) {
    if (result.success) {
      window.location.href = "resetPassword.php";
    } else {
      setButtonLoading(button, false);
      showFormAlert("formAlert", result.message, "Check the code or ask for a new one.");
      boxes.forEach(function (box) {
        box.value = "";
      });
      boxes[0].focus();
    }
  });
}

// Count down before the user can ask for another code
function startResendTimer(seconds) {
  const button = document.getElementById("resendBtn");
  button.disabled = true;

  const timer = setInterval(function () {
    seconds--;
    const secondsText = seconds < 10 ? "0" + seconds : seconds;
    button.textContent = "Resend in 0:" + secondsText;

    if (seconds <= 0) {
      clearInterval(timer);
      button.disabled = false;
      button.textContent = "Resend code";
    }
  }, 1000);
}

function resendCode() {
  const button = document.getElementById("resendBtn");
  button.disabled = true;
  button.textContent = "Sending...";

  // No email is sent here: the server remembers it in the session
  postForm("backend/sendOTP.php", {}, function (result) {
    if (result.success) {
      startResendTimer(45);
    } else {
      button.disabled = false;
      button.textContent = "Resend code";
      showFormAlert("formAlert", "Could not send the code", result.message);
    }
  });
}

// ---------- Step 3: save the new password ----------
function resetPassword() {
  const newPassword = document.getElementById("newPW").value;
  const confirmPassword = document.getElementById("confirmPW").value;
  const button = document.getElementById("changePasswordBtn");

  clearFieldError("newPW");
  clearFieldError("confirmPW");
  hideFormAlert("formAlert");

  if (newPassword.length < 8) {
    setFieldError("newPW", "Password must be at least 8 characters.");
    return;
  }
  if (newPassword !== confirmPassword) {
    setFieldError("confirmPW", "Passwords do not match.");
    return;
  }

  setButtonLoading(button, true, "Saving...");
  postForm("backend/resetPW.php", { newPassword: newPassword }, function (result) {
    setButtonLoading(button, false);
    if (result.success) {
      openModal("passwordUpdated");
    } else {
      showFormAlert("formAlert", "Could not reset the password", result.message);
    }
  });
}
