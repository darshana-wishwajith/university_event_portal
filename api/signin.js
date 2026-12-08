// Sign in page: send the email and password to the server

// Pressing Enter in the password box also signs in
document.getElementById("loginPassword").addEventListener("keydown", function (e) {
  if (e.key === "Enter") {
    signIn();
  }
});

function signIn() {
  //Get email address and password from each text field
  const loginEmail = document.getElementById("loginEmail");
  const loginPassword = document.getElementById("loginPassword");
  const signinBtn = document.getElementById("signinBtn");

  //Check wether remember me tick was clicked or not
  const rememberMe = document.getElementById("rememberMe").checked;

  // Remove old error messages
  clearFieldError("loginEmail");
  clearFieldError("loginPassword");
  hideFormAlert("formAlert");

  //Put login credientials to a form
  const form = new FormData();
  form.append("loginEmail", loginEmail.value);
  form.append("loginPassword", loginPassword.value);
  form.append("rememberMe", rememberMe);
  form.append("redirect", document.getElementById("redirectPage").value);

  //Create new HTTP request & send user login credientials to the server side
  const request = new XMLHttpRequest();

  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      const response = JSON.parse(request.responseText);

      if (response.success) {
        // Go to the dashboard (or the page the user came from)
        window.location = response.redirect;
        return;
      }

      setButtonLoading(signinBtn, false);

      if (response.error_code == "EM") {
        setFieldError("loginEmail", response.error_msg);
      } else if (response.error_code == "PW") {
        setFieldError("loginPassword", response.error_msg);
      } else {
        // Wrong email or password: mark both fields red
        showFormAlert("formAlert", response.error_msg, "Check your details and try again.");
        loginEmail.classList.add("input-error");
        loginPassword.classList.add("input-error");
      }
    }
  };

  setButtonLoading(signinBtn, true, "Signing in...");
  request.open("POST", "backend/signInProcess.php", true);
  request.send(form);
}
