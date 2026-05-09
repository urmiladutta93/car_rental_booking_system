<?php
include "includes/auth.php";
include "includes/db.php";

$car_id = $_GET['car_id'];

$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id=$car_id"));

if (isset($_POST['book'])) {
    $start = $_POST['start'];
    $end = $_POST['end'];

    // Basic validation
    if (empty($start) || empty($end)) {
        echo "Please select dates.";
    } else {
        // Redirect to payment page
        header("Location: payment.php?car_id=$car_id&start=$start&end=$end");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Car</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="glass-card">
<h2 style="color:blue;">Book: <?php echo $car['model']; ?></h2>

<p>Type: <?php echo $car['type']; ?></p>
<p>Price per day: ₹<?php echo $car['price_per_day']; ?></p>

<form method="POST">
    Start Date: <input type="date" name="start" required><br><br>
    End Date: <input type="date" name="end" required><br><br>
    <button name="book">Proceed to Payment</button>
</form>

<br>
<a href="cars.php">⬅ Back to Cars</a>
</div>
</body>
</html>
