<?php
session_start();

// Clear session and cookie
session_unset();
session_destroy();

if (isset($_COOKIE['rememberUser'])) {
    setcookie("rememberUser", "", time() - 3600); // delete cookie
}

// Redirect to login page
header("Location: login.php");
exit;
?>