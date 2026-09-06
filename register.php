<?php
require 'config.php';

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$username=$_POST['username'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$stmt=$pdo->prepare("INSERT INTO users(username,email,password_hash) VALUES(?,?,?)");

if($stmt->execute([$username,$email,$password])){
header("Location: login.php");
exit;
}else{
$error="Registration Failed";
}

}
?>

<!DOCTYPE html>

<html>
<head>
<title>Create Account</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="auth-wrapper">

<div class="auth-card">

<img src="images/logo.png" class="auth-logo">

<h2>Create Account</h2>

<?php if($error!=""){ ?>

<p style="color:red"><?= $error ?></p>
<?php } ?>

<form method="POST">

<div class="input-group">
<i class="fa fa-user"></i>
<input type="text" name="username" placeholder="Enter username" required>
</div>

<div class="input-group">
<i class="fa fa-envelope"></i>
<input type="email" name="email" placeholder="Enter email" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="Enter password" required>
</div>

<button type="submit" class="auth-btn">Register</button>

</form>

<a href="login.php" class="auth-link">
Already have account? Login
</a>

</div>

</div>

</body>
</html>
