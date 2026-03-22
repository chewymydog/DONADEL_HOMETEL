<?php
session_start();
include "../db.php";
include "../config.php";

$error = "";


if(isset($_POST['register'])){

    $fullname = sanitizeInput($_POST['fullname']);
    $username = sanitizeInput($_POST['username']);
    $email    = sanitizeInput($_POST['email']);
    $phone    = sanitizeInput($_POST['phone']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    
    if($password !== $confirm){
        $error = "Passwords do not match!";
    } else {

       
        $encFullname = encryptData($fullname);
        $encUsername = encryptData($username);
        $encEmail    = encryptData($email);
        $encPhone    = encryptData($phone);

      
        $stmt = $conn->prepare("SELECT * FROM tenants WHERE username = ? OR email = ?");
        $stmt->execute([$encUsername, $encEmail]);

        if($stmt->rowCount() > 0){
            $error = "Username or Email already exists!";
        } else {
           
            $hash = password_hash($password, PASSWORD_DEFAULT);

           
            $stmt = $conn->prepare("INSERT INTO tenants (fullname, username, email, phone, password) VALUES (?,?,?,?,?)");
            $stmt->execute([$encFullname, $encUsername, $encEmail, $encPhone, $hash]);

            header("Location: login.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Registration - DONADEL HOMETEL</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
<div class="container">

    
    <div class="info">
        <h1>DONADEL HOMETEL</h1>
        <p>Sign up to create your account!</p>
        <?php if($error != ""): ?>
            <p style="color: #ffdddd; margin-top: 10px; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>
    </div>

    
    <div class="form-panel">
        <form method="POST">
            <input type="text" class="form-control" name="fullname" placeholder="Fullname" required>
            <input type="text" class="form-control" name="username" placeholder="Username" required>
            <input type="text" class="form-control" name="email" placeholder="Email" required>
            <input type="text" class="form-control" name="phone" placeholder="Phone" required>
            <input type="password" class="form-control" name="password" placeholder="Password" required>
            <input type="password" class="form-control" name="confirm" placeholder="Confirm Password" required>
            <input type="submit" class="btn" name="register" value="Register">

            <p style="margin-top: 10px; text-align: center; font-size: 14px;">
                Have an account? <a href="login.php" style="color: #2c67f2; text-decoration: underline;">Login here</a>
            </p>
        </form>
    </div>

</div>
</body>
</html>