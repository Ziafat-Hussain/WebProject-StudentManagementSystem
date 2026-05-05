<?php
include("../auth-check.php");
include("../db.php");

$id = $_GET['id'];

$query = "DELETE FROM users WHERE id=$id";
mysqli_query($conn, $query);

header("Location: manage-users.php");
exit;
?>
