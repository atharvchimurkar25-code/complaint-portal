<?php
session_start();
require 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['user']) || $_SESSION['user']['is_admin']!=1){
header("Location: login.php");
exit;
}

/* ================= STATS ================= */
$total=$pdo->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$open=$pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Open'")->fetchColumn();
$progress=$pdo->query("SELECT COUNT(*) FROM complaints WHERE status='In Progress'")->fetchColumn();
$closed=$pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Closed'")->fetchColumn();

/* ================= SEARCH ================= */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT complaints.*, users.username AS name, users.email
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        WHERE 1";

$params=[];

if($search!=""){
$sql.=" AND (users.username LIKE ? OR complaints.subject LIKE ?)";
$params[]="%$search%";
$params[]="%$search%";
}

$sql.=" ORDER BY complaints.created_at DESC";

$stmt=$pdo->prepare($sql);
$stmt->execute($params);
$complaints=$stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<div class="container-fluid mt-4">

<h3 class="mb-4 fw-bold text-white">⚙️ Admin Dashboard</h3>

<!-- STATS -->
<div class="row g-3 mb-4">
<div class="col-md-3"><div class="stat-card stat1"><h6>Total</h6><h3><?= $total ?></h3></div></div>
<div class="col-md-3"><div class="stat-card stat2"><h6>Open</h6><h3><?= $open ?></h3></div></div>
<div class="col-md-3"><div class="stat-card stat3"><h6>In Progress</h6><h3><?= $progress ?></h3></div></div>
<div class="col-md-3"><div class="stat-card stat4"><h6>Closed</h6><h3><?= $closed ?></h3></div></div>
</div>

<a href="export_pdf.php" class="btn btn-danger mb-3">
<i class="fa fa-file-pdf"></i> Export PDF
</a>

<!-- GRAPH -->
<div class="card shadow p-4 mb-4 text-center">
<h5 class="mb-3">Complaint Analytics</h5>
<div style="width:220px;margin:auto;">
<canvas id="complaintChart"></canvas>
</div>
</div>

<!-- SEARCH -->
<form method="GET" class="mb-4">
<div class="input-group shadow-sm">
<input type="text" name="search" class="form-control"
placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
<button class="btn btn-primary">Search</button>
</div>
</form>

<!-- TABLE -->
<div class="card shadow p-3">
<h5 class="mb-3">All Complaints</h5>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark text-center">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Status</th>
<th>Action</th>
<th>File</th>
</tr>
</thead>

<tbody>

<?php if(count($complaints)>0){ ?>

<?php foreach($complaints as $c){ 

$file = $c['file'];

?>

<tr>

<td><?= $c['id'] ?></td>
<td><?= htmlspecialchars($c['name']) ?></td>
<td><?= htmlspecialchars($c['email']) ?></td>
<td><?= htmlspecialchars($c['subject']) ?></td>

<td style="max-width:200px;">
<?= htmlspecialchars($c['message']) ?>
</td>

<td>
<form method="POST" action="update_status.php" class="d-flex gap-2">
<input type="hidden" name="id" value="<?= $c['id'] ?>">
<select name="status" class="form-select form-select-sm">
<option value="Open" <?= $c['status']=="Open"?'selected':'' ?>>Open</option>
<option value="In Progress" <?= $c['status']=="In Progress"?'selected':'' ?>>In Progress</option>
<option value="Closed" <?= $c['status']=="Closed"?'selected':'' ?>>Closed</option>
</select>
<button class="btn btn-warning btn-sm">✔</button>
</form>
</td>

<td class="text-center">
<a href="delete_complaint.php?id=<?= $c['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this complaint?')">
Delete
</a>
</td>

<!-- 🔥 FILE FIX -->
<td class="text-center">

<?php
if(!empty($file) && file_exists(__DIR__."/uploads/".$file)){

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $fileUrl = "uploads/".urlencode($file);

    if(in_array($ext,['jpg','jpeg','png','gif'])){
        echo "<img src='$fileUrl' width='80' style='border-radius:6px;'>";
    }
    elseif(in_array($ext,['mp4','avi','mov'])){
        echo "<video width='120' controls>
                <source src='$fileUrl'>
              </video>";
    }
    elseif($ext=='pdf'){
        echo "<a href='$fileUrl' target='_blank' class='btn btn-info btn-sm'>View PDF</a>";
    }

    echo "<br><a href='$fileUrl' download class='btn btn-success btn-sm mt-1'>Download</a>";

}else{
    echo "No File";
}
?>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="8" class="text-center">No complaints found</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('complaintChart'),{
type:'doughnut',
data:{
labels:['Open','In Progress','Closed'],
datasets:[{
data:[<?= $open ?>,<?= $progress ?>,<?= $closed ?>],
backgroundColor:['#ffc107','#0d6efd','#198754']
}]
},
options:{
plugins:{legend:{position:'bottom'}},
cutout:'70%'
}
});
</script>

<?php include "includes/footer.php"; ?>