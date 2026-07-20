<?php
session_start();
include("../auth-check.php");
include("../db.php");

$user_id = $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? 0;
if (!$user_id) {
    header("Location: ../login.php");
    exit;
}

$error = "";
$success = "";

// fetch current user
$q = mysqli_query($conn, "SELECT * FROM users WHERE id=" . (int)$user_id . " LIMIT 1");
$user = mysqli_fetch_assoc($q);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username'] ?? ''));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $password = trim(mysqli_real_escape_string($conn, $_POST['password'] ?? ''));

    if ($username === '' || $email === '') {
        $error = 'Username and email are required.';
    } else {
        // optional: check for email conflict with other users
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' AND id<>" . (int)$user_id . " LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Email is already used by another account.';
        } else {
            // keep existing password if none provided
            $pass_sql = '';
            if ($password !== '') {
                // NOTE: site currently stores plaintext passwords; preserve compatibility
                $pass_sql = ", password='" . $password . "'";
            }

            $update = "UPDATE users SET username='$username', email='$email' $pass_sql WHERE id=" . (int)$user_id;
            if (mysqli_query($conn, $update)) {
                // update session
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $email;
                // refresh local $user
                $user['username'] = $username;
                $user['email'] = $email;
                if ($password !== '') { $user['password'] = $password; }

                $success = 'Profile updated successfully.';
            } else {
                $error = 'Failed to update profile.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="/WebProject/css/style.css">
    <style> .profile-form { max-width:600px; margin:0 auto; } </style>
</head>
<body>

<div class="dashboard-container">
    <h2>Edit Profile</h2>

    <a href="dashboard.php" class="btn btn-secondary btn-back"><span class="icon">←</span> Back to Dashboard</a>

    <div class="form-card profile-form mt-16">
        <?php if ($error): ?>
            <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-box"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>

            <label>New Password <span class="small-muted">(leave blank to keep current)</span></label>
            <input type="password" name="password" placeholder="Enter new password">

            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="profile.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
