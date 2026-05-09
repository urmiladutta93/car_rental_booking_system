<?php
include "../includes/auth.php";
include "../includes/db.php";

if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

include "../partials/header.php";
?>

<div class="admin-layout">

    <div class="sidebar">
        <h3>🛠 Admin Panel</h3>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="manage_cars.php">🚗 Manage Cars</a>
        <a href="add_car.php">➕ Add Car</a>
        <a href="bookings.php">📋 All Bookings</a>
        <a href="../dashboard.php">👤 User View</a>
    </div>

    <div class="admin-content">

        <h2>Admin Dashboard</h2>

        <?php
        $totalCars = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM cars"))[0];
        $totalBookings = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bookings"))[0];
        $totalUsers = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
        ?>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Cars</p>
                <h2><?php echo $totalCars; ?></h2>
            </div>

            <div class="stat-card">
                <p>Total Bookings</p>
                <h2><?php echo $totalBookings; ?></h2>
            </div>

            <div class="stat-card">
                <p>Total Users</p>
                <h2><?php echo $totalUsers; ?></h2>
            </div>
        </div>

    </div>

</div>

<?php include "../partials/footer.php"; ?>
