<?php
session_start();
require 'config.php';

$error = "";

if(isset($_SESSION['user'])){
header("Location: dashboard.php");
exit;
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email = trim($_POST['email']);
$password = trim($_POST['password']);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user){
if(password_verify($password,$user['password_hash'])){
$_SESSION['user']=$user;

if($user['is_admin']==1){
header("Location: admin_dashboard.php");
}else{
header("Location: dashboard.php");
}
exit;
}else{
$error="Wrong Password";
}
}else{
$error="Email not found";
}

}
?>

<!DOCTYPE html>

<html>
<head>
<title>Complaint Portal Login</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="auth-wrapper">

<div class="auth-card">

<img src="images/logo.png" class="auth-logo">

<h2>Complaint Portal Login</h2>

<?php if($error!=""){ ?>

<p style="color:red"><?= $error ?></p>
<?php } ?>

<form method="POST">

<div class="input-group">
<i class="fa fa-envelope"></i>
<input type="email" name="email" placeholder="Enter email" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Enter password" required>
</div>

<button type="submit" class="auth-btn">Login</button>

</form>

<a href="register.php" class="auth-link">Create Account</a>

</div>

</div>

</body>
</html>
