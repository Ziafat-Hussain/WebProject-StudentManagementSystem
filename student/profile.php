<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../auth-check.php");
include("../db.php");

// determine current user id
$user_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
if ($user_id === 0) {
    die('User not identified. Please log in again.');
}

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
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <div class="profile-card">

        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" 
             class="profile-img">

        <h3><?= $user['username']; ?></h3>
        <p><strong>Email:</strong> <?= $user['email']; ?></p>
        <p><strong>Role:</strong> <?= ucfirst($user['role']); ?></p>

          <a href="edit-profile.php" class="btn btn-outline" 
              style="display:inline-block; margin-top:15px;">
              Edit Profile
          </a>
    </div>

</div>

</body>
</html>
