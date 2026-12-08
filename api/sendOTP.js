import {ServerRequest} from "./ajax/ajax.js";

const forgotPWOTPBtn = document.getElementById('forgotPWOTPBtn');

forgotPWOTPBtn.addEventListener('click', function(event){
    event.preventDefault();
    sendOTP();
});

function sendOTP(){
    const email = document.getElementById('forgotPWEmail').value;
    const fpEmailErrorMsg = document.getElementById('fpEmailErrorMsg');

    function validateEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(String(email).toLowerCase());
    }

    if(!email){
        document.getElementById('forgotPWEmail').classList.add("border-red-500");
        fpEmailErrorMsg.textContent = "Please enter your email address.";
        fpEmailErrorMsg.classList.remove("hidden");
        return;
    }
    else if(!validateEmail(email)){
        document.getElementById('forgotPWEmail').classList.add("border-red-500");
        fpEmailErrorMsg.textContent = "Please enter a valid email address.";
        fpEmailErrorMsg.classList.remove("hidden");
        return;
    }
    else{
        document.getElementById('forgotPWEmail').classList.remove("border-red-500");
        fpEmailErrorMsg.classList.add("hidden");
    }

    let request = new ServerRequest("POST", "backend/sendOTP.php", {'email': email});

    forgotPWOTPBtn.innerHTML = "Sending...";
    forgotPWOTPBtn.disabled = true;
    request.sendRequest()
    .then(response => {
        forgotPWOTPBtn.innerHTML = "Send OTP";
        forgotPWOTPBtn.disabled = false;

        // The server answers with {success, message}
        let result = JSON.parse(response);
        if(result.success){
            alert(result.message);
            location.href = ''+window.location.origin+'/university_event_portal/verifyOTP.php';
        }
        else{
            document.getElementById('forgotPWEmail').classList.add("border-red-500");
            fpEmailErrorMsg.textContent = result.message;
            fpEmailErrorMsg.classList.remove("hidden");
        }
    })
    .catch(error => {
        forgotPWOTPBtn.innerHTML = "Send OTP";
        forgotPWOTPBtn.disabled = false;
        alert("Something went wrong. Check your email or Please try again later.");
    });
}

