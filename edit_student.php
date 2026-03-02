<?php
require_once "student.php";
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
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("s",$id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $program = $_POST["program"];

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, program=? WHERE id=?");
    $stmt->bind_param("ssss",$name,$email,$program,$id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<a href="dashboard.php" class="logout">Back</a>

<h2>Edit Student</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($student['name']) ?>" required>
    <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($student['email']) ?>" required>
    <input type="text" name="program" placeholder="Program" value="<?= htmlspecialchars($student['program']) ?>" required>
    <button type="submit">Update Student</button>
</form>

</div>
</body>
</html>