<?php
session_start();
include "../db.php";
include "../config.php";
if(!isTenant()) header("Location: login.php");

// Fetch tenant info
$stmt = $conn->prepare("SELECT * FROM tenants WHERE id=?");
$stmt->execute([$_SESSION['tenant_id']]);
$tenant = $stmt->fetch();

// Fetch bookings
$bookings = $conn->prepare("SELECT b.id, a.name, b.booking_date, b.status 
                            FROM bookings b
                            JOIN apartments a ON b.apartment_id=a.id
                            WHERE b.tenant_id=?");
$bookings->execute([$_SESSION['tenant_id']]);
$bookings = $bookings->fetchAll();
?>
<h2>My Account</h2>
<p>Full Name: <?= $tenant['fullname'] ?></p>
<p>Username: <?= $tenant['username'] ?></p>
<p>Email: <?= $tenant['email'] ?></p>

<h3>My Bookings</h3>
<table border="1">
<tr><th>Apartment</th><th>Date</th><th>Status</th></tr>
<?php foreach($bookings as $b): ?>
<tr>
<td><?= $b['name'] ?></td>
<td><?= $b['booking_date'] ?></td>
<td><?= $b['status'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<h3>Leave a Review</h3>
<?php
// Fetch apartments tenant has booked AND checked out (status='cancelled' after checkout)
$stmt = $conn->prepare("SELECT a.id, a.name 
                        FROM bookings b
                        JOIN apartments a ON b.apartment_id=a.id
                        WHERE b.tenant_id=? AND b.status='cancelled'");
$stmt->execute([$_SESSION['tenant_id']]);
$completed_apartments = $stmt->fetchAll();

// Show review form only if there are completed bookings
if(count($completed_apartments) > 0){

    // Submit review
    if(isset($_POST['review'])){
        $apartment_id = intval($_POST['apartment_id']);
        $rating = intval($_POST['rating']);
        $comment = sanitizeInput($_POST['comment']);

        // Check if already reviewed
        $check = $conn->prepare("SELECT * FROM reviews WHERE tenant_id=? AND apartment_id=?");
        $check->execute([$_SESSION['tenant_id'],$apartment_id]);
        if($check->rowCount()==0){
            $stmt = $conn->prepare("INSERT INTO reviews (tenant_id, apartment_id, rating, comment) VALUES (?,?,?,?)");
            $stmt->execute([$_SESSION['tenant_id'],$apartment_id,$rating,$comment]);
            echo "<p>Review submitted successfully!</p>";
        } else {
            echo "<p>You have already reviewed this apartment.</p>";
        }
    }

    // Review form
    ?>
    <form method="POST">
    <select name="apartment_id" required>
        <option value="">Select Apartment</option>
        <?php foreach($completed_apartments as $ap): ?>
        <option value="<?= $ap['id'] ?>"><?= $ap['name'] ?></option>
        <?php endforeach; ?>
    </select>
    Rating: 
    <select name="rating" required>
        <?php for($i=1;$i<=5;$i++): ?>
        <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
    </select>
    Comment: <input type="text" name="comment" required>
    <input type="submit" name="review" value="Submit Review">
    </form>
    <?php
} else {
    echo "<p>You can leave a review after you have checked out.</p>";
}
?>

