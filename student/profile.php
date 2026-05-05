<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../auth-check.php");
include("../db.php");

// get logged in user
$user_id = $_SESSION['user_id'];

// fetch user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Profile</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=17">
</head>

<body>

<div class="dashboard-container">

    <h2> My Profile</h2>

    <!-- Back button -->
    <button type="button" class="btn-back" onclick="history.back()" style="margin-bottom:12px;">← Back to Dashboard</button>

    <div class="profile-card">

        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" 
             class="profile-img">

        <h3><?= $user['username']; ?></h3>
        <p><strong>Email:</strong> <?= $user['email']; ?></p>
        <p><strong>Role:</strong> <?= ucfirst($user['role']); ?></p>

        <a href="edit-profile.php" class="btn-edit" 
           style="display:inline-block; margin-top:15px;">
           Edit Profile
        </a>
    </div>

</div>

</body>
</html>
