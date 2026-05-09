<?php
include "includes/auth.php";
include "includes/db.php";

$where = "WHERE status='available'";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND model LIKE '%$search%'";
}

if (isset($_GET['type']) && $_GET['type'] != "") {
    $type = mysqli_real_escape_string($conn, $_GET['type']);
    $where .= " AND type='$type'";
}

if (isset($_GET['max_price']) && $_GET['max_price'] != "") {
    $price = (int)$_GET['max_price'];
    $where .= " AND price_per_day <= $price";
}

$res = mysqli_query($conn, "SELECT * FROM cars $where");

include "partials/header.php";
?>

<h2>Available Cars</h2>

<!-- 🔍 FILTER BAR -->
<div class="form-card" style="max-width:100%; margin-bottom:20px;">
    <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap;">

        <input type="text" name="search" placeholder="Search model..."
               value="<?php echo $_GET['search'] ?? ''; ?>">

        <input type="text" name="type" placeholder="Type (SUV, Sedan...)"
               value="<?php echo $_GET['type'] ?? ''; ?>">

        <input type="number" name="max_price" placeholder="Max price"
               value="<?php echo $_GET['max_price'] ?? ''; ?>">

        <button>Search</button>
        <a href="cars.php"><button type="button">Clear</button></a>

    </form>
</div>

<div class="car-grid">
<?php while($car = mysqli_fetch_assoc($res)) { ?>
    <div class="car-card">
        <img src="assets/images/<?php echo $car['image']; ?>" alt="Car">
        <h3><?php echo $car['model']; ?></h3>
        <p>Type: <?php echo $car['type']; ?></p>
        <p><b>₹<?php echo $car['price_per_day']; ?> / day</b></p>
        <br>
        <a href="book.php?car_id=<?php echo $car['id']; ?>">
            <button>Book Now</button>
        </a>
    </div>
<?php } ?>
</div>

<?php if (mysqli_num_rows($res) == 0) { ?>
    <p>No cars found matching your search.</p>
<?php } ?>

<?php include "partials/footer.php"; ?>
