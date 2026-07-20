<?php
include("../auth-check.php");
include("../db.php");

$teacher_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);

if ($teacher_id === 0) {
    die('Teacher not identified. Please log in again.');
}

// Fetch courses assigned to this teacher
$query = mysqli_query($conn, "
    SELECT c.id, c.course_name, d.department_name
    FROM courses c
    LEFT JOIN departments d ON c.department_id = d.id
    WHERE c.teacher_id = $teacher_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Courses</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="dashboard-container">

    <h2>My Courses</h2>

    <table class="data-table">
        <tr>
            <th>#</th>
            <th>Course Name</th>
            <th>Department</th>
            <th>Total Students</th>
        </tr>

        <?php 
        $count = 1;

        if (mysqli_num_rows($query) > 0) {

            while ($row = mysqli_fetch_assoc($query)) {

                $course_id = $row['id'];

                // Count students enrolled in this course
                $stdCount = mysqli_fetch_assoc(mysqli_query($conn,"
                    SELECT COUNT(*) AS total 
                    FROM student_courses 
                    WHERE course_id = $course_id
                "))['total'];
        ?>

        <tr>
            <td><?= $count++; ?></td>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['department_name']; ?></td>
            <td><?= $stdCount; ?></td>
        </tr>

        <?php 
            }
        } 
        else {
        ?>

        <tr>
            <td colspan="4" style="text-align:center; color:red;">
                No courses assigned.
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
