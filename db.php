<?php
$host = "127.0.0.1:3307";  // Include the MySQL port
$user = "root";
$pass = "";
$dbname = "webproject";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
