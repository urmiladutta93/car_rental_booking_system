<?php
include "../includes/auth.php";
include "../includes/db.php";

// Only admin can delete
if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

// Check if id exists
if (!isset($_GET['id'])) {
    die("No car selected");
}

$id = $_GET['id'];

// First get image name
$res = mysqli_query($conn, "SELECT image FROM cars WHERE id = $id");
$car = mysqli_fetch_assoc($res);

// Delete image file if exists
if ($car && !empty($car['image'])) {
    $imgPath = "../assets/images/" . $car['image'];
    if (file_exists($imgPath)) {
        unlink($imgPath);
    }
}

// Delete car from database
mysqli_query($conn, "DELETE FROM cars WHERE id = $id");

// Redirect back to dashboard (or car list page)
header("Location: dashboard.php");
exit();
?>
