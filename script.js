function toggleColorMode(){
    document.documentElement.classList.toggle('dark');
    alert("Color mode toggled");
}

function gotoLogin(){
    console.log("Redirecting to login page");
    window.location = "signin.php";
}

const burgerMenuIcon = document.getElementById("burgerMenuIcon");
const closeIcon = document.getElementById("closeIcon");
const offCanvasMobile = document.getElementById("offCanvasMobile");
const mobileNav = document.getElementById("mobileNav");

function toggleMobileMenu(){

    burgerMenuIcon.classList.toggle("hidden");
    closeIcon.classList.toggle("hidden");   
    offCanvasMobile.classList.toggle("-left-full");
    offCanvasMobile.classList.toggle("left-0");
}

// function closeOffCanvasMobile(){
//     offCanvasMobile.classList.toggle("-left-full");
//     offCanvasMobile.classList.toggle("left-0");
// }


const logoutConformationWindow = document.getElementById("logoutConformationWindow");
function logout(){
    console.log("Logging out...");
   logoutConformationWindow.classList.toggle("hidden");
   logoutConformationWindow.classList.toggle("flex");
}

function logoutInput(input){
    if(input == '1'){
        window.location = "./index.php";
        logoutConformationWindow.classList.toggle("hidden");
        logoutConformationWindow.classList.toggle("flex");
    }
    else{
        logoutConformationWindow.classList.toggle("hidden");
        logoutConformationWindow.classList.toggle("flex");
    }
}


function adminDashboardViewChanger(view){
    const adminDashboardCreateEvent = document.getElementById("adminDashboardCreateEvent");
    const adminDashboardOverview = document.getElementById("adminDashboardOverview");
    const adminDashboardManageEvents = document.getElementById("adminDashboardManageEvents");
    const adminDashboardManageGallery = document.getElementById("adminDashboardManageGallery");
    const adminDashboardManageFeedbacks = document.getElementById("adminDashboardManageFeedbacks");
    const adminDashboardManageSponsors = document.getElementById("adminDashboardManageSponsors");

    const views = [adminDashboardCreateEvent, adminDashboardOverview, adminDashboardManageEvents, adminDashboardManageGallery, adminDashboardManageFeedbacks, adminDashboardManageSponsors];

    adminCurrentPage = document.getElementById("adminCurrentPage");
    const pages = ["Create Event", "Overview", "Manage Events", "Manage Gallery", "Manage Feedbacks", "Manage Sponsors"];

    let iconID = "adminBtnIcon";
    let btnID = "adminBtn";
    for(let i=0; i<views.length; i++){

        adminCurrentPage.innerHTML = pages[view];

        view == i ? views[i].classList.remove("hidden") : views[i].classList.add("hidden");

        if(view == i){
            document.getElementById(btnID+i).classList.remove("border-border");
            document.getElementById(btnID+i).classList.remove("text-secondary");
            document.getElementById(btnID+i).classList.add("border-primary");
            document.getElementById(btnID+i).classList.add("text-primary");

            let active = document.getElementById(iconID+i).src.split('/')[6].includes('_active.png');
            if(!active){
                document.getElementById(iconID+i).src = `./assets/icons/${document.getElementById(iconID+i).src.split('/')[6].split('.')[0]}_active.png`;
            }

        }
        else{
            document.getElementById(btnID+i).classList.remove("border-primary");
            document.getElementById(btnID+i).classList.remove("text-primary");
            document.getElementById(btnID+i).classList.add("border-border");
            document.getElementById(btnID+i).classList.add("text-secondary");

            let active = document.getElementById(iconID+i).src.split('/')[6].includes('_active.png');
            if(active){
                document.getElementById(iconID+i).src = `./assets/icons/${document.getElementById(iconID+i).src.split('/')[6].split('.')[0].split('_')[0]}.png`;
            }

            burgerMenuIcon.classList.toggle("hidden");
            closeIcon.classList.toggle("hidden");   
            offCanvasMobile.classList.toggle("-left-full");
            offCanvasMobile.classList.toggle("left-0");
        }

        

    
    }

    
}

function studentDashboardViewChanger(view){
    const studentDashboardOverview = document.getElementById("studentDashboardOverview");
    const studentDashboardManageEvents = document.getElementById("studentDashboardManageEvents");
    const studentDashboardManageGallery = document.getElementById("studentDashboardManageGallery");
    const studentDashboardManageFeedbacks = document.getElementById("studentDashboardManageFeedbacks");

    const views = [studentDashboardOverview, studentDashboardManageEvents, studentDashboardManageGallery, studentDashboardManageFeedbacks];

    const pages = ["Overview", "My Events", "My Media", "My Feedbacks"];
    const studentCurrentPage = document.getElementById("studentCurrentPage");


    let iconID = "studentBtnIcon";
    let btnID = "studentBtn";
    for(let i=0; i<views.length; i++){
        
        studentCurrentPage.innerHTML = pages[view];


        view == i ? views[i].classList.remove("hidden") : views[i].classList.add("hidden");

    
        if(view == i){
            document.getElementById(btnID+i).classList.remove("border-border");
            document.getElementById(btnID+i).classList.remove("text-secondary");
            document.getElementById(btnID+i).classList.add("border-primary");
            document.getElementById(btnID+i).classList.add("text-primary");

            let active = document.getElementById(iconID+i).src.split('/')[6].includes('_active.png');
            if(!active){
                document.getElementById(iconID+i).src = `./assets/icons/${document.getElementById(iconID+i).src.split('/')[6].split('.')[0]}_active.png`;
            }

        }
        else{
            document.getElementById(btnID+i).classList.remove("border-primary");
            document.getElementById(btnID+i).classList.remove("text-primary");
            document.getElementById(btnID+i).classList.add("border-border");
            document.getElementById(btnID+i).classList.add("text-secondary");

            let active = document.getElementById(iconID+i).src.split('/')[6].includes('_active.png');
            if(active){
                document.getElementById(iconID+i).src = `./assets/icons/${document.getElementById(iconID+i).src.split('/')[6].split('.')[0].split('_')[0]}.png`;
            }

            burgerMenuIcon.classList.toggle("hidden");
            closeIcon.classList.toggle("hidden");   
            offCanvasMobile.classList.toggle("-left-full");
            offCanvasMobile.classList.toggle("left-0");
        }
    }
}