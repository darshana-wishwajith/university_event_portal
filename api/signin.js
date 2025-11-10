// import spinner from '../assets/icons/spinner.svg';


function signIn(){

    //Get the user role from checkboxes
    let userRole;

    let studnet = document.getElementById("userRoleStudent").checked;
    let externalUser = document.getElementById("userRoleExUser").checked;
    let admin = document.getElementById("userRoleAdmin").checked;
    let superAdmin = document.getElementById("userRoleSuperAdmin").checked;
    let sponsor = document.getElementById("userRoleSponsor").checked;
    let staff = document.getElementById("userRolestaff").checked;

    if(studnet){
        userRole = 'internal student';
    }
    else if(externalUser){
        userRole = 'external user';
    }
    else if(admin){
        userRole = 'admin';
    }
    else if(superAdmin){
        userRole = 'super admin';
    }
    else if(sponsor){
        userRole = 'sponsor';
    }
    else if(staff){
        userRole = 'staff member';
    }

    //Get email address and password from each text field
    let loginEmail = document.getElementById("loginEmail");
    let loginPassword = document.getElementById("loginPassword");

    //Check wether remember me tick was clicked or not
    let rememberMe = document.getElementById("rememberMe").checked;

    //Put login credientials to a form
    let form = new FormData();

    form.append('userRole', userRole);
    form.append('loginEmail', loginEmail.value);
    form.append('loginPassword', loginPassword.value);
    form.append('rememberMe', rememberMe);

    //Create new HTTP request & send user login credientials to the server side
    let request = new XMLHttpRequest();

    request.onreadystatechange = function(){
        // const signinBtn = document.getElementById("signinBtn");
        // signinBtn.innerHTML = spinner;
        if(request.readyState == 4 && request.status == 200){
            let response = request.responseText;
            let emailErrorMsg = document.getElementById("emailErrorMsg");
            let passwordErrorMsg = document.getElementById("passwordErrorMsg");
            let commonErrorMsg = document.getElementById("commonErrorMsg");

            if(response == 'superAdminDashboard'){
                window.location = "superAdminDashboard.php";
            }
            else if(response == 'adminDashboard'){
                window.location = "adminDashboard.php";
            }
            else if(response == 'studentDashboard'){
                window.location = "studentDashboard.php";
            }
            else if(response == 'sponsorDashboard'){
                window.location = "sponsorDashboard.php";
            }
            else if(response == 'staffDashboard'){
                window.location = "staffDashboard.php";
            }
            else{
                let responseJSON = JSON.parse(response);

                if(responseJSON.error_code == "EM"){
                    emailErrorMsg.classList.remove("hidden");
                    loginEmail.classList.add("!border-red-500");
                    loginPassword.classList.remove("!border-red-500");
                    emailErrorMsg.innerHTML = responseJSON.error_msg;

                    passwordErrorMsg.classList.add("hidden");
                    commonErrorMsg.classList.add("hidden");
                }
                else if(responseJSON.error_code == "PW"){
                    passwordErrorMsg.classList.remove("hidden");
                    loginEmail.classList.remove("!border-red-500");
                    loginPassword.classList.add("!border-red-500");
                    passwordErrorMsg.innerHTML = responseJSON.error_msg;

                    emailErrorMsg.classList.add("hidden");
                    commonErrorMsg.classList.add("hidden");
                }
                else if(responseJSON.error_code == "CM"){
                    commonErrorMsg.classList.remove("hidden");
                    commonErrorMsg.innerHTML = responseJSON.error_msg;

                    emailErrorMsg.classList.add("hidden");
                    passwordErrorMsg.classList.add("hidden");

                    loginEmail.classList.remove("!border-red-500");
                    loginPassword.classList.remove("!border-red-500");
                }
            }


        }
    }
    request.open("POST", "backend/signInProcess.php", true);
    request.send(form); 
    

}
