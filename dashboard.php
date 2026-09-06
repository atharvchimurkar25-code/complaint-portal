<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

/* Stats */
$stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE user_id=?");
$stmt->execute([$_SESSION['user']['id']]);
$total = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE user_id=? AND status='Open'");
$stmt->execute([$_SESSION['user']['id']]);
$open = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE user_id=? AND status='In Progress'");
$stmt->execute([$_SESSION['user']['id']]);
$progress = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM complaints WHERE user_id=? AND status='Closed'");
$stmt->execute([$_SESSION['user']['id']]);
$closed = $stmt->fetchColumn();

/* Recent */
$stmt=$pdo->prepare("SELECT subject,status,created_at FROM complaints WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user']['id']]);
$recent=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>

/* GLOBAL */
*{box-sizing:border-box;}
body{
  margin:0;
  font-family:Segoe UI;
  display:flex;
  background:#0f172a;
  color:#fff;
}

/* SIDEBAR */
.sidebar{
  width:240px;
  background:#020617;
  height:100vh;
  padding:20px;
  position:fixed;
}

/* 🔥 LOGO + TITLE */
.brand{
  display:flex;
  align-items:center;
  gap:10px;
  margin-bottom:25px;
}

.brand img{
  width:40px;
  height:40px;
  border-radius:50%;
}

.brand h2{
  font-size:18px;
  margin:0;
}

/* SIDEBAR LINKS */
.side-link{
  display:block;
  padding:12px;
  margin:8px 0;
  text-decoration:none;
  color:#fff;
  border-radius:8px;
  transition:0.3s;
}

.side-link:hover{
  background:#1e293b;
}

.logout{
  background:#ef4444;
}

/* MAIN */
.main{
  margin-left:240px;
  width:100%;
  padding:20px;
}

/* TOPBAR */
.topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:rgba(255,255,255,0.05);
  padding:15px;
  border-radius:10px;
  margin-bottom:20px;
}

/* STATS */
.stats{
  display:flex;
  gap:15px;
  flex-wrap:wrap;
}

.card{
  flex:1;
  min-width:150px;
  padding:20px;
  border-radius:12px;
  text-align:center;
  position:relative;
  transition:0.3s;
}

.card:hover{
  transform:translateY(-6px);
}

.c1{background:#3b82f6;}
.c2{background:#f59e0b;}
.c3{background:#6366f1;}
.c4{background:#10b981;}

.icon{
  position:absolute;
  top:10px;
  right:15px;
  font-size:28px;
  opacity:0.3;
}

/* TABLE */
table{
  width:100%;
  margin-top:20px;
  border-collapse:collapse;
  background:#fff;
  color:#000;
  border-radius:10px;
  overflow:hidden;
}

th{
  background:#000;
  color:#fff;
  padding:10px;
}

td{
  padding:10px;
  border-bottom:1px solid #ddd;
}

/* BADGES */
.badge{
  padding:5px 10px;
  border-radius:20px;
}

.open{background:#facc15;}
.progress{background:#3b82f6;color:#fff;}
.closed{background:#10b981;color:#fff;}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

  <!-- 🔥 LOGO + TITLE -->
  <div class="brand">
    <img src="images/logo.png">
    <h2>Complaint Portal</h2>
  </div>

  <a href="dashboard.php" class="side-link">📊 Dashboard</a>
  <a href="submit_complaint.php" class="side-link">➕ Submit Complaint</a>
  <a href="my_complaints.php" class="side-link">📋 My Complaints</a>
  <a href="logout.php" class="side-link logout">🚪 Logout</a>

</div>

<!-- MAIN -->
<div class="main">

<div class="topbar">
  <h2>Welcome, <?= $_SESSION['user']['username'] ?></h2>
  <span>Complaint Portal</span>
</div>

<!-- STATS -->
<div class="stats">
  <div class="card c1">
    <div class="icon">📊</div>
    <h3>Total</h3>
    <h2 id="total"><?= $total ?></h2>
  </div>

  <div class="card c2">
    <div class="icon">🟡</div>
    <h3>Open</h3>
    <h2 id="open"><?= $open ?></h2>
  </div>

  <div class="card c3">
    <div class="icon">🔄</div>
    <h3>Progress</h3>
    <h2 id="progress"><?= $progress ?></h2>
  </div>

  <div class="card c4">
    <div class="icon">✅</div>
    <h3>Closed</h3>
    <h2 id="closed"><?= $closed ?></h2>
  </div>
</div>

<!-- GRAPH -->
<div style="margin-top:20px;">
<h3>Analytics</h3>
<canvas id="chart"></canvas>
</div>

<!-- TABLE -->
<h3 style="margin-top:20px;">Recent Complaints</h3>

<table>
<tr>
<th>Subject</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php foreach($recent as $r){ ?>
<tr>
<td><?= $r['subject'] ?></td>
<td>
<?php if($r['status']=="Open"){ ?>
<span class="badge open">Open</span>
<?php } elseif($r['status']=="In Progress"){ ?>
<span class="badge progress">In Progress</span>
<?php } else { ?>
<span class="badge closed">Closed</span>
<?php } ?>
</td>
<td><?= date('d M Y',strtotime($r['created_at'])) ?></td>
</tr>
<?php } ?>

</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('chart'),{
type:'bar',
data:{
labels:['Open','Progress','Closed'],
datasets:[{
label:'Complaints',
data:[<?= $open ?>,<?= $progress ?>,<?= $closed ?>]
}]
}
});

/* ANIMATION */
function animate(id, end){
  let start = 0;
  let obj = document.getElementById(id);
  let step = Math.ceil(end / 50);

  let counter = setInterval(()=>{
    start += step;
    if(start >= end){
      start = end;
      clearInterval(counter);
    }
    obj.innerText = start;
  },20);
}

animate("total", <?= $total ?>);
animate("open", <?= $open ?>);
animate("progress", <?= $progress ?>);
animate("closed", <?= $closed ?>);

</script>

</body>
</html>