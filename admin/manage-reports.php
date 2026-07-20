<?php
include("../auth-check.php");
include("../db.php");

// Count totals
$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='student'"))['total'];
$teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='teacher'"))['total'];
$courses  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM courses"))['total'];
$depart   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM departments"))['total'];

// Fetch students for report dropdowns
$studentsList = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Reports</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=11">
</head>

<body>

<div class="dashboard-container">

    <h2>Reports Dashboard</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <!-- SUMMARY CARDS (use classes that match your CSS) -->
    <div class="dashboard-links" style="display:flex; gap:20px; flex-wrap:wrap; justify-content:center;">
        <a class="card" href="manage-users.php?role=student">
            <div class="card-icon"></div>
            <h3>Total Students</h3>
            <p><?= $students; ?></p>
        </a>

        <a class="card" href="manage-users.php?role=teacher">
            <div class="card-icon"></div>
            <h3>Total Teachers</h3>
            <p><?= $teachers; ?></p>
        </a>

        <a class="card" href="manage-courses.php">
            <div class="card-icon"></div>
            <h3>Total Courses</h3>
            <p><?= $courses; ?></p>
        </a>

        <a class="card" href="manage-department.php">
            <div class="card-icon"></div>
            <h3>Departments</h3>
            <p><?= $depart; ?></p>
        </a>
    </div>

    <br><hr><br>

    <!-- ATTENDANCE REPORT -->
    <h3>Attendance Report</h3>

    <form method="GET">
        <label>Select Student</label>
        <select name="std_att" required>
            <option value="">-- Select Student --</option>
            <?php while ($s = mysqli_fetch_assoc($studentsList)): ?>
                <option value="<?= $s['id']; ?>"><?= $s['username']; ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-primary">View Attendance</button>
    </form>

    <?php
    if (isset($_GET['std_att'])) {
        $student_id = $_GET['std_att'];

        $attQ = "
            SELECT a.date, a.status, c.course_name
            FROM attendance a
            LEFT JOIN courses c ON a.course_id=c.id
            WHERE a.student_id=$student_id
            ORDER BY a.date DESC
        ";
        $attR = mysqli_query($conn, $attQ);
    ?>

    <table class="data-table" style="margin-top:20px;">
        <tr>
            <th>Date</th>
            <th>Course</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($attR)): ?>
        <tr>
            <td><?= $row['date']; ?></td>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php } ?>

    <br><hr><br>

    <!-- GRADE REPORT -->
    <h3>Grade Report</h3>

    <form method="GET">
        <label>Select Student</label>
        <select name="std_grade" required>
            <option value="">-- Select Student --</option>
            <?php
            $studentsList2 = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
            while ($s2 = mysqli_fetch_assoc($studentsList2)):
            ?>
                <option value="<?= $s2['id']; ?>"><?= $s2['username']; ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn btn-primary">View Grades</button>
    </form>

    <?php
    if (isset($_GET['std_grade'])) {
        $student_id = $_GET['std_grade'];

        $gradeQ = "
            SELECT g.grade, c.course_name
            FROM grades g
            LEFT JOIN courses c ON g.course_id=c.id
            WHERE g.student_id=$student_id
        ";
        $gradeR = mysqli_query($conn, $gradeQ);
    ?>

    <table class="data-table" style="margin-top:20px;">
        <tr>
            <th>Course</th>
            <th>Grade</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($gradeR)): ?>
        <tr>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['grade']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php } ?>

</div>

</body>
</html>
