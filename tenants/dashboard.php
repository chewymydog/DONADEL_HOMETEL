<?php
session_start();
include "../db.php"; 
include "../config.php";

if(!isTenant()) header("Location: dashboard.php");

/* FETCH ROOMS */
$stmt = $conn->prepare("SELECT * FROM apartments WHERE status='available'");
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* FETCH REVIEWS */
$stmt2 = $conn->prepare("
    SELECT reviews.*, tenants.fullname
    FROM reviews
    JOIN tenants ON reviews.tenant_id = tenants.id
    ORDER BY reviews.created_at DESC
");
$stmt2->execute();
$reviews = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home | DONADEL HOMETEL</title>
<link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<!-- NAVBAR -->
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

<!-- HERO -->
<section class="hero">
    <div class="hero-content container">
        <p class="hero-tag">FIND YOUR PERFECT STAY</p>
        <h1>Experience Modern Comfort Living</h1>
        <a href="#rooms" class="btn-primary">View Roons</a>
    </div>
</section>

<!-- ROOMS -->
<section id="rooms" class="section">
    <div class="container">
        <h2 class="section-title">Available Rooms</h2>
        <p class="section-description">Choose from our modern rooms</p>

        <div class="grid rooms-grid">
            <?php foreach($rooms as $room) { ?>
            <div class="card">
                <img src="../uploads/<?php echo htmlspecialchars($room['image']); ?>">
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                    <p class="price">₱<?php echo number_format($room['price']); ?>/month</p>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- REVIEWS -->
<section id="reviews" class="section section-light">
    <div class="container">
        <h2 class="section-title">Reviews</h2>


        <div class="grid reviews-grid">
            <?php foreach($reviews as $review) { ?>
            <div class="review-card">
                <p class="comment">"<?php echo htmlspecialchars($review['comment']); ?>"</p>
                <div class="review-meta">
                    <span>- <?php echo htmlspecialchars($review['fullname']); ?></span>
                    <span>
                        <?php 
                        echo str_repeat("★", $review['rating']) . 
                             str_repeat("☆", 5 - $review['rating']); 
                        ?>
                    </span>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- JS -->
<script>
const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

navToggle.addEventListener('click', () => {
    navLinks.classList.toggle('active');
});
</script>

<footer class="footer">
    <div class="footer-inner">

        <div class="footer-left">
            <strong>DONADEL HOMETEL</strong>
            <span>© <?php echo date("Y"); ?> All rights reserved</span>
        </div>

        <div class="footer-right">
            <a href="#">Contact</a>
            <a href="#">About</a>
            <a href="#">Privacy</a>
        </div>

    </div>
</footer>

</body>
</html>