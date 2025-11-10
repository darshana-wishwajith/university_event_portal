const logoutConformationWindow = document.getElementById("logoutConformationWindow");

function logout(){

    console.log("Logging out...");
    const request = new XMLHttpRequest();
    request.open("GET", "logout.php?logout=true", true);
    request.send();
    window.location.reload();
    window.location = "index.php";
    
}

function logoutRequest(){
    logoutConformationWindow.classList.toggle("hidden");
    logoutConformationWindow.classList.toggle("flex");
}

function logoutInput(input){
    if(input == '1'){
        logout();
    }
    logoutConformationWindow.classList.toggle("hidden");
    logoutConformationWindow.classList.toggle("flex");
}