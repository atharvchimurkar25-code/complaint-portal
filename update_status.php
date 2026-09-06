<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1){
    header("Location: login.php");
    exit;
}

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST['id']) && isset($_POST['status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE complaints SET status=? WHERE id=?");
    $stmt->execute([$status,$id]);
}

header("Location: admin_dashboard.php");
exit;
?>