<?php
session_start();
include "../db.php";
include "../config.php";

if(isset($_POST['login'])){
    
    $username = sanitizeInput($_POST['username']); 
    $password = sanitizeInput($_POST['password']); 

    
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin && password_verify($password, $admin['password'])){
        session_regenerate_id(true); 
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | DONADEL HOMETEL</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

  
  <div class="info-panel">
    <h1>DONADEL HOMETEL</h1>
    <p>Welcome back, admin!</p>
  </div>

  
  <div class="form-panel">
    <form method="POST" id="login-form">
      <h1 style="text-align:center; margin-bottom: 20px;">Login</h1>

      <input type="text" class="form-control" name="username" placeholder="Username" required>
      <input type="password" class="form-control" name="password" placeholder="Password" required>

      <input type="submit" class="btn" name="login" value="Login">

      
      <?php if(isset($error)) echo "<p style='color:red; text-align:center; margin-top:10px;'>$error</p>"; ?>
    </form>
  </div>

</div>


</body>
</html>