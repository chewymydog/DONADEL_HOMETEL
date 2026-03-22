<?php
session_start();
include "../db.php";
include "../config.php";
if(!isTenant()) header("Location: login.php");

if(isset($_GET['checkout'])){
    $booking_id = intval($_GET['checkout']);
    // Update booking status
    $stmt = $conn->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND tenant_id=?");
    $stmt->execute([$booking_id,$_SESSION['tenant_id']]);

    // Update apartment availability
    $stmt2 = $conn->prepare("UPDATE apartments SET status='available' WHERE id=(SELECT apartment_id FROM bookings WHERE id=?)");
    $stmt2->execute([$booking_id]);

    echo "<p>Checked out successfully.</p>";
}
?>
<h2>Check Out</h2>
<?php
$stmt = $conn->prepare("SELECT b.id, a.name, b.booking_date, b.status FROM bookings b JOIN apartments a ON b.apartment_id=a.id WHERE b.tenant_id=? AND b.status='confirmed'");
$stmt->execute([$_SESSION['tenant_id']]);
$bookings = $stmt->fetchAll();
?>
<table border="1">
<tr><th>Apartment</th><th>Date</th><th>Status</th><th>Action</th></tr>
<?php foreach($bookings as $b): ?>
<tr>
<td><?= $b['name'] ?></td>
<td><?= $b['booking_date'] ?></td>
<td><?= $b['status'] ?></td>
<td><a href="?checkout=<?= $b['id'] ?>">Check Out</a></td>
</tr>
<?php endforeach; ?>
</table>
