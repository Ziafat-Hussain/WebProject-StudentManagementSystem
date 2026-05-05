<?php
session_start();
include("../db.php");
include("../auth-check.php");

// Ensure user is a teacher
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit();
}

$teacher_id = $_SESSION['user_id']; // from login session

// 1️⃣ Count courses assigned to teacher
$courses_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM courses WHERE teacher_id=$teacher_id");
$courses = mysqli_fetch_assoc($courses_q)['total'];

// 2️⃣ Count students enrolled in teacher courses

   $students_q = mysqli_query($conn, "
    SELECT COUNT(DISTINCT student_id) AS total 
    FROM attendance 
    JOIN courses ON attendance.course_id = courses.id
    WHERE courses.teacher_id = $teacher_id
");
  $students = mysqli_fetch_assoc($students_q)['total'];

// 3️⃣ Count attendance records linked to teacher courses
  $attendance_q = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM attendance
    JOIN courses ON attendance.course_id = courses.id
    WHERE courses.teacher_id = $teacher_id
");
$attendance = mysqli_fetch_assoc($attendance_q)['total'];

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=18">
</head>

<body>
<div class="dashboard-container">

    <h2>Welcome, <?= $_SESSION['username']; ?> (Teacher)</h2>

    <div class="dashboard-links">

        <a class="card" href="attendance.php">
            <div class="card-icon"></div>
            <h3>Manage Attendance</h3>
            <p><?= $attendance; ?> Records</p>
        </a>

        <a class="card" href="grades.php">
            <div class="card-icon"></div>
            <h3>Manage Grades</h3>
            <p><?= $students; ?> Students</p>
        </a>

        <a class="card" href="student-list.php">
            <div class="card-icon"></div>
            <h3>Student List</h3>
            <p><?= $students; ?> Students</p>
        </a>

    </div>

    <br><br>

    <div style="text-align:center; margin-top:20px;">
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

</div>
</body>
</html>
