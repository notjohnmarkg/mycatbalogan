<?php
session_start();
include 'config.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$title = $_POST['title'];
$message = $_POST['message'];

$stmt = $pdo->prepare("INSERT INTO announcements (title,message) VALUES (?,?)");
$stmt->execute([$title,$message]);

header("Location: dashboard.php");
?>