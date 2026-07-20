<?php
include("../db.php");
session_start();

// Default: show all users
$title = "Users";
$filterQuery = "";

// Apply filter if role is in URL
if (isset($_GET['role'])) {
    $role = strtolower($_GET['role']); // convert to lowercase

    if ($role == "teacher" || $role == "student") {
        $filterQuery = "WHERE role='$role'";
        $title = ucfirst($role) . "s"; // Students | Teachers
    }
}

// Final query
$query = "SELECT * FROM users $filterQuery ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Manage Users</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=22">
</head>

<body>

<div class="dashboard-container">
    <h2>Manage Users</h2>

    <!-- Back button -->
    <a href="dashboard.php" class="btn btn-secondary btn-back" style="margin-bottom:12px;"><span class="icon">←</span> Back to Dashboard</a>

    <a href="add-user.php" class="btn btn-primary btn-sm" style="display:inline-block; margin-left:12px;">+ Add New User</a>

    <table class="data-table">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php
        $query = "SELECT * FROM users";
        $result = mysqli_query($conn, $query);

        while($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= ucfirst($row['role']); ?></td>
            <td>
                <a class="btn-edit" href="edit-user.php?id=<?= $row['id']; ?>">Edit</a>
                <a class="btn-delete" href="delete-user.php?id=<?= $row['id']; ?>"
                   onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
</div>

</body>
</html>
