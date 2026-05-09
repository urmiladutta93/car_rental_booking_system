<?php
include "../includes/auth.php";
include "../includes/db.php";

if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

$cars = mysqli_query($conn, "SELECT * FROM cars");

include "../partials/header.php";
?>

<div class="admin-layout">

    <div class="sidebar">
        <h3>🛠 Admin Panel</h3>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="add_car.php">➕ Add Car</a>
        <a href="manage_cars.php">🚗 Manage Cars</a>
        <a href="bookings.php">📋 Bookings</a>
        <a href="../index.php">🏠 Main Site</a>
    </div>

    <div class="admin-content">
        <h2>Manage Cars</h2>

        <table>
            <tr>
                <th>Image</th>
                <th>Model</th>
                <th>Type</th>
                <th>Price / day</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php while($car = mysqli_fetch_assoc($cars)) { ?>
            <tr>
                <td>
                    <img src="../assets/images/<?php echo $car['image']; ?>" width="80">
                </td>
                <td><?php echo $car['model']; ?></td>
                <td><?php echo $car['type']; ?></td>
                <td>₹<?php echo $car['price_per_day']; ?></td>
                <td><?php echo $car['status']; ?></td>
                <td>
                    <a href="edit_car.php?id=<?php echo $car['id']; ?>">✏️ Edit</a> |
                    <a href="delete_car.php?id=<?php echo $car['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this car?')">
                       🗑 Delete
                    </a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

<?php include "../partials/footer.php"; ?>
