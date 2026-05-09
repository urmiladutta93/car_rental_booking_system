<?php
include "includes/auth.php";
include "includes/db.php";

if (!isset($_GET['id'])) {
    header("Location: my_bookings.php");
    exit();
}

$booking_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Make sure this booking belongs to this user
$check = mysqli_query($conn, "SELECT * FROM bookings WHERE id = $booking_id AND user_id = $user_id");

if (mysqli_num_rows($check) == 0) {
    die("Unauthorized access");
}

// Cancel booking (either delete or mark cancelled)

// OPTION 1: Delete booking
mysqli_query($conn, "DELETE FROM bookings WHERE id = $booking_id");

// OPTION 2 (better): Mark as cancelled
// mysqli_query($conn, "UPDATE bookings SET status='cancelled' WHERE id = $booking_id");

header("Location: my_bookings.php?cancelled=1");
exit();
