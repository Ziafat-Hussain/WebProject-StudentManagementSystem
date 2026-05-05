<?php
include("../auth-check.php");
include("../db.php");

// -------------------- ADD COURSE --------------------
if (isset($_POST['add'])) {
    $name = trim($_POST['course_name']);
    $dept = $_POST['department_id'];
    $teacher = $_POST['teacher_id'];

    if (!empty($name)) {
        $query = "INSERT INTO courses(course_name, department_id, teacher_id)
                  VALUES('$name', '$dept', '$teacher')";
        mysqli_query($conn, $query);
        echo "<script>alert('Course Added Successfully');</script>";
    } else {
        echo "<script>alert('Please enter course name');</script>";
    }
}

// -------------------- DELETE COURSE --------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM courses WHERE id=$id");
    echo "<script>alert('Course Deleted'); window.location='manage-courses.php';</script>";
}

// -------------------- UPDATE COURSE --------------------
if (isset($_POST['update'])) {
    $id = $_POST['course_id'];
    $newName = trim($_POST['course_name']);
    $dept = $_POST['department_id'];
    $teacher = $_POST['teacher_id'];

    $update = "UPDATE courses SET 
               course_name='$newName',
               department_id='$dept',
               teacher_id='$teacher'
               WHERE id=$id";

    mysqli_query($conn, $update);
    echo "<script>alert('Course Updated'); window.location='manage-courses.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Courses</title>
    <link rel="stylesheet" href="/WebProject/css/style.css">
</head>

<body>

<div class="dashboard-container">

    <h2>Manage Courses</h2>

    <button type="button" class="btn-back" onclick="history.back()" style="margin-bottom:10px;">← Back</button>

    <!-- ADD COURSE FORM -->
    <div class="form-card" style="max-width:500px;">
        <h3>Add Course</h3>

        <form method="POST">
            <label>Course Name</label>
            <input type="text" name="course_name">

            <label>Select Department</label>
            <select name="department_id">
                <option value="">Select Department</option>
                <?php  
                $deptQ = mysqli_query($conn, "SELECT * FROM departments");
                while($d = mysqli_fetch_assoc($deptQ)){
                    echo "<option value='{$d['id']}'>{$d['department_name']}</option>";
                }
                ?>
            </select>

            <label>Select Teacher</label>
            <select name="teacher_id">
                <option value="">Select Teacher</option>
                <?php  
                $teacherQ = mysqli_query($conn, "SELECT * FROM users WHERE role='teacher'");
                while($t = mysqli_fetch_assoc($teacherQ)){
                    echo "<option value='{$t['id']}'>{$t['username']}</option>";
                }
                ?>
            </select>

            <button type="submit" name="add">Add Course</button>
        </form>
    </div>

    <br><br>

    <!-- COURSE TABLE -->
    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Course</th>
            <th>Department</th>
            <th>Teacher</th>
            <th>Actions</th>
        </tr>

        <?php
        $query = "SELECT c.*, d.department_name, u.username AS teacher
                  FROM courses c
                  LEFT JOIN departments d ON c.department_id=d.id
                  LEFT JOIN users u ON c.teacher_id=u.id
                  ORDER BY c.id DESC";

        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['course_name']; ?></td>
            <td><?= $row['department_name']; ?></td>
            <td><?= $row['teacher']; ?></td>
            <td>
                <button class="btn-edit"
                        onclick="openEditForm(
                            '<?= $row['id']; ?>',
                            '<?= $row['course_name']; ?>',
                            '<?= $row['department_id']; ?>',
                            '<?= $row['teacher_id']; ?>'
                        )">Edit</button>

                <a class="btn-delete"
                   href="manage-courses.php?delete=<?= $row['id']; ?>"
                   onclick="return confirm('Delete this course?')">Delete</a>
            </td>
        </tr>

        <?php endwhile; ?>
    </table>
</div>


<!-- **************** EDIT COURSE POPUP **************** -->
<div id="editForm" class="popup">
    <div class="popup-content">
        <h3>Edit Course</h3>

        <form method="POST">

            <input type="hidden" id="course_id" name="course_id">

            <label>Course Name</label>
            <input type="text" id="course_name" name="course_name">

            <label>Select Department</label>
            <select id="department_id" name="department_id">
                <?php  
                $deptQ = mysqli_query($conn, "SELECT * FROM departments");
                while($d = mysqli_fetch_assoc($deptQ)){
                    echo "<option value='{$d['id']}'>{$d['department_name']}</option>";
                }
                ?>
            </select>

            <label>Select Teacher</label>
            <select id="teacher_id" name="teacher_id">
                <?php  
                $teacherQ = mysqli_query($conn, "SELECT * FROM users WHERE role='teacher'");
                while($t = mysqli_fetch_assoc($teacherQ)){
                    echo "<option value='{$t['id']}'>{$t['username']}</option>";
                }
                ?>
            </select>

            <button type="submit" name="update">Update</button>
            <button type="button" onclick="closeEditForm()" class="btn-delete" style="margin-top:10px;">Cancel</button>
        </form>
    </div>
</div>


<!-- ************ JS POPUP HANDLER ************ -->
<script>
function openEditForm(id, name, dept, teacher){
    document.getElementById("editForm").style.display = "block";
    document.getElementById("course_id").value = id;
    document.getElementById("course_name").value = name;
    document.getElementById("department_id").value = dept;
    document.getElementById("teacher_id").value = teacher;
}

function closeEditForm(){
    document.getElementById("editForm").style.display = "none";
}
</script>

</body>
</html>
