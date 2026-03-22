<?php
session_start();
include "../db.php";
include "../config.php";
if(!isAdmin()) header("Location: login.php");

// Add Apartment
if(isset($_POST['add'])){
    $name = sanitizeInput($_POST['name']);
    $price = floatval($_POST['price']);
    $stmt = $conn->prepare("INSERT INTO apartments (name, price) VALUES (?,?)");
    $stmt->execute([$name,$price]);
}

// Delete Apartment
if(isset($_GET['delete'])){
    $stmt = $conn->prepare("DELETE FROM apartments WHERE id=?");
    $stmt->execute([intval($_GET['delete'])]);
}

// Fetch all apartments
$apartments = $conn->query("SELECT * FROM apartments")->fetchAll();
?>
<h2>Manage Apartments</h2>
<form method="POST">
Name: <input type="text" name="name" required>
Location: <input type="text" name="location" required>
Price: <input type="number" name="price" step="0.01" required>
<input type="submit" name="add" value="Add Apartment">
</form>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Location</th><th>Price</th><th>Status</th><th>Action</th></tr>
<?php foreach($apartments as $a): ?>
<tr>
<td><?= $a['id'] ?></td>
<td><?= $a['name'] ?></td>
<td><?= $a['price'] ?></td>
<td><?= $a['status'] ?></td>
<td><a href="?delete=<?= $a['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
</tr>
<?php endforeach; ?>
</table>
