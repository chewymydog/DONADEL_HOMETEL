<?php
session_start();
include "../db.php";
include "../config.php";

if(isset($_POST['login'])){

    $emailInput = sanitizeInput($_POST['email']);
    $password   = $_POST['password'];

    
    $stmt = $conn->prepare("SELECT * FROM tenants");
    $stmt->execute();
    $tenants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $found = false;

    foreach($tenants as $tenant){
        $decryptedEmail = decryptData($tenant['email']);

        if($emailInput === $decryptedEmail && password_verify($password, $tenant['password'])){
            $_SESSION['tenant_id'] = $tenant['id'];
            $found = true;
            header("Location: dashboard.php");
            exit();
        }
    }

    if(!$found){
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Login - DONADEL HOMETEL</title>
    <link rel="stylesheet" href="css/tenants_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class ="container">
        <div class ="info-panel">
            <h1>DONADEL HOMETEL</h1>
            <p>Welcome back!</p>
        </div>

        <div class="form-panel">
            <form method="POST" id="login-form">
                <h1 style="text-align:center; margin-bottom: 20px;">Login</h1>

                <input type="text" class="form-control" name="email" placeholder="Email" required>
                <input type="password" class="form-control" name="password" placeholder="Password" required>

                <input type="submit" class="btn" name="login" value="Login">

                <p style="margin-top: 10px; text-align: center; font-size: 14px;">
                Don't have an account? <a href="register.php" style="color: #2c67f2; text-decoration: underline;">Sign up here</a>
                </p>

      
                <?php if(isset($error)) echo "<p style='color:red; text-align:center; margin-top:10px;'>$error</p>"; ?>
            </form>
        </div>
    </div>
    
</body>
</html>