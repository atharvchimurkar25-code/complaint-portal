<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Complaint Portal</title>


<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">
<div class="container">

<a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
<img src="images/logo.png" style="height:40px;margin-right:10px;border-radius:6px;">
Complaint Portal

</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
<span class="navbar-toggler-icon"></span>
</button>

<?php if(isset($_SESSION['user'])){ ?>

<div class="collapse navbar-collapse justify-content-end" id="navMenu">

<ul class="navbar-nav align-items-center gap-3">

<li class="nav-item">
<?php if($_SESSION['user']['is_admin']==1){ ?>
<a href="admin_dashboard.php" class="glow-btn dashboard">
<i class="fa fa-chart-line"></i> All complaints
</a>
<?php } else { ?>
<a href="dashboard.php" class="glow-btn dashboard">
<i class="fa fa-chart-line"></i> Dashboard
</a>
<?php } ?>
</li>

<li class="nav-item">
<a href="submit_complaint.php" class="glow-btn primary">
<i class="fa fa-plus"></i> Submit
</a>
</li>

<li class="nav-item">
<a href="my_complaints.php" class="glow-btn info">
<i class="fa fa-list"></i> My Complaints
</a>
</li>

<li class="nav-item">
<a href="logout.php" class="glow-btn logout">
<i class="fa fa-sign-out-alt"></i> Logout
</a>
</li>

</ul>

</div>

<?php } ?>

</div>
</nav>