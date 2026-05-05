<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user session does not exist → redirect to login
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: ../login.php");
    exit();
}

// Shortcut variables
$user = $_SESSION['user'];
$user_id = $_SESSION['user']['id'];
$role = $_SESSION['user']['role'];
?>
