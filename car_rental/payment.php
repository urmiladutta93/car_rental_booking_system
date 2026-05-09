<?php
include "includes/auth.php";
include "includes/db.php";

$car_id = $_GET['car_id'];
$start = $_GET['start'];
$end = $_GET['end'];

$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id=$car_id"));

$days = (strtotime($end) - strtotime($start)) / (60*60*24);
if ($days <= 0) $days = 1;
$total = $days * $car['price_per_day'];

if (isset($_POST['pay'])) {

    // Final availability check
    $check = mysqli_query($conn, "
        SELECT * FROM bookings 
        WHERE car_id=$car_id 
        AND (start_date <= '$end' AND end_date >= '$start')
    ");

    if (mysqli_num_rows($check) > 0) {
        die("Car already booked!");
    }

    mysqli_query($conn, "INSERT INTO bookings (user_id, car_id, start_date, end_date, total_price)
        VALUES ({$_SESSION['user_id']}, $car_id, '$start', '$end', $total)");

    header("Location: my_bookings.php");
}
?>

<h2>Payment Page</h2>

<p>Car: <b><?php echo $car['model']; ?></b></p>
<p>From: <?php echo $start; ?></p>
<p>To: <?php echo $end; ?></p>
<p>Total: <b>₹<?php echo $total; ?></b></p>

<form method="POST">
    <h3>Enter Fake Card Details</h3>
    <input placeholder="Card Number" required><br><br>
    <input placeholder="Expiry" required><br><br>
    <input placeholder="CVV" required><br><br>

    <button name="pay">Pay Now</button>
</form>
