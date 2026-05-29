<?php
session_start();
include("../include/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../authentification/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0){
    header("Location: task.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
if(!$stmt){
    header("Location: task.php");
    exit();
}

$stmt->bind_param("ii", $id, $user_id);
if(!$stmt->execute()){
    header("Location: task.php");
    exit();
}

header("Location: task.php");
exit();
?>