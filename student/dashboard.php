<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../auth-check.php");
include("../db.php");

// determine current user id (handles common session keys)
$user_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = (int) $_SESSION['user_id'];
} elseif (isset($_SESSION['user']['id'])) {
    $user_id = (int) $_SESSION['user']['id'];
} elseif (isset($_SESSION['id'])) {
    $user_id = (int) $_SESSION['id'];
}

// attendance counts (case-insensitive)
$present = 0;
$absent  = 0;
if ($user_id) {
    $q1 = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM attendance WHERE student_id = $user_id AND LOWER(status) = 'present'");
    $present = (int) mysqli_fetch_assoc($q1)['cnt'];

    $q2 = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM attendance WHERE student_id = $user_id AND LOWER(status) = 'absent'");
    $absent = (int) mysqli_fetch_assoc($q2)['cnt'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=13">
</head>

<body>

<div class="dashboard-container">

    <h2>Welcome, <?= $_SESSION['username']; ?> </h2>

    <!-- Attendance summary cards -->
    <div class="dashboard-links" style="gap:12px; margin-bottom:14px;">
        <a class="card" href="view-attendance.php">
            <h3>Present</h3>
            <p style="color:green; font-weight:700;"><?= $present; ?></p>
        </a>

        <a class="card" href="view-attendance.php">
            <h3>Absent</h3>
            <p style="color:red; font-weight:700;"><?= $absent; ?></p>
        </a>
    </div>

    <!-- Dashboard Cards Section -->
    <div class="dashboard-links">

        <!-- My Courses -->
        <a href="courses.php" class="card">
            <h3> My Courses</h3>
            <p>View enrolled courses</p>
        </a>

        <!-- Attendance -->
        <a href="view-attendance.php" class="card">
            <h3> Attendance</h3>
            <p>View Records</p>
        </a>

        <!-- Grades -->
        <a href="view-grades.php" class="card">
            <h3> Grades</h3>
            <p>View Entries</p>
        </a>

        <!-- Profile -->
        <a href="profile.php" class="card">
            <h3> My Profile</h3>
            <p>Update Profile</p>
        </a>

    </div>

    <br><br>

    <!-- Logout button -->
    <a href="../logout.php" class="logout-btn">Logout</a>

</div>

</body>
</html>
