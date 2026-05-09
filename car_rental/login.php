<?php
session_start();
include "includes/db.php";

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($res) == 1) {
        $user = mysqli_fetch_assoc($res);

      if (password_verify($password, $user['password'])) { // (plain text, as per your project)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Car Rental</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<script>
function validateLogin() {
    let email = document.querySelector("input[name=email]").value;
    let pass = document.querySelector("input[name=password]").value;

    if (email === "" || pass === "") {
        alert("Please fill all fields");
        return false;
    }
    return true;
}
</script>

<body style="text-align:center;">
<div class="glass-card">
<div class="form-card" >
    <h2>Login</h2>

    <?php if ($error != "") { ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php } ?>
    <form onsubmit="return validateLogin()" && method="POST">

 	<br>
        <div class="form-group">
            <label>Email</label>
             <input type="email" name="email" required>
        </div>
	
        <div class="form-group">
            <label>Password</label>
              <input type="password" name="password" required>
        </div>
	<br>
        <div class="form-group">
            <button name="login">Login</button>
        </div>

    </form>
    <br><br><br><br>
    <h3><p style="text-align:center;">
     Don't have an account? <a href="register.php">Register</a>
    </h3></p>
</div>
</div>
</body>
</html>

