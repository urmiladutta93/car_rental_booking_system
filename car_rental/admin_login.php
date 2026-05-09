<?php
session_start();
include "includes/db.php";

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='admin'");

    if (mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);

        if ($user['password'] == $password) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'admin';

            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<center>
<div class="glass-card">
<div class="form-card">
    <h2>Admin Login</h2>

    <?php if ($error != "") { ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
	<br>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
	<br><br>
        <div class="form-group">
            <button name="login">Login as Admin</button>
        </div>

    </form>
</div></div>
</center>
</body>
</html>
