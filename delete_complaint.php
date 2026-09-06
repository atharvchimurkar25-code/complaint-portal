<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    /* 🔥 ADMIN DELETE */
    if($_SESSION['user']['is_admin'] == 1){

        $stmt = $pdo->prepare("DELETE FROM complaints WHERE id=?");
        $stmt->execute([$id]);

    } else {

        /* 🔥 USER DELETE (OWN ONLY) */
        $stmt = $pdo->prepare("DELETE FROM complaints WHERE id=? AND user_id=?");
        $stmt->execute([$id, $_SESSION['user']['id']]);

    }
}

/* 🔄 REDIRECT */
if($_SESSION['user']['is_admin'] == 1){
    header("Location: admin_dashboard.php");
} else {
    header("Location: my_complaints.php");
}
exit;
?>