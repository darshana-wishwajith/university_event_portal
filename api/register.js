//Input fields
const usertype = document.getElementById("usertype");
const userTypeErrorMsg = document.getElementById("usertypeErrorMsg");

const fname = document.getElementById("fname");
const fnameErrorMsg = document.getElementById("fnameErrorMsg");

const lname = document.getElementById("lname");
const lnameErrorMsg = document.getElementById("lnameErrorMsg");

const dob = document.getElementById("dob");
const dobErrorMsg = document.getElementById("dobErrorMsg");

const gender1 = document.getElementById("gender1");
const gender2 = document.getElementById("gender2");
let selectedGender = "";
if (gender1.checked) {
  selectedGender = gender1.value;
} else {
  selectedGender = gender2.value;
}

gender1.addEventListener("change", (e) => {
  if (e.target.checked) {
    selectedGender = e.target.value;
  }
});
gender2.addEventListener("change", (e) => {
  if (e.target.checked) {
    selectedGender = e.target.value;
  }
});
const genderErrorMsg = document.getElementById("genderErrorMsg");

const regemail = document.getElementById("regemail");
const regemailErrorMsg = document.getElementById("regemailErrorMsg");

const faculty = document.getElementById("faculty");
const facultyErrorMsg = document.getElementById("facultyErrorMsg");

const department = document.getElementById("department");
const departmentErrorMsg = document.getElementById("departmentErrorMsg");

const wanumber = document.getElementById("wanumber");
const wanumberErrorMsg = document.getElementById("wanumberErrorMsg");

const regPassword = document.getElementById("regPassword");
const regPasswordErrorMsg = document.getElementById("regPasswordErrorMsg");

const agreement = document.getElementById("agreement");
const agreementErrorMsg = document.getElementById("agreementErrorMsg");

const commonErrorMsg = document.getElementById("commonErrorMsg");
const commonErrorMsgContainer = document.getElementById(
  "commonErrorMsgContainer"
);

// let inputFieldErrors = false;

// setInterval(
//     () => {
//         // console.log(inputFieldErrors);
//         if(inputFieldErrors){
//             document.getElementById("registerBtn").classList.remove("cursor-pointer");
//             document.getElementById("registerBtn").classList.add("cursor-not-allowed");
//         }
//         else{
//             document.getElementById("registerBtn").classList.remove("cursor-not-allowed");
//             document.getElementById("registerBtn").classList.add("cursor-pointer");
//         }
//     }
//     , 1000);

// //This function validates the input fields before send the form data to the server
// function validateInput(inputFieldId){

//     let inputField = document.getElementById(inputFieldId);
//     let errorMsg = document.getElementById(inputFieldId+"ErrorMsg");
//     let value = inputField.value;

//     if(value == "" || value == null || value == undefined){
//         inputField.classList.add("border-error");
//         errorMsg.classList.remove("hidden");
//         errorMsg.innerHTML = `${inputField.name} is required!`;
//         inputFieldErrors = true;
//     }
//     else{
//         inputField.classList.remove("border-error");
//         errorMsg.classList.add("hidden");
//         inputFieldErrors = false;
//     }
// }

// change input fileds according to user type

usertype.addEventListener("change", (e) => {
  const selectedValue = e.target.value;
  changeInput(selectedValue);
});

function changeInput(value) {
  console.log(value);
  const specificInputes = document.getElementById("specificInputes");
  if (value == 2 || value == 4) {
    // Student or Lecturer
    specificInputes.classList.remove("hidden");
  } else {
    specificInputes.classList.add("hidden");
  }
}

//Load repartments according to faculty
document.getElementById("faculty").addEventListener("change", (e) => {
  loadDepartments(e.target.value);
});

function loadDepartments(facultyID) {
  let cache = {};
  if (!cache[facultyID]) {
    const request = new XMLHttpRequest();
    document.getElementById("department").innerHTML =
      "<option>Loading...</option>";
    request.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const response = this.responseText;
        cache[facultyID] = response;
        document.getElementById("department").innerHTML = response;
      }
    };
    request.open(
      "GET",
      `backend/getDepartments.php?facultyID=${facultyID}`,
      true
    );
    request.send();
  } else {
    console.log(cache);
    document.getElementById("department").innerHTML = cache[facultyID];
  }
}

function register() {
  if (agreement.checked == false) {
    commonErrorMsgContainer.classList.remove("hidden");
    commonErrorMsg.classList.remove("hidden");
    commonErrorMsg.innerHTML = "You must agree to the terms and conditions!";
    return;
  } else {
    commonErrorMsgContainer.classList.add("hidden");
    commonErrorMsg.classList.add("hidden");
  }

  // Get the selected gender radio button value
  const selectedGender = document.querySelector('input[name="gender"]:checked');

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if(this.readyState == 4 && this.status == 200){
      const response = this.responseText;
      const jsonResponse = JSON.parse(response);
      if (jsonResponse.success) {
        alert("Registration successful! Please sign in to continue.");
        window.location.href = "signin.php";
      } else if (!jsonResponse.success) {
        commonErrorMsgContainer.classList.remove("hidden");
        commonErrorMsg.classList.remove("hidden");
        commonErrorMsg.innerHTML = jsonResponse.message;
      }
    }
  };
  
  request.open("POST", "backend/registerProcess.php", true);
  const formData = new FormData();
  formData.append("usertype", usertype.value);
  formData.append("fname", fname.value);
  formData.append("lname", lname.value);
  formData.append("dob", dob.value);
  formData.append("gender", selectedGender.value); // Use .value to get the selected value
  formData.append("regemail", regemail.value);
  formData.append("faculty", faculty.value);
  formData.append("department", department.value);
  formData.append("wanumber", wanumber.value);
  formData.append("regPassword", regPassword.value);
  request.send(formData);
}
