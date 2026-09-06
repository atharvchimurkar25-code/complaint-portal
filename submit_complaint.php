<?php
session_start();
require 'config.php';

/* USER LOGIN CHECK */
if(!isset($_SESSION['user'])){
header("Location: login.php");
exit;
}

$name  = $_SESSION['user']['username'];
$email = $_SESSION['user']['email'];

$error="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

$fileName = "";

/* FILE UPLOAD */
if(!empty($_FILES['file']['name'])){

$allowed = ['jpg','jpeg','png','gif','mp4','avi','mov'];
$fileExt = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

if(in_array($fileExt,$allowed)){

    $originalName = $_FILES['file']['name'];
    $tmpName = $_FILES['file']['tmp_name'];

    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // SAFE NAME
    $fileName = time().'_'.rand(1000,9999).'.'.$ext;

    // 🔥 FINAL FIX
    $uploadPath = __DIR__ . "/uploads/" . $fileName;

    move_uploaded_file($tmpName, $uploadPath);

}else{
    $error="Only image/video files allowed";
}
}

}

if(empty($subject) || empty($message)){
$error="All fields are required";
}

if($error==""){

$stmt = $pdo->prepare("
INSERT INTO complaints (user_id,subject,message,file,status,created_at)
VALUES (?,?,?,?,?,NOW())
");

$stmt->execute([
$_SESSION['user']['id'],
$subject,
$message,
$fileName,
"Open"
]);

header("Location: my_complaints.php");
exit;

}

include "includes/header.php";
?>

<div class="container mt-4">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow p-4">

<h3 class="mb-4 text-center">Submit a New Complaint</h3>

<?php if($error!=""){ ?>
<div class="alert alert-danger">
<?= $error ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<!-- NAME -->
<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" class="form-control"
value="<?= htmlspecialchars($name) ?>" readonly>
</div>

<!-- EMAIL -->
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" class="form-control"
value="<?= htmlspecialchars($email) ?>" readonly>
</div>

<!-- SUBJECT -->
<div class="mb-3">
<label class="form-label">Subject</label>
<input type="text" name="subject" class="form-control" required>
</div>

<!-- MESSAGE -->
<div class="mb-3">
<label class="form-label">Message</label>
<textarea name="message" class="form-control" rows="5" required></textarea>
</div>

<!-- FILE UPLOAD -->
<div class="mb-3">
<label class="form-label">Upload Image / Video</label>
<input type="file" name="file" class="form-control">
</div>

<button type="submit" class="btn btn-primary w-100">
Submit Complaint
</button>

</form>

</div>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>