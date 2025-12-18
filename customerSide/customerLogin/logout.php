<?php
// Initialize the session
require_once '../config.php';
session_start();

// Check if the user is already logged out
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Redirect to home page
    header("Location: ../home/home.php");
    exit;
}

// Unset custom cookies (change cookie_name to the actual name of your custom cookie)
setcookie('cookie_name', '', time() - 3600, '/');

// Clear session data
session_unset();
session_destroy();

// Prevent caching
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past

    header("location: ../home/home.php"); // Redirect to the home page
    exit;
?>