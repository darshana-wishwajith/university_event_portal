<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <!-- TailwindCSS CDN & Customizations -->
    <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/head.php'?>  
</head>
<body class="bg-background">
    <div class="container px-[20px] md:px-[80px] mx-auto flex flex-col justify-center h-screen">
        <div class="mb-20">
            <h1 class="text-3xl font-bold text-center md:text-5xl text-primary">404 - Page Not Found</h1>
        </div>
        <div class="flex flex-col items-center justify-center md:flex-row gap-14">
            <div class="max-w-60"><img src="./assets/Illustrations/404.svg" alt="404-image"></div>
            <div>
                <h2 class="text-base font-light md:text-2xl">Oops! The page you're looking for is not in our system ):</h2>
                <p class="px-5 py-3 my-10 bg-section-bg text-error">
                    <?php 
                        $protocol = $_SERVER['SERVER_PORT'] == 443 ? 'https://' : 'http://';
                        $current_URL = $protocol.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
                        echo $current_URL;
                    ?>
                </p>
            <div>
                <button class="px-10 primary-btn w-fit" onclick="window.location = 'index.php'" onmouseover="animateHomeBtn();" onmouseleave="animateHomeBtn();"><img src="./assets/icons/back_light.png" alt="back_icon" id="backIcon404" class="transition-all duration-300 ease-linear">Go back to the Home</button>
            </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="fixed bottom-0 w-full">
        <?Php include $_SERVER['DOCUMENT_ROOT'] . '/university_event_portal/' . 'include/footer.php'?>
    </div>

    <!-- Javascript -->
    <script src="./api/404.js"></script>
    <script src="script.js"></script>
</body>
</html>