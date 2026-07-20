<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("../auth-check.php");
include("../db.php");

// --- Handle enroll POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    $student_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
    $course_id  = (int) ($_POST['course_id'] ?? 0);

    if ($student_id === 0 || $course_id === 0) {
        echo "<script>alert('Invalid request.'); window.location='courses.php';</script>";
        exit;
    }

    // server-side duplicate check
    $chk = mysqli_query($conn, "SELECT id FROM student_courses WHERE student_id = $student_id AND course_id = $course_id LIMIT 1");
    if (mysqli_num_rows($chk) > 0) {
        echo "<script>alert('You are already enrolled in this course.'); window.location='courses.php';</script>";
        exit;
    }

    // insert enrollment
    $ins = mysqli_query($conn, "INSERT INTO student_courses (student_id, course_id, created_at) VALUES ($student_id, $course_id, NOW())");
    if ($ins) {
        echo "<script>alert('Enrollment successful.'); window.location='courses.php';</script>";
    } else {
        // handle possible duplicate-key or other DB error
        $err = mysqli_error($conn);
        echo "<script>alert('Failed to enroll: " . addslashes($err) . "'); window.location='courses.php';</script>";
    }
    exit;
}

// determine current student id and fetch enrolled course ids
$student_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);
$enrolled = [];
if ($student_id) {
    $er = mysqli_query($conn, "SELECT course_id FROM student_courses WHERE student_id = $student_id");
    while ($r = mysqli_fetch_assoc($er)) {
        $enrolled[] = (int) $r['course_id'];
    }
}

// Fetch courses with teacher names
$query = "
    SELECT 
        c.id,
        c.course_name,
        c.course_code,
        t.username AS teacher_name
    FROM courses c
    LEFT JOIN users t 
        ON c.teacher_id = t.id 
        AND t.role = 'teacher'
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Courses</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=14">
</head>

<body>

<div class="dashboard-container">

    <h2>My Courses</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <table class="data-table">
        <tr>
            <th>Course Name</th>
            <th>Course Code</th>
            <th>Teacher</th>
            <th>Action</th>
        </tr>

        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($course = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($course['course_name']); ?></td>
                    <td><?= htmlspecialchars($course['course_code']); ?></td>
                    <td><?= htmlspecialchars($course['teacher_name'] ?: "Not Assigned"); ?></td>
                    <td>
                        <?php if (in_array((int)$course['id'], $enrolled)): ?>
                            <span class="btn btn-secondary btn-sm" style="opacity:0.7; pointer-events:none;">Enrolled</span>
                        <?php else: ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="course_id" value="<?= $course['id']; ?>">
                                <button type="submit" name="enroll" class="btn btn-primary btn-sm">Enroll</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No courses found.</td>
            </tr>
        <?php endif; ?>

    </table>

</div>

</body>
</html>
