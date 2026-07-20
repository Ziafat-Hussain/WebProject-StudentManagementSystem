<?php
include("../auth-check.php");
include("../db.php");

$id = $_GET['id'];

$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if(!$user){
    die("User Not Found!");
}

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $role     = $_POST['role'];

    $update = "UPDATE users SET username='$username', email='$email', role='$role'
               WHERE id=$id";

    mysqli_query($conn, $update);
    header("Location: manage-users.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="page-wrapper">

    <a href="manage-users.php" class="back-link">← Back to Manage Users</a>

    <h2 class="page-title">Edit User</h2>

    <div class="form-wrapper">

        <form method="POST">

            <label>Username</label>
            <input type="text" name="username" value="<?= $user['username']; ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= $user['email']; ?>" required>

            <label>Role</label>
            <select name="role" required>
                <option value="student" <?= $user['role']=="student"?'selected':''; ?>>Student</option>
                <option value="teacher" <?= $user['role']=="teacher"?'selected':''; ?>>Teacher</option>
                <option value="admin" <?= $user['role']=="admin"?'selected':''; ?>>Admin</option>
            </select>

            <button type="submit" class="btn btn-primary">Update User</button>
        </form>

    </div>

</div>

</body>
</html>
