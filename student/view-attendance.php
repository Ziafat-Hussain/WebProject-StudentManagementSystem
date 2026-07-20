<?php

include("../auth-check.php");
include("../db.php");

// determine student id robustly
$student_id = 0;
if (isset($_SESSION['user']['id'])) {
    $student_id = (int) $_SESSION['user']['id'];
} elseif (isset($_SESSION['user_id'])) {
    $student_id = (int) $_SESSION['user_id'];
}

// optional course filter
$filter_course = 0;
if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {
    $filter_course = (int) $_GET['course_id'];
}

// summary: counts per course
$summary_q = mysqli_query($conn, "
    SELECT 
        c.id,
        c.course_name,
        SUM(CASE WHEN LOWER(a.status)='present' THEN 1 ELSE 0 END) AS present_count,
        SUM(CASE WHEN LOWER(a.status)='absent' THEN 1 ELSE 0 END) AS absent_count,
        COUNT(*) AS total_count
    FROM attendance a
    JOIN courses c ON a.course_id = c.id
    WHERE a.student_id = $student_id
    GROUP BY c.id
    ORDER BY c.course_name
");

// detailed records (filtered if course selected)
$detail_sql = "
    SELECT a.*, c.course_name
    FROM attendance a
    LEFT JOIN courses c ON a.course_id = c.id
    WHERE a.student_id = $student_id
";
if ($filter_course) {
    $detail_sql .= " AND a.course_id = $filter_course";
}
$detail_sql .= " ORDER BY a.date DESC";
$detail_q = mysqli_query($conn, $detail_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Attendance</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=15">
</head>

<body>

<div class="dashboard-container">

    <h2>My Attendance</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <!-- Summary per course -->
    <h3>Attendance Summary by Course</h3>
    <?php if ($summary_q && mysqli_num_rows($summary_q) > 0): ?>
        <table class="data-table" style="margin-bottom:18px;">
            <tr>
                <th>Course</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Total</th>
            </tr>
            <?php while ($s = mysqli_fetch_assoc($summary_q)): ?>
            <tr>
                <td>
                    <a href="view-attendance.php?course_id=<?= $s['id']; ?>" style="text-decoration:none;">
                        <?= htmlspecialchars($s['course_name']); ?>
                    </a>
                </td>
                <td style="color:green; font-weight:700;"><?= $s['present_count']; ?></td>
                <td style="color:red; font-weight:700;"><?= $s['absent_count']; ?></td>
                <td><?= $s['total_count']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="color:red;">No attendance records found.</p>
    <?php endif; ?>

    <!-- Show selected course / clear filter -->
    <?php if ($filter_course): ?>
        <div style="margin-bottom:12px;">
            <strong>Showing records for course ID: <?= $filter_course; ?></strong>
            <a href="view-attendance.php" style="margin-left:12px;">Show All</a>
        </div>
    <?php endif; ?>

    <!-- Detailed records -->
    <h3>Detailed Records <?= $filter_course ? "(Filtered)" : ""; ?></h3>
    <table class="data-table">
        <tr>
            <th>#</th>
            <th>Date</th>
            <th>Course</th>
            <th>Status</th>
        </tr>

        <?php if ($detail_q && mysqli_num_rows($detail_q) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($detail_q)): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['date']; ?></td>
                    <td><?= htmlspecialchars($row['course_name']); ?></td>
                    <td style="font-weight:bold; color:<?= (strtolower($row['status']) === 'present') ? 'green' : 'red'; ?>">
                        <?= htmlspecialchars($row['status']); ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align:center; color:red;">
                    No detailed records found<?= $filter_course ? " for this course." : "."; ?>
                </td>
            </tr>
        <?php endif; ?>

    </table>

</div>

</body>
</html>
