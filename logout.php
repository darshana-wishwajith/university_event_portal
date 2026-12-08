<?php
session_start();
if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    // Destroy the session
    session_unset();
    session_destroy();

    // When opened as a link (not by AJAX), go to the sign in page
    if (isset($_GET['redirect']) && $_GET['redirect'] == 'signin') {
        header('Location: signin.php');
        exit();
    }
    if (isset($_GET['redirect']) && $_GET['redirect'] == 'home') {
        header('Location: index.php');
        exit();
    }
}
?>
