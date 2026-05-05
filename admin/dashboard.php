<?php
session_start();
include("../auth-check.php");
include("../db.php");

// =====================
// FETCH COUNT DATA
// =====================
$userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$teacherCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='teacher'"))['total'];
$departmentCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM departments"))['total'];
$courseCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM courses"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css?v=100">
</head>

<body>

<div class="dashboard-container">

    <h2>Welcome, Admin</h2>

    <div class="dashboard-links">

        <!-- USERS -->
        <a href="manage-users.php" class="card">
            <h3>Users</h3>
            <p>Total: <?= $userCount ?></p>
        </a>

        <!-- TEACHERS -->
        <a href="manage-users.php?type=teacher" class="card">
            <h3>Teachers</h3>
            <p>Total: <?= $teacherCount ?></p>
        </a>

        <!-- DEPARTMENTS -->
        <a href="manage-department.php" class="card">
            <h3>Departments</h3>
            <p>Total: <?= $departmentCount ?></p>
        </a>

        <!-- COURSES -->
        <a href="manage-courses.php" class="card">
            <h3>Courses</h3>
            <p>Total: <?= $courseCount ?></p>
        </a>

        <!-- SEMESTER -->
        <a href="manage-semester.php" class="card">
            <h3>Semester</h3>
            <p>Manage Sessions</p>
        </a>

        <!-- REPORTS -->
        <a href="manage-reports.php" class="card">
            <h3>Reports</h3>
            <p>View Records</p>
        </a>

    </div>

    <a href="../logout.php" class="logout-btn">Logout</a>

</div>

</body>
</html>
