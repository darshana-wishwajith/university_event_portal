import { ServerRequest } from "./ajax/ajax.js";

document.getElementById("changePasswordBtn").addEventListener("click",  () => {
    const newPassword = document.getElementById("newPW");
    const confirmPassword = document.getElementById("confirmPW");
    const newPWErrorMsg = document.getElementById("newPWErrorMsg");
    const confirmPWErrorMsg = document.getElementById("confirmPWErrorMsg");

    if(newPassword.value === "" ) {
        newPWErrorMsg.classList.remove("hidden");
        newPassword.classList.add("border-red-500");
        newPWErrorMsg.textContent = "Please enter a new password.";
        return;
    } else {
        newPWErrorMsg.classList.add("hidden");
        newPassword.classList.remove("border-red-500");
    }
    if(confirmPassword.value === "" ) {
        confirmPWErrorMsg.classList.remove("hidden");
        confirmPassword.classList.add("border-red-500");
        confirmPWErrorMsg.textContent = "Please confirm your new password.";
        return;
    } else {  
        confirmPWErrorMsg.classList.add("hidden");
        confirmPassword.classList.remove("border-red-500");
    }

    if(newPassword.value.length < 8) {
        newPWErrorMsg.classList.remove("hidden");
        newPassword.classList.add("border-red-500");
        newPWErrorMsg.textContent = "Password must be at least 8 characters long.";
        return;
    } else {
        newPWErrorMsg.classList.add("hidden");
        newPassword.classList.remove("border-red-500");
    }
    if (newPassword.value !== confirmPassword.value) {
        confirmPWErrorMsg.classList.remove("hidden");
        newPassword.classList.add("border-red-500");
        confirmPassword.classList.add("border-red-500");
        confirmPWErrorMsg.textContent = "Passwords do not match.";
        return;
    } else {
        confirmPWErrorMsg.classList.add("hidden");
    }

    // Proceed with password change
    let request = new ServerRequest("POST", "backend/resetPW.php", {
        newPassword: newPassword.value,
    }); 

    request
    .sendRequest()
    .then((response) => {
        // The server answers with {success, message}
        let result = JSON.parse(response);
        alert(result.message);
        if(result.success){
            // Redirect to login page
            window.location.href = "./signin.php";
        }
    })
    .catch((error) => {
        alert("Failed to change password!");
        console.log(error);
        newPassword.value = "";
        confirmPassword.value = "";
    });
});