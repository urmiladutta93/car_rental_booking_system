<?php
include "../includes/auth.php";
include "../includes/db.php";

if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

$res = mysqli_query($conn, "
    SELECT b.*, u.name, c.model 
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN cars c ON b.car_id = c.id
");
?>

<h2>All Bookings</h2>

<a href="dashboard.php">Back to Dashboard</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>User</th>
    <th>Car</th>
    <th>From</th>
    <th>To</th>
    <th>Total</th>
    <th>Status</th>
</tr>

<?php while($b = mysqli_fetch_assoc($res)) { ?>
<tr>
    <td><?php echo $b['name']; ?></td>
    <td><?php echo $b['model']; ?></td>
    <td><?php echo $b['start_date']; ?></td>
    <td><?php echo $b['end_date']; ?></td>
    <td>₹<?php echo $b['total_price']; ?></td>
    <td><?php echo $b['status']; ?></td>
</tr>
<?php } ?>
</table>
