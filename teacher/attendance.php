<?php
session_start();
include("../db.php");
include("../auth-check.php");

// Ensure teacher is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$teacher_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0);   // Robust session handling

if ($teacher_id === 0) {
    die('Teacher not identified. Please log in again.');
}
    

/*===========================
    ADD ATTENDANCE
===========================*/
if (isset($_POST['add'])) {
    $student = $_POST['student_id'];
    $course  = $_POST['course_id'];
    $date    = $_POST['date'];
    $status  = $_POST['status'];

    if (!empty($student) && !empty($course)) {
        $query = "INSERT INTO attendance(student_id, course_id, date, status) 
                  VALUES('$student', '$course', '$date', '$status')";
        mysqli_query($conn, $query);
        echo "<script>alert('Attendance Marked');</script>";
    } else {
        echo "<script>alert('Please fill required fields');</script>";
    }
}

/*===========================
    DELETE ATTENDANCE
===========================*/
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM attendance WHERE id=$id");
    echo "<script>alert('Attendance Deleted'); window.location='attendance.php';</script>";
}

/*===========================
    UPDATE ATTENDANCE
===========================*/
if (isset($_POST['update'])) {
    $id = $_POST['att_id'];
    $status = $_POST['status'];

    $update = "UPDATE attendance SET status='$status' WHERE id=$id";
    mysqli_query($conn, $update);

    echo "<script>alert('Attendance Updated'); window.location='attendance.php';</script>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Attendance</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=19">
</head>

<body>

<div class="dashboard-container">

    <h2>Manage Attendance</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <!-- ADD ATTENDANCE FORM -->
    <div class="form-card" style="max-width:550px;">
        <h3>Mark Attendance</h3>

        <form method="POST">

            <label>Select Course</label>
            <select name="course_id" required>
                <option value="">Select Course</option>

                <?php
                $courseQ = mysqli_query($conn, 
                    "SELECT * FROM courses WHERE teacher_id=$teacher_id"
                );
                while ($c = mysqli_fetch_assoc($courseQ)):
                ?>
                    <option value="<?= $c['id']; ?>"><?= $c['course_name']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Select Student</label>
            <select name="student_id" required>
                <option value="">Select Student</option>

                <?php
                $studentQ = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
                while ($s = mysqli_fetch_assoc($studentQ)):
                ?>
                    <option value="<?= $s['id']; ?>"><?= $s['username']; ?></option>
                <?php endwhile; ?>
            </select>

            <label>Date</label>
            <input type="date" name="date" value="<?= date('Y-m-d'); ?>" required>

            <label>Status</label>
            <select name="status">
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>

            <button type="submit" name="add" class="btn btn-primary">Save Attendance</button>

        </form>
    </div>

    <br><br>

    <!-- ATTENDANCE TABLE -->
    <h3>Attendance Records</h3>

    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Course</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
        $query = "
            SELECT a.*, u.username AS student, c.course_name 
            FROM attendance a
            LEFT JOIN users u ON a.student_id = u.id
            LEFT JOIN courses c ON a.course_id = c.id
            WHERE c.teacher_id = $teacher_id
            ORDER BY a.date DESC
        ";

        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['student']; ?></td>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['date']; ?></td>
            <td><?= $row['status']; ?></td>

            <td>
                <button type="button" class="btn-edit"
                    onclick='openEditForm(<?= $row['id']; ?>, <?= json_encode($row['status']); ?>)'>
                    Edit
                </button>

                <a class="btn-delete"
                   href="attendance.php?delete=<?= $row['id']; ?>"
                   onclick="return confirm('Delete this attendance?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

</div>


<!-- POPUP — EDIT ATTENDANCE -->
<div id="editForm" class="popup">
    <div class="popup-content">
        <h3>Edit Attendance</h3>

        <form method="POST">

            <input type="hidden" id="att_id" name="att_id">

            <label>Status</label>
            <select id="status" name="status">
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>

            <button type="submit" name="update" class="btn btn-primary">Update</button>

            <button type="button" class="btn btn-outline" style="margin-top:10px;"
                onclick="closeEditForm()">
                Cancel
            </button>
        </form>
    </div>
</div>

<!-- JS for popup -->
<script>
function openEditForm(id, status){
    document.getElementById("editForm").style.display = "block";
    document.getElementById("att_id").value = id;
    document.getElementById("status").value = status;
}

function closeEditForm(){
    document.getElementById("editForm").style.display = "none";
}
</script>

</body>
</html>
