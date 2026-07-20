<?php
session_start();
include("../db.php");
include("../auth-check.php");

// Ensure teacher login
if (!isset($_SESSION['role']) || $_SESSION['role'] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$teacher_id = (int) ($_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0); // Robust session handling

if ($teacher_id === 0) {
    die('Teacher not identified. Please log in again.');
}


/*==============================
       ADD GRADE
==============================*/
if (isset($_POST['add'])) {
    $student = $_POST['student_id'];
    $course  = $_POST['course_id'];
    $grade   = trim($_POST['grade']);

    if (!empty($student) && !empty($course) && !empty($grade)) {
        $query = "INSERT INTO grades(student_id, course_id, grade)
                  VALUES('$student', '$course', '$grade')";
        mysqli_query($conn, $query);

        echo "<script>alert('Grade added successfully');</script>";
    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
}

/*==============================
        DELETE GRADE
==============================*/
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM grades WHERE id=$id");

    echo "<script>alert('Grade deleted'); window.location='grades.php';</script>";
}

/*==============================
       UPDATE GRADE
==============================*/
if (isset($_POST['update'])) {
    $id = $_POST['grade_id'];
    $grade = trim($_POST['grade']);

    mysqli_query($conn, "UPDATE grades SET grade='$grade' WHERE id=$id");

    echo "<script>alert('Grade updated'); window.location='grades.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Grades</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=20">
</head>

<body>

<div class="dashboard-container">

    <h2>Manage Grades</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <!-- ADD GRADE FORM -->
    <div class="form-card" style="max-width:550px;">
        <h3>Add Grade</h3>

        <form method="POST">

            <!-- Select Course -->
            <label>Select Course</label>
            <select name="course_id" required>
                <option value="">Select Course</option>

                <?php
                $courseQ = mysqli_query($conn,
                    "SELECT * FROM courses WHERE teacher_id = $teacher_id"
                );
                while ($c = mysqli_fetch_assoc($courseQ)):
                ?>
                    <option value="<?= $c['id']; ?>"><?= $c['course_name']; ?></option>
                <?php endwhile; ?>
            </select>

            <!-- Select Student -->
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

            <!-- Grade -->
            <label>Grade</label>
            <input type="text" name="grade" placeholder="A, B, C, D, F" required>

            <button type="submit" name="add" class="btn btn-primary">Add Grade</button>
        </form>
    </div>

    <br><br>

    <!-- GRADE TABLE -->
    <h3>Grade Records</h3>

    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Course</th>
            <th>Grade</th>
            <th>Actions</th>
        </tr>

        <?php
        $query = "
            SELECT g.*, u.username AS student, c.course_name
            FROM grades g
            LEFT JOIN users u ON g.student_id=u.id
            LEFT JOIN courses c ON g.course_id=c.id
            WHERE c.teacher_id = $teacher_id
            ORDER BY g.id DESC
        ";

        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['student']; ?></td>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['grade']; ?></td>

            <td>
                <button type="button" class="btn-edit"
                    onclick='openEditForm(<?= $row['id']; ?>, <?= json_encode($row['grade']); ?>)'>
                    Edit
                </button>

                <a class="btn-delete"
                   href="grades.php?delete=<?= $row['id']; ?>"
                   onclick="return confirm('Delete this grade?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

</div>

<!-- POPUP EDIT FORM -->
<div id="editForm" class="popup">
    <div class="popup-content">
        <h3>Edit Grade</h3>

        <form method="POST">
            <input type="hidden" name="grade_id" id="grade_id">

            <label>Grade</label>
            <input type="text" name="grade" id="grade_value">

            <button type="submit" name="update" class="btn btn-primary">Update</button>

            <button type="button" class="btn-delete" style="margin-top:10px;"
                onclick="closeEditForm()">
                Cancel
            </button>
        </form>
    </div>
</div>

<!-- JS for Popup -->
<script>
function openEditForm(id, grade){
    document.getElementById("editForm").style.display = "block";
    document.getElementById("grade_id").value = id;
    document.getElementById("grade_value").value = grade;
}

function closeEditForm(){
    document.getElementById("editForm").style.display = "none";
}
</script>

</body>
</html>
