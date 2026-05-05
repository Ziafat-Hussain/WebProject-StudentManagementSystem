<?php
// Show errors (good for development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect to login page
header("Location: login.php");
exit();
?>
