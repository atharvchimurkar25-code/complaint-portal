<?php
session_start();   // IMPORTANT
require 'config.php';

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit;
}

$stmt=$pdo->prepare("SELECT * FROM complaints WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$complaints=$stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<div class="container mt-4">

<h3 class="mb-4 text-center">My Complaints</h3>

<table class="table table-hover table-bordered">

<thead class="table-dark">
<tr>
<th>ID</th>
<th>Subject</th>
<th>Message</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($complaints as $c){ ?>

<tr>

<td><?= $c['id'] ?></td>

<td><?= htmlspecialchars($c['subject']) ?></td>

<td><?= htmlspecialchars($c['message']) ?></td>

<td>

<?php if($c['status']=='Open'){ ?>
<span class="badge bg-warning">Open</span>

<?php } elseif($c['status']=='In Progress'){ ?>
<span class="badge bg-primary">In Progress</span>

<?php } else { ?>
<span class="badge bg-success">Closed</span>
<?php } ?>

</td>

<td><?= date('d M Y', strtotime($c['created_at'])) ?></td>

<td>

<a href="delete_complaint.php?id=<?= $c['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this complaint?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<?php include "includes/footer.php"; ?>