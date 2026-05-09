<?php
$conn = mysqli_connect("localhost", "root", "", "car_rental");

if (!$conn) {
    die("DB Connection Failed: " . mysqli_connect_error());
}
?>
