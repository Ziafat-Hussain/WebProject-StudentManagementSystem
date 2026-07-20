<?php
include("../auth-check.php");
include("../db.php");

// -------------------- ADD SEMESTER --------------------
if (isset($_POST['add'])) {
    $name = trim($_POST['semester_name']);

    if (!empty($name)) {
        mysqli_query($conn, "INSERT INTO semesters (semester_name) VALUES ('$name')");
        echo "<script>alert('Semester Added Successfully');</script>";
    } else {
        echo "<script>alert('Please enter semester name');</script>";
    }
}

// -------------------- DELETE SEMESTER --------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM semesters WHERE id=$id");
    echo "<script>alert('Semester Deleted'); window.location='manage-semester.php';</script>";
}

// -------------------- EDIT SEMESTER --------------------
if (isset($_POST['update'])) {
    $id = $_POST['sem_id'];
    $name = trim($_POST['semester_name']);

    if (!empty($name)) {
        mysqli_query($conn, "UPDATE semesters SET semester_name='$name' WHERE id=$id");
        echo "<script>alert('Semester Updated'); window.location='manage-semester.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Semester</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=12">
</head>

<body>

<div class="dashboard-container">

    <h2>Manage Semesters</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <!-- ADD SEMESTER -->
    <div class="form-card" style="max-width:450px;">
        <h3>Add Semester</h3>

        <form method="POST">
            <label>Semester Name</label>
            <input type="text" name="semester_name" placeholder="Example: Spring 2025">

            <button type="submit" name="add" class="btn btn-primary">Add Semester</button>
        </form>
    </div>

    <br><br>

    <!-- SEMESTER LIST -->
    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Semester Name</th>
            <th>Actions</th>
        </tr>

        <?php
        $query = "SELECT * FROM semesters ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)):
        ?>

        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['semester_name']; ?></td>
            <td>
<button type="button" class="btn-edit" onclick="openEditForm(<?= $row['id']; ?>, <?= json_encode($row['semester_name']); ?>)">Edit</button>

                <a class="btn-delete"
                   href="manage-semester.php?delete=<?= $row['id']; ?>"
                   onclick="return confirm('Are you sure to delete?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>
</div>


<!-- ========== EDIT POPUP FORM ========== -->
<div id="editForm" class="popup">
    <div class="popup-content">
        <h3>Edit Semester</h3>

        <form method="POST">
            <input type="hidden" id="sem_id" name="sem_id">

            <label>Semester Name</label>
            <input type="text" id="sem_name" name="semester_name">

            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <button type="button" onclick="closeEditForm()" class="btn-delete" style="margin-top:10px;">Cancel</button>
        </form>
    </div>
</div>

<!-- JS for Popup -->
<script>
function openEditForm(id, name){
    document.getElementById("editForm").style.display = "block";
    document.getElementById("sem_id").value = id;
    document.getElementById("sem_name").value = name;
}

function closeEditForm(){
    document.getElementById("editForm").style.display = "none";
}
</script>

</body>
</html>
