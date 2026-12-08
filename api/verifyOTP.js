import { ServerRequest } from "./ajax/ajax.js";

// Auto-focus next input field after entering a digit
for (let i = 1; i <= 6; i++) {
  document.getElementById("otp" + i).addEventListener("input", function () {
    if (this.value.length === 1 && i < 6) {
      document.getElementById("otp" + (i + 1)).focus();
    }
  });
}

// Handle OTP verification
document.getElementById("verifyOTPBtn").addEventListener("click", verifyOTP);

function verifyOTP() {
  // Collect OTP values
  const otp = [];
  for (let i = 1; i <= 6; i++) {
    otp.push(document.getElementById("otp" + i).value);
  }
  const otpCode = otp.join("");

  let request = new ServerRequest("POST", "backend/OTPVerification.php", {
    otp: otpCode,
  });

  request
    .sendRequest()
    .then((response) => {
      // The server answers with {success, message}
      let result = JSON.parse(response);
      if (result.success) {
        // Redirect to reset password page
        window.location.href = "./resetPassword.php";
      } else {
        alert(result.message);
        for (let i = 1; i <= 6; i++) {
          document.getElementById("otp" + i).value = "";
        }
        document.getElementById("otp1").focus();
      }
    })
    .catch((error) => {
      alert("OTP Verification Failed!");
      console.log(error);
      for (let i = 1; i <= 6; i++) {
        document.getElementById("otp" + i).value = "";
      }
    });
}

// Handle OTP resend
const otpResend = document.getElementById('otpResend');

otpResend.addEventListener('click', function(event){
    event.preventDefault();
    sendOTP();
});

function sendOTP(){
    otpResend.innerHTML = "Resending...";
    // No email is sent here: the server remembers it in the session
    let request = new ServerRequest("POST", "backend/sendOTP.php", {});

    request.sendRequest()
    .then(response => {
        otpResend.innerHTML = "Resend";
        alert(JSON.parse(response).message);
    })
    .catch(error => {
        alert("Something went wrong. Check your email or Please try again later.");
    });
}


