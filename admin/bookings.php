<?php
session_start();
include "../db.php";
include "../config.php";
if(!isAdmin()) header("Location: login.php");

if(isset($_POST['update_status'])){
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->execute([sanitizeInput($_POST['status']), intval($_POST['booking_id'])]);
}

$bookings = $conn->query("SELECT b.id, t.username, a.name AS apartment_name, b.booking_date, b.status
                          FROM bookings b
                          JOIN tenants t ON b.tenant_id=t.id
                          JOIN apartments a ON b.apartment_id=a.id")->fetchAll();
?>
<h2>Manage Bookings</h2>
<table border="1">
<tr><th>ID</th><th>Tenant</th><th>Apartment</th><th>Date</th><th>Status</th><th>Action</th></tr>
<?php foreach($bookings as $b): ?>
<tr>
<td><?= $b['id'] ?></td>
<td><?= $b['username'] ?></td>
<td><?= $b['apartment_name'] ?></td>
<td><?= $b['booking_date'] ?></td>
<td><?= $b['status'] ?></td>
<td>
<form method="POST">
<input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
<select name="status">
<option value="pending" <?= $b['status']=='pending'?'selected':'' ?>>Pending</option>
<option value="confirmed" <?= $b['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
<option value="cancelled" <?= $b['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
</select>
<input type="submit" name="update_status" value="Update">
</form>
</td>
</tr>
<?php endforeach; ?>
</table>
