<?php
session_start();
include("../db.php");
include("../auth-check.php");

// Ensure teacher is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="dashboard-container">

    <h2>Students Enrolled in Your Courses</h2>

    <table class="data-table">
        <tr>
            <th>Student Name</th>
            <th>Email</th>
            <th>Courses Enrolled</th>
        </tr>

        <?php
        /* 
           Get unique students enrolled in ANY course 
           taught by the logged-in teacher
        */
        $query = mysqli_query($conn, "
            SELECT DISTINCT u.id, u.username, u.email 
            FROM attendance a
            JOIN users u ON a.student_id = u.id
            JOIN courses c ON a.course_id = c.id
            WHERE c.teacher_id = $teacher_id
            ORDER BY u.username ASC
        ");

        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='3'>No students found</td></tr>";
        }

        while ($student = mysqli_fetch_assoc($query)):

            // Fetch number of courses this student attends with this teacher
            $courseCount = mysqli_query($conn, "
                SELECT COUNT(DISTINCT course_id) AS total
                FROM attendance a
                JOIN courses c ON a.course_id = c.id
                WHERE a.student_id = {$student['id']}
                  AND c.teacher_id = $teacher_id
            ");
            $c = mysqli_fetch_assoc($courseCount);
        ?>

        <tr>
            <td><?= $student['username']; ?></td>
            <td><?= $student['email']; ?></td>
            <td><?= $c['total']; ?> Course(s)</td>
        </tr>

        <?php endwhile; ?>

    </table>

    <br>
    <a class="logout-btn" href="dashboard.php">Back</a>

</div>

</body>
</html>
