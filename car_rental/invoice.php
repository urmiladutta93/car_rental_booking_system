<?php
include "includes/auth.php";
include "includes/db.php";

if (!isset($_GET['id'])) {
    die("Invalid Invoice");
}

$booking_id = (int)$_GET['id'];

$q = mysqli_query($conn, "
    SELECT b.*, c.model, c.price_per_day, u.name, u.email
    FROM bookings b
    JOIN cars c ON b.car_id = c.id
    JOIN users u ON b.user_id = u.id
    WHERE b.id = $booking_id
");

if (mysqli_num_rows($q) == 0) {
    die("Invoice not found");
}

$data = mysqli_fetch_assoc($q);

// Security: only owner or admin can view
if ($_SESSION['role'] != 'admin' && $data['user_id'] != $_SESSION['user_id']) {
    die("Access Denied");
}

// Calculate total days
$days = (strtotime($data['end_date']) - strtotime($data['start_date'])) / (60*60*24);
if ($days < 1) $days = 1;

$total = $days * $data['price_per_day'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?php echo $booking_id; ?></title>
    <style>
        body { font-family: Arial; background:#f1f5f9; }
        .invoice {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        .right { text-align: right; }
        .print-btn {
            margin: 20px auto;
            display: block;
            padding: 10px 20px;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

<div class="invoice">

    <h2>🚗 Car Rental Invoice</h2>
    <p><b>Invoice #:</b> <?php echo $booking_id; ?></p>
    <p><b>Date:</b> <?php echo date("d-m-Y"); ?></p>

    <hr>

    <h3>Customer Details</h3>
    <p>
        <?php echo htmlspecialchars($data['name']); ?><br>
        <?php echo htmlspecialchars($data['email']); ?>
    </p>

    <h3>Booking Details</h3>

    <table>
        <tr>
            <th>Car</th>
            <th>Days</th>
            <th>Price / Day</th>
            <th class="right">Total</th>
        </tr>

        <tr>
            <td><?php echo htmlspecialchars($data['model']); ?></td>
            <td><?php echo $days; ?></td>
            <td>₹<?php echo $data['price_per_day']; ?></td>
            <td class="right">₹<?php echo $total; ?></td>
        </tr>
    </table>

    <h3 style="text-align:right;">Grand Total: ₹<?php echo $total; ?></h3>

    <button class="print-btn" onclick="window.print()">🖨 Print / Save as PDF</button>

</div>

</body>
</html>
