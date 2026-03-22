<?php
include "../db.php";
include "../config.php"; // make sure encryptData() exists

$email = "donadel2027@gmail,com";
$password = "Donadel!2027";

// Encrypt the email
$encryptedEmail = encryptData($email);

// Hash the password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Use PDO style: prepare + execute with array
$stmt = $conn->prepare("INSERT INTO admins(email,password) VALUES(?,?)");
$stmt->execute([$encryptedEmail, $hashed]);

echo "Admin account created!";
?>