function signIn(){

    //Get the user role from checkboxes
    let userRole;

    let studnet = document.getElementById("userRoleStudent").checked;
    let admin = document.getElementById("userRoleAdmin").checked;
    let sponsor = document.getElementById("userRoleSponsor").checked;
    let other = document.getElementById("userRoleOther").checked;

    if(studnet){
        userRole = 'student';
    }
    else if(admin){
        userRole = 'admin';
    }
    else if(sponsor){
        userRole = 'sponsor';
    }
    else if(other){
        userRole = 'other';
    }

    //Get email address and password from each text field
    let loginEmail = document.getElementById("loginEmail").value;
    let loginPassword = document.getElementById("loginPassword").value;

    //Check wether remember me tick was clicked or not
    let rememberMe = document.getElementById("rememberMe").checked;

    //Put login credientials to a form
    let form = new FormData();

    form.append('userRole', userRole);
    form.append('loginEmail', loginEmail);
    form.append('loginPassword', loginPassword);
    form.append('rememberMe', rememberMe);

    //Create new HTTP request & send user login credientials to the server side
    let request = new XMLHttpRequest();

    request.onreadystatechange = function(){
        if(request.readyState == 4 && request.status == 200){
            let response = request.responseText;

            let emailErrorMsg = document.getElementById("emailErrorMsg");
            let passwordErrorMsg = document.getElementById("passwordErrorMsg");
            let commonErrorMsg = document.getElementById("commonErrorMsg");

            if(response == 'Login Successful!'){
                window.location = "studentDashboard.html";
            }
            else{
                let responseJSON = JSON.parse(response);

                if(responseJSON.error_code == "EM"){
                    emailErrorMsg.classList.remove("hidden");
                    emailErrorMsg.innerHTML = responseJSON.error_msg;

                    passwordErrorMsg.classList.add("hidden");
                    commonErrorMsg.classList.add("hidden");
                }
                else if(responseJSON.error_code == "PW"){
                    passwordErrorMsg.classList.remove("hidden");
                    passwordErrorMsg.innerHTML = responseJSON.error_msg;

                    emailErrorMsg.classList.add("hidden");
                    commonErrorMsg.classList.add("hidden");
                }
                else if(responseJSON.error_code == "CM"){
                    commonErrorMsg.classList.remove("hidden");
                    commonErrorMsg.innerHTML = responseJSON.error_msg;

                    emailErrorMsg.classList.add("hidden");
                    passwordErrorMsg.classList.add("hidden");
                }
            }


        }
    }
    request.open("POST", "backend/signInProcess.php", true);
    request.send(form); 
    

}
