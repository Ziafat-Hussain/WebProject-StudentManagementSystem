<?php
session_start();
include("../db.php");
include("../auth-check.php");

// Ensure teacher is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$teacher_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
if ($teacher_id === 0) {
    die('Teacher not identified. Please log in again.');
}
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
            FROM users u
            JOIN (
                SELECT student_id
                FROM attendance a
                JOIN courses c ON a.course_id = c.id
                WHERE c.teacher_id = $teacher_id
                UNION
                SELECT student_id
                FROM student_courses sc
                JOIN courses c ON sc.course_id = c.id
                WHERE c.teacher_id = $teacher_id
            ) AS enrolled_students ON u.id = enrolled_students.student_id
            ORDER BY u.username ASC
        ");

        if (mysqli_num_rows($query) == 0) {
            echo "<tr><td colspan='3'>No students found</td></tr>";
        }

        while ($student = mysqli_fetch_assoc($query)):

            // Fetch number of courses this student is connected to for this teacher
            $courseCount = mysqli_query($conn, "
                SELECT COUNT(DISTINCT course_id) AS total
                FROM (
                    SELECT course_id
                    FROM attendance a
                    JOIN courses c ON a.course_id = c.id
                    WHERE a.student_id = {$student['id']} AND c.teacher_id = $teacher_id
                    UNION
                    SELECT course_id
                    FROM student_courses sc
                    JOIN courses c ON sc.course_id = c.id
                    WHERE sc.student_id = {$student['id']} AND c.teacher_id = $teacher_id
                ) AS course_list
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
    <a class="btn btn-secondary btn-back" href="dashboard.php"><span class="icon">←</span> Back to Dashboard</a>

</div>

</body>
</html>
