<?php
include "includes/auth.php";
include "includes/db.php";

$user_id = $_SESSION['user_id'];

$res = mysqli_query($conn, "
    SELECT b.*, c.model 
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    WHERE b.user_id = $user_id
    ORDER BY b.id DESC
");

include "partials/header.php";
?>

<h2>My Bookings</h2>

<table>
    <tr>
        <th>#</th>
        <th>Car</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

<?php $i=1; while($row = mysqli_fetch_assoc($res)) { ?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row['model']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['end_date']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="cancel.php?id=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure you want to cancel this booking?');">
   <button class="btn-cancel">Cancel Booking</button>
</a>

        <a href="invoice.php?id=<?php echo $row['id']; ?>" target="_blank">
            <button>🧾 Invoice</button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

<?php if (mysqli_num_rows($res) == 0) { ?>
    <p>You have no bookings yet.</p>
<?php } ?>

<?php include "partials/footer.php"; ?>
