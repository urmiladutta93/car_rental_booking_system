<?php
include "../includes/auth.php";
include "../includes/db.php";

if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

if (isset($_POST['add'])) {
    $model = $_POST['model'];
    $type = $_POST['type'];
    $price = $_POST['price'];

    $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/".$img);

    mysqli_query($conn, "INSERT INTO cars (model, type, price_per_day, image) 
                          VALUES ('$model', '$type', '$price', '$img')");

    echo "Car Added!";
}
?>

<h2>Add Car</h2>

<div class="form-card">
    <h2>Add New Car</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Car Model</label>
            <input name="model" required>
        </div>

        <div class="form-group">
            <label>Car Type</label>
            <input name="type" required>
        </div>

        <div class="form-group">
            <label>Price Per Day</label>
            <input name="price" type="number" required>
        </div>

        <div class="form-group">
            <label>Car Image</label>
            <input type="file" name="image" required>
        </div>

        <div class="form-group">
            <button name="add">Add Car</button>
        </div>

    </form>
</div>


<a href="dashboard.php">Back</a>
