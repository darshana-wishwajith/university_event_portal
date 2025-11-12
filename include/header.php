<?php session_start(); ?>

<!-- PC navbar -->
<header class="hidden shadow-lg bg-section-bg md:block" id="navbar">
    <div class="flex items-center justify-between h-[80px] px-[100px]">
        <div>
            <a href="index.php"><img src="./assets/primary-logo.png" alt="logo"></a>
        </div>
        <?php
        if (isset($_SESSION['logged_in_user'])) {
            $user_role = $_SESSION['logged_in_user']['role_name'];
            ?>
                <div class="w-[200px]">
                    <button class="container primary-btn" onclick="gotoDashboard('<?php echo $user_role; ?>')">
                        <img src="./assets/icons/dashboard.png" alt="dashboard_icon"> Dashboard
                    </button>
                </div>
            <?php
        } else {
        ?>
            <div class="w-[200px]">
                <button class="container primary-btn" onclick="gotoLogin()">
                    <img src="./assets/icons/signin.png" alt="sign_in_icon"> Sign In
                </button>
            </div>

        <?php
        }
        ?>
    </div>
</header>

<!-- Mobile navbar -->
<header class="shadow-lg bg-section-bg md:hidden" id="mobileNav">
    <div class="flex items-center justify-between h-[80px] px-[25px]">
        <div>
            <a href="#"><img src="./assets/primary-logo.png" alt="logo"></a>
        </div>
        <div class='cursor-pointer' onclick="toggleMobileMenu();">
            <img src="./assets/icons/burger.png" alt="burger.png" id="burgerMenuIcon">
            <img src="./assets/icons/close.png" alt="close.png" class='hidden' id="closeIcon">
        </div>
    </div>
</header>

<div class="absolute w-11/12 px-10 duration-300 ease-in-out shadow-2xl h-full bg-section-bg z-50 md:hidden -left-full mt-[20px] rounded" id="offCanvasMobile">
    <!-- <div id="OffCanvasCloseIcon" onclick="closeOffCanvasMobile();" class="flex items-center justify-end mt-10 cursor-pointer">
        <img src="./assets/icons/close.png" alt="close.png">
    </div> -->

    <?php
    if (isset($_SESSION['logged_in_user'])) {
         $user_role = $_SESSION['logged_in_user']['role_name'];
            ?>
            <div class="flex items-start justify-center">
                <div class="w-[200px] mt-10">
                    <button class="container primary-btn" onclick="gotoDashboard('<?php echo $user_role; ?>')">
                        <img src="./assets/icons/dashboard.png" alt="dashboard_icon"> Dashboard
                    </button>
                </div>
            </div>
            <?php
    } else {
    ?>
        <div class="flex items-start justify-center">
            <div class="w-[200px] mt-10">
                <button class="container primary-btn" onclick="gotoLogin()">
                    <img src="./assets/icons/signin.png" alt="sign_in_icon"> Sign In
                </button>
            </div>

        </div>

        <?php
    }
        ?>
        </div>
</div>