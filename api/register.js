import {ServerRequest} from './ajax/ajax.js';

let inputFieldErrors = false;

setInterval(
    () => {
        // console.log(inputFieldErrors);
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

// change input fileds according to user type

function changeInput(value){
    console.log(value);
}

//Load repartments according to faculty
document.getElementById('faculty').addEventListener('change', (e) => {
    loadDepartments(e.target.value);
});

function loadDepartments(facultyID){
    let cache = {};
    if (!cache[facultyID]) {
        let request = new ServerRequest("GET", "backend/getDepartments.php", {'facultyID': facultyID});
        document.getElementById('department').innerHTML = '<option value="0">Loading....</option>';
        let response = request.sendRequest();
        response.then(data => {
            cache[facultyID] = data;
            document.getElementById('department').innerHTML = data;
        });
    } else {
        console.log(cache);
        document.getElementById('department').innerHTML = cache[facultyID];
    }
}

function registerUser(){
    console.log("Registering user...");
}