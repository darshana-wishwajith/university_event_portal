<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - University Event Portal</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'?>  
</head>
<body>
    <?php
    session_start();
    if (isset($_SESSION['logged_in_user'])) {
        $user_role = $_SESSION['logged_in_user']['role_name'];
        $user_role;
        if ($user_role == 'super admin') {
    ?>
    <main class="flex h-screen columns-2">
        <!-- Side pannel -->
        <aside class="w-[25%] h-full bg-white px-10 shadow-lg-5 pt-5 hidden md:block">
            <div class="flex items-center justify-center">
            <a href="./index.php"><img src="./assets/logo.png" alt="logo" class="w-35"></a>
            </div>
            <h4 class="py-5 text-xl font-semibold text-center text-primary">Super Admin Dashboard</h4>
            
            <!-- PC Navigation -->
            <div class="flex flex-col items-center justify-center w-full gap-5">
                
                <Button class="flex items-center justify-center gap-3 px-3 h-[45px] font-semibold border-2 rounded-full border-border text-secondary cursor-pointer hover:border-secondary" onclick="superAdminDashboardViewChanger(0);" id="adminBtn0"><img src="./assets/icons/create.png" alt="create.png" id="adminBtnIcon0">Create</Button>
                
                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-primary text-primary cursor-pointer w-full text-[11px]" onclick="superAdminDashboardViewChanger(1);" id="adminBtn1"><img src="./assets/icons/overview_active.png" alt="overview_active.png" id="adminBtnIcon1">Overview</Button>

                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full text-[11px]" onclick="superAdminDashboardViewChanger(2);" id="adminBtn2"><img src="./assets/icons/mevents.png" alt="mevents.png" id="adminBtnIcon2">Manage Events</Button>

                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full text-[11px]" onclick="superAdminDashboardViewChanger(3);" id="adminBtn3"><img src="./assets/icons/user.png" alt="mevents.png" id="adminBtnIcon3">Manage Users</Button>

                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full text-[11px]" onclick="superAdminDashboardViewChanger(4);" id="adminBtn4"><img src="./assets/icons/gallery.png" alt="gallery.png" id="adminBtnIcon4">Manage Gallery</Button>

                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full text-[11px]" onclick="superAdminDashboardViewChanger(5);" id="adminBtn5"><img src="./assets/icons/feedbacks.png" alt="feedbacks.png" id="adminBtnIcon5">Manage Feedbacks</Button>

                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full text-[11px]" onclick="superAdminDashboardViewChanger(6);" id="adminBtn6"><img src="./assets/icons/sponsors.png" alt="sponsors.png" id="adminBtnIcon6">Manage Sponsors</Button>

                <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-error text-error cursor-pointer w-full text-[11px]" onclick="logoutRequest()"><img src="./assets/icons/logout.png" alt="logout.png">Logout</Button>
            </div>
        </aside> 
        <!-- Content -->
        <section class="w-full h-full md:w-[77%] bg-background p-5">
            <!-- Admin NavBar -->
           <div class="flex justify-between px-10 border shadow-md bg-section-bg border-border h-[60px] rounded items-center">
                <!-- Breadcrumb -->
                <div class="hidden md:block text-[11px]"><a href="./index.php">Home</a> / <a href="./superAdminDashboard.php">Super Admin Dashboard</a> / <a href="#" class="text-primary" id="adminCurrentPage">Overview</a></div>
                <!-- Hambergur menu  -->
                <div class="block md:hidden">
                    <div class='cursor-pointer' onclick="toggleMobileMenu();">
                    <img src="./assets/icons/burger.png" alt="burger.png" id="burgerMenuIcon">
                    <img src="./assets/icons/close.png" alt="close.png" class='hidden' id="closeIcon">
                </div>
                <!-- Mobile Navigation -->
                <div class="absolute w-[95%] px-10 duration-300 ease-in-out shadow-2xl h-full bg-section-bg z-50 md:hidden -left-full mt-[40px] rounded" id="offCanvasMobile">
                    <div class="flex items-start justify-center py-10">
                        <div class="flex flex-col items-center justify-center w-full gap-5">
                
                            <Button class="flex items-center justify-center gap-3 px-3 h-[45px] font-semibold border-2 rounded-full border-border text-secondary cursor-pointer hover:border-secondary" onclick="superAdminDashboardViewChanger(0);" id="adminBtn0"><img src="./assets/icons/create.png" alt="create.png" id="adminBtnIcon0">Create</Button>
                            
                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-primary text-primary cursor-pointer w-full" onclick="superAdminDashboardViewChanger(1);" id="adminBtn1"><img src="./assets/icons/overview_active.png" alt="overview_active.png" id="adminBtnIcon1">Overview</Button>

                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full" onclick="superAdminDashboardViewChanger(2);" id="adminBtn2"><img src="./assets/icons/mevents.png" alt="manage_events.png" id="adminBtnIcon2">Manage Events</Button>

                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full" onclick="superAdminDashboardViewChanger(3);" id="adminBtn3"><img src="./assets/icons/user.png" alt="mevents.png" id="adminBtnIcon3">Manage Users</Button>

                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full" onclick="superAdminDashboardViewChanger(4);" id="adminBtn4"><img src="./assets/icons/gallery.png" alt="gallery.png" id="adminBtnIcon4">Manage Gallery</Button>

                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full" onclick="superAdminDashboardViewChanger(5);" id="adminBtn5"><img src="./assets/icons/feedbacks.png" alt="feedbacks.png" id="adminBtnIcon5">Manage Feedbacks</Button>

                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-border text-secondary cursor-pointer hover:border-secondary w-full" onclick="superAdminDashboardViewChanger(6);" id="adminBtn6"><img src="./assets/icons/sponsors.png" alt="sponsors.png" id="adminBtnIcon6">Manage Sponsors</Button>

                            <Button class="flex items-center justify-start gap-3 px-10 h-[45px] font-semibold border-2 rounded border-error text-error cursor-pointer w-full" onclick="logoutRequest()"><img src="./assets/icons/logout.png" alt="logout.png" >Logout</Button>
                        </div>
                    </div>
                </div>
                </div>
                <!-- Navigation Options -->
                <div class="flex items-center justify-between gap-3">
                    <div class="cursor-pointer" onclick="openNotificationPanel();"><img src="./assets/icons/notification.png" alt="notification.png" class="relative p-2 bg-gray-100 rounded-full">

                    <!-- Notification pannel -->
                     <div class="absolute right-5 w-[350px] min-h-[350px] mt-5 overflow-hidden bg-white/10 backdrop-blur-3xl divide-y divide-secondary/25 rounded shadow-lg dropdown-open !hidden" id="notificationCenter">
                        <div>
                            <small class="flex items-center w-full gap-3 px-6 py-3 my-1 font-medium">Notification Center</small>
                        </div>
                        <div id="notificationSpace" class="overflow-y-auto max-h-[270px]">
                            <!-- All notifications load on here -->
                        </div>
                    </div>
                    
                
                </div>
                <div class="cursor-pointer" onclick="window.location='settings.php'"><img src="./assets/icons/settings.png" alt="settings.png" class="p-2 bg-gray-100 rounded-full"></div>
                    <div><a href="profile.php"><img src="./assets/icons/profile_icon.png" alt="profile_icon.png"></a></div>
                </div>
           </div>

            <!-- Admin Dashboard Create Event -->
           <div id="adminDashboardCreateEvent" class="hidden w-full px-10 py-5 my-5 h-fit">
                <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'adminDashboardPages/createEvent.php'?>
           </div>
            
           <!-- Admin Dashboard Overview -->
           <div id="adminDashboardOverview" class="w-full px-10 py-5 my-5 h-fit ">
                <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'adminDashboardPages/overview.php'?>
           </div>
           <!-- Admin Dashboard Manage Events -->
           <div id="adminDashboardManageEvents" class="hidden w-full px-10 py-5 my-5 h-fit">
                <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'adminDashboardPages/manageEvents.php'?>
           </div>
            <!-- Admin Dashboard Manage Users -->
           <div id="adminDashboardManageUsers" class="hidden w-full px-10 py-5 my-5 h-fit">
                <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'superAdminDashboardPages/manageUsers.php'?>
           </div>
           <!-- Admin Dashboard Manage Gallery -->
           <div id="adminDashboardManageGallery" class="hidden w-full px-10 py-5 my-5 h-fit">
                <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'adminDashboardPages/manageGallary.php'?>
           </div>
           <!-- Admin Dashboard Manage Feedbacks -->
           <div id="adminDashboardManageFeedbacks" class="hidden w-full px-10 py-5 my-5 h-fit">
                <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'adminDashboardPages/manageFeedbacks.php'?>
           </div>
           <!-- Admin Dashboard Manage Sponsors -->
           <div id="adminDashboardManageSponsors" class="hidden w-full px-10 py-5 my-5 h-fit">
               <?php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'adminDashboardPages/manageSponsors.php'?>
           </div>
         </section>
         <!-- Logout Conformation window -->
         <div class="w-[550px] h-[250px] bg-white shadow-md rounded absolute top-[50%] left-[50%] translate-x-[-50%] translate-y-[-50%] z-50 items-center justify-center gap-5 p-5 hidden" id="logoutConformationWindow">
            <div><img src="./assets/Illustrations/logout.png" alt="logout.png"></div>
                <div class="flex flex-col items-start gap-5">
                    <div class="flex gap-3"><img src="./assets/icons/caution.png" alt="caution.png"><h4 class="text-xl font-bold text-primary">Logout Conformation</h4></div>
                    <p>Are you sure you want to logout from 
                    the system ?</p>
                    <div class="flex gap-5">
                        <button class="font-semibold rounded bg-background h-[40px] px-10 cursor-pointer hover:opacity-50 duration-100 transition-all ease-in-out" id="cancelBtnLogout" onclick="logoutInput(0);">Cancel</button>
                        <button class="font-semibold rounded bg-primary h-[40px] px-10 text-white hover:opacity-50 duration-100 transition-all ease-in-out cursor-pointer" id="confirmBtnLogout" onclick="logoutInput(1);">Logout</button>
                    </div>
                </div>
         </div>
    </main>
    <div class="mt-5">
        <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . '/include/footer.php'?>
    </div>
    <script src="/university_event_portal/script.js"></script>
    <script src="/university_event_portal/api/logout.js"></script>

    <?php
        } else {
        ?>
            <div class="flex flex-col items-center justify-center w-screen h-screen">
                <div class="px-20 py-10 mx-20 border border-red-500 rounded bg-red-200/10">
                    <p class="text-red-500">Unauthorized Access! You're not a Super Admin.</p>
                    <a class="underline underline-offset-4" href="<?php echo 'http://localhost/university_event_portal/signin.php' ?>"><small>Please Login to access the dashboard</small></a>
                </div>
                 <div class="fixed bottom-0 w-full">
                <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php' ?>
            </div>
            </div>
        <?php
        }
    } else {
        ?>
        <div class="flex flex-col items-center justify-center w-screen h-screen">
            <div class="px-20 py-10 mx-20 border border-red-500 rounded bg-red-200/10">
                <p class="text-red-500">Please Login to access the Dashboard.</p>
                <a class="underline underline-offset-4" href="<?php echo 'http://localhost/university_event_portal/signin.php' ?>"><small>Login here!</small></a>
            </div>
            <div class="fixed bottom-0 w-full">
                <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php' ?>
            </div>
        </div>
    <?php
    }
    ?>
    
</body>
</html>