<?php
session_start();
include "../db.php";
include "../config.php";
if(!isAdmin()) header("Location: login.php");

$totalBookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalTenants = $conn->query("SELECT COUNT(*) FROM tenants")->fetchColumn();
$totalApartments = $conn->query("SELECT COUNT(*) FROM apartments")->fetchColumn();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a href="dashboard.php" class="logo">DONADEL HOMETEL</a>

        <ul class="nav-links">
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="#reviews">Reviews</a></li>
            <li><a href="#">About</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
        <button class="nav-toggle">&#9776;</button>
    </div>
</nav>

<h2>Admin Dashboard</h2>
<p>Total Bookings: <?= $totalBookings ?></p>
<p>Total Tenants: <?= $totalTenants ?></p>
<p>Total Apartments: <?= $totalApartments ?></p>

</body>
</html>

