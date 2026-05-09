<?php
include "../includes/auth.php";
include "../includes/db.php";

if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

$id = $_GET['id'];

$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE id=$id"));

if (isset($_POST['update'])) {
    $model = $_POST['model'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        UPDATE cars SET 
        model='$model',
        type='$type',
        price_per_day='$price',
        status='$status'
        WHERE id=$id
    ");

    header("Location: manage_cars.php");
    exit();
}

include "../partials/header.php";
?>

<div class="admin-layout">

    <div class="sidebar">
        <h3>🛠 Admin Panel</h3>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="manage_cars.php">🚗 Manage Cars</a>
    </div>

    <div class="admin-content">
        <h2>Edit Car</h2>

      <div class="form-card">
    <h2>Edit Car</h2>

    <form method="POST">

        <div class="form-group">
            <label>Car Model</label>
            <input name="model" value="<?php echo $car['model']; ?>" required>
        </div>

        <div class="form-group">
            <label>Car Type</label>
            <input name="type" value="<?php echo $car['type']; ?>" required>
        </div>

        <div class="form-group">
            <label>Price Per Day</label>
            <input name="price" value="<?php echo $car['price_per_day']; ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="available" <?php if($car['status']=="available") echo "selected"; ?>>Available</option>
                <option value="unavailable" <?php if($car['status']=="unavailable") echo "selected"; ?>>Unavailable</option>
            </select>
        </div>

        <div class="form-group">
            <button name="update">Update Car</button>
        </div>

    </form>
</div>

    </div>

</div>

<?php include "../partials/footer.php"; ?>
