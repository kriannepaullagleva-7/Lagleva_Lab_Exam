<?php
require_once "student.php";
session_start();
include "db.php";

if(!isset($_SESSION["admin"])){
    header("Location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_student'])){
    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $program = $_POST["program"];

    $student = new Student($id,$name,$email,$program);

    $stmt = $conn->prepare("INSERT INTO students (id,name,email,program) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$student->id,$student->name,$student->email,$student->program);
    $stmt->execute();
}

$result = $conn->query("SELECT * FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<a href="logout.php" class="logout">Logout</a>

<h2>Student Management</h2>

<h3>Add Student</h3>
<form method="POST">
    <input type="text" name="id" placeholder="Student ID" required>
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="program" placeholder="Program" required>
    <button type="submit" name="add_student">Add Student</button>
</form>

<h3>Student Records</h3>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Program</th>
    <th>Actions</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row["id"]) ?></td>
    <td><?= htmlspecialchars($row["name"]) ?></td>
    <td><?= htmlspecialchars($row["email"]) ?></td>
    <td><?= htmlspecialchars($row["program"]) ?></td>
    <td>
        <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
        <a href="delete_student.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</div>
</body>
</html>