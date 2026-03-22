<?php
session_start();
include "../db.php";
include "../config.php";
if(!isTenant()) header("Location: login.php");

// Book apartment
if(isset($_POST['book'])){
    $apartment_id = intval($_POST['apartment_id']);
    $date = sanitizeInput($_POST['booking_date']);
    $stmt = $conn->prepare("INSERT INTO bookings (tenant_id, apartment_id, booking_date) VALUES (?,?,?)");
    $stmt->execute([$_SESSION['tenant_id'],$apartment_id,$date]);

    // Update apartment status
    $stmt2 = $conn->prepare("UPDATE apartments SET status='booked' WHERE id=?");
    $stmt2->execute([$apartment_id]);
    echo "<p>Booking successful!</p>";
}

// Fetch available apartments
$apartments = $conn->query("SELECT * FROM apartments WHERE status='available'")->fetchAll();
?>
<h2>Available Apartments</h2>
<table border="1">
<tr><th>Name</th><th>Location</th><th>Price</th><th>Book</th></tr>
<?php foreach($apartments as $a): ?>
<tr>
<td><?= $a['name'] ?></td>
<td><?= $a['location'] ?></td>
<td><?= $a['price'] ?></td>
<td>
<form method="POST">
<input type="hidden" name="apartment_id" value="<?= $a['id'] ?>">
Booking Date: <input type="date" name="booking_date" required>
<input type="submit" name="book" value="Book">
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
