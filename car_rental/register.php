<?php
include "includes/db.php";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $q = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    mysqli_query($conn, $q);

    header("Location: login.php");
}
?>
<div class="centre-box">
<link rel="stylesheet" href="assets/css/style.css">
<div class="form-card">
<form method="POST">
   <div class="form-group">
      <lable>Name</label>
    <input name="name" placeholder="Name" required>
   </div>
   <div class="form-group">
      <lable>Email</label>
    <input name="email" type="email" placeholder="Email" required><br>
   </div>
   <div class="form-group">
      <lable>Password</label>
    <input name="password" type="password" placeholder="Password" required><br>
   </div>
   <div class="form-group">
       <button name="register">Register</button>
   </div>
</div>
</form>
</div></div>