<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Car Rental System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div style="
    background: rgba(255,255,255,0.85);
    padding: 40px;
    border-radius: 20px;
    max-width: 900px;
    margin: 80px auto;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
">


<div class="form-card" style="text-align:center; margin-top:100px;">
    <h1><strong> Car Rental System</strong></h1>
    <p><emp>Select how you want to continue</emp></p>

    <br><br>

    <a href="login.php">
        <button style="margin-bottom:10px;">👤 User Login</button>
    </a>

    <br><br>

    <a href="admin_login.php">
        <button style="background:#111827;">🛠 Admin Login</button>
    </a>

</div>
</div>
</body>
</html>
