<?php
session_start();
include "db.php";

if(!isset($_SESSION["admin"])){
    header("Location: index.php");
    exit();
}

if(!isset($_GET["id"])){
    header("Location: dashboard.php");
    exit();
}

$id = $_GET["id"];
$stmt = $conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("s",$id);
$stmt->execute();

header("Location: dashboard.php");
exit();