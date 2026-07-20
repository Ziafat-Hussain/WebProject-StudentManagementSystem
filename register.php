<?php
// Start session
session_start();

// Include database connection
include("db.php");

$errors = [];

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    // PHP Validation
    if(empty($username)) $errors[] = "Username is required";
    if(empty($email)) $errors[] = "Email is required";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid Email Format";
    if(empty($password)) $errors[] = "Password is required";

    // If no errors → Insert into DB
    if(empty($errors)){
        $query = "INSERT INTO users(username, email, password, role)
                  VALUES('$username', '$email', '$password', '$role')";

        if(mysqli_query($conn, $query)){
            header("Location: login.php?registered=1");
            exit;
        } else {
            $errors[] = "Something went wrong!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<div class="container">

    <form class="form-card" action="" method="POST" onsubmit="return validateRegister()">
        <h2>Create Account</h2>

        <!-- Error Messages -->
        <?php if(!empty($errors)): ?>
            <div class="error-box">
                <?php foreach($errors as $err) echo "<p>$err</p>"; ?>
            </div>
        <?php endif; ?>

        <label>Username</label>
        <input type="text" id="username" name="username">

        <label>Email</label>
        <input type="text" id="email" name="email">

        <label>Password</label>
        <input type="password" id="password" name="password">

        <label>Select Role</label>
        <select name="role" id="role">
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
        </select>

        <button type="submit" class="btn btn-primary">Register</button>

        <p class="bottom-text">Already have an account?
            <a href="login.php">Login here</a>
        </p>
    </form>
</div>

<script>
function validateRegister(){
    let username = document.getElementById("username").value;
    let email = document.getElementById("email").value;
    let pass = document.getElementById("password").value;

    if(username == "" || email == "" || pass == ""){
        alert("Please fill all fields.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
