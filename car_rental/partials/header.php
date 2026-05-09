<!DOCTYPE html>
<html>
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark");

    if (document.body.classList.contains("dark")) {
        localStorage.setItem("darkmode", "on");
    } else {
        localStorage.setItem("darkmode", "off");
    }
}

window.onload = function() {
    if (localStorage.getItem("darkmode") === "on") {
        document.body.classList.add("dark");
    }
}
</script>

<head>
    <title>Car Rental System</title>
    <link rel="stylesheet" href="/car_rental/assets/css/style.css">
</head>
<body>

<div class="navbar">
    <h1 style="color: #0000FF;"><div font><b><bold> Car Rental System</bold></b></div></h1>
    <div>
        <a href="/car_rental/dashboard.php">Dashboard</a>
        <a href="/car_rental/cars.php">Cars</a>
       
        <a href="/car_rental/logout.php">Logout</a>
	<button onclick="toggleDarkMode()" style="margin-left:15px;">🌙</button>

    </div>
</div>

<div class="container">
