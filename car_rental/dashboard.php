<?php
include "includes/auth.php";
include "includes/db.php";

// Fetch user info
$user_id = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($res);

include "partials/header.php";
?>
<div style="
    background: rgba(255,255,255,0.85);
    padding: 40px;
    border-radius: 20px;
    max-width: 800px;
    margin: 80px auto;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
">


<h2>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h2>
<p>What would you like to do today?</p>
<br><br>
<div class="car-grid">

    <div class="car-card">
        <h3>🚗 Browse Cars</h3>
        <p>View and search available cars</p>
        <a href="cars.php"><button>Browse</button></a>
    </div>
	
    <div class="car-card">
        <h3>📦 My Bookings</h3>
        <p>View your booking history</p>
        <a href="my_bookings.php"><button>Open</button></a>
    </div>
    
    <div class="car-card ">
   <h3>❌ Cancel Booking</h3>
   <p>Cancel your existing bookings</p>
   <a href="my_bookings.php"><button style="background-color: red;">Open</button></a>
</div>


    </div>

</div>
</div>
<?php include "partials/footer.php"; ?>
