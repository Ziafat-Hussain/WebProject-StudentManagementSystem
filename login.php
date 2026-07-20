<?php
session_start();
ob_start();

include("db.php");

$error = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){
        $error = "All fields are required.";
    } else {

        $query = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) === 1){

            $user = mysqli_fetch_assoc($result);

            // -----------------------------
            // FIXED SESSION VARIABLES
            // -----------------------------
            $_SESSION['user'] = $user;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];  
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            // -----------------------------
            // REDIRECT BASED ON ROLE
            // -----------------------------
            if($user['role'] == "admin"){
                header("Location: admin/dashboard.php");
            }
            elseif($user['role'] == "teacher"){
                header("Location: teacher/dashboard.php");
            }
            else {
                header("Location: student/dashboard.php");
            }
            exit();
        }
        else {
            $error = "Incorrect email or password.";
        }
    }
}

ob_end_flush();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <form class="form-card" method="POST">

        <h2>Login</h2>

        <?php if($error != ""): ?>
            <div class="error-box"><?= $error ?></div>
        <?php endif; ?>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>

        <div class="field-row">
            <button type="submit" class="btn btn-primary">Login</button>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='register.php'">Create Account</button>
        </div>

        <div class="mt-8 text-center">
            <button type="button" class="btn btn-ghost btn-icon" onclick="alert('Social login not configured')">
                <!-- Simple icon placeholder -->
                <span style="display:inline-block;width:18px;height:18px;border-radius:4px;background:linear-gradient(90deg,#ea4335,#4285f4);color:white;font-weight:700;display:flex;align-items:center;justify-content:center;">G</span>
                <span>Login with Google</span>
            </button>
        </div>

        <p class="bottom-text">
            Don't have an account? <a href="register.php">Register now</a>
        </p>
    </form>
</div>

</body>
</html>
