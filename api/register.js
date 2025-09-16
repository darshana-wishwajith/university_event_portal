let inputFieldErrors = false;

setInterval(
    () => {
        console.log(inputFieldErrors);
        if(inputFieldErrors){
            document.getElementById("registerBtn").classList.remove("cursor-pointer");
            document.getElementById("registerBtn").classList.add("cursor-not-allowed");
        }
        else{
            document.getElementById("registerBtn").classList.remove("cursor-not-allowed");
            document.getElementById("registerBtn").classList.add("cursor-pointer");
        }
    }
    , 1000);

//This function validates the input fields before send the form data to the server
function validateInput(inputFieldId){

    let inputField = document.getElementById(inputFieldId);
    let errorMsg = document.getElementById(inputFieldId+"ErrorMsg");
    let value = inputField.value;

    if(value == "" || value == null || value == undefined){
        inputField.classList.add("border-error");
        errorMsg.classList.remove("hidden");
        errorMsg.innerHTML = `${inputField.name} is required!`;
        inputFieldErrors = true;
    }
    else{
        inputField.classList.remove("border-error");
        errorMsg.classList.add("hidden");
        inputFieldErrors = false;
    }
}