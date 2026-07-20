<?php
include("../auth-check.php");
include("../db.php");

// ------------------------
// ADD Department
// ------------------------
if (isset($_POST['add'])) {
    $name = trim($_POST['department_name']);
    if (!empty($name)) {
        mysqli_query($conn, "INSERT INTO departments (department_name) VALUES ('$name')");
        echo "<script>alert('Department Added Successfully');</script>";
    } else {
        echo "<script>alert('Please enter department name');</script>";
    }
}

// ------------------------
// DELETE Department
// ------------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM departments WHERE id = $id");
    header("Location: manage-department.php");
    exit();
}

// ------------------------
// UPDATE Department
// ------------------------
if (isset($_POST['update'])) {
    $id = $_POST['dept_id'];
    $newName = trim($_POST['department_name']);
    if (!empty($newName)) {
        mysqli_query($conn, "UPDATE departments SET department_name='$newName' WHERE id=$id");
        echo "<script>alert('Department Updated'); window.location='manage-department.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Departments</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="dashboard-container">
    <h2>Manage Departments</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <!-- ADD Department Form -->
    <div class="form-card" style="max-width:450px;">
        <h3>Add Department</h3>

        <form method="POST">
            <label>Department Name</label>
            <input type="text" name="department_name" placeholder="Enter department name">

            <button type="submit" name="add" class="btn btn-primary">Add Department</button>
        </form>
    </div>

    <br><br>

    <!-- Departments Table -->
    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Department Name</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM departments ORDER BY id DESC");
        while ($row = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['department_name']; ?></td>
            <td>
                <button type="button" class="btn-edit" onclick="openEditForm(<?= $row['id']; ?>, <?= json_encode($row['department_name']); ?>)">Edit</button>

                <a class="btn-delete" 
                   href="manage-department.php?delete=<?= $row['id']; ?>"
                   onclick="return confirm('Are you sure to delete?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>
</div>


<!-- EDIT POPUP FORM -->
<div id="editForm" class="popup">
    <div class="popup-content">
        <h3>Edit Department</h3>

        <form method="POST">
            <input type="hidden" id="dept_id" name="dept_id">

            <label>Department Name</label>
            <input type="text" id="dept_name" name="department_name">

            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <button type="button" onclick="closeEditForm()" class="btn-delete" style="margin-top:10px;">Cancel</button>
        </form>
    </div>
</div>

<script>
function openEditForm(id, name){
    document.getElementById('editForm').style.display = 'block';
    document.getElementById('dept_id').value = id;
    document.getElementById('dept_name').value = name;
}

function closeEditForm(){
    document.getElementById('editForm').style.display = 'none';
}
</script>

</body>
</html>
