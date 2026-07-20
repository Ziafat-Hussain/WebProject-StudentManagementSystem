<?php
include("../auth-check.php");
include("../db.php");

$errors = [];

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = trim($_POST['role']);

    if(empty($username) || empty($email) || empty($password)){
        $errors[] = "All fields are required";
    }

    if(empty($errors)){
        $query = "INSERT INTO users(username,email,password,role)
                  VALUES('$username','$email','$password','$role')";
        mysqli_query($conn, $query);
        header("Location: manage-users.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Add User</title>
    <link rel="stylesheet" href="/WebProject/css/style.css?v=21">
</head>

<body>

<div class="container">
    <form class="form-card" action="" method="POST">
        <h2>Add New User</h2>

        <?php if(!empty($errors)): ?>
            <div class="error-box">
                <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
            </div>
        <?php endif; ?>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Role</label>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" class="btn btn-primary">Add User</button>
        
        <div style="margin-top:15px;">
            <a href="manage-users.php" class="btn btn-secondary btn-back"><span class="icon">←</span> Back to Users</a>
        </div>
    </form>
</div>

</body>
</html>
