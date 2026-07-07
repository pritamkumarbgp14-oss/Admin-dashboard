<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD']=="POST"){

$project=$_POST['project_name'];
$email=$_POST['owner_email'];
$status=$_POST['status'];

$stmt=$pdo->prepare(
"INSERT INTO projects(project_name,owner_email,status)
VALUES(?,?,?)");

$stmt->execute([$project,$email,$status]);

header("Location:index.php");

exit;
}
?>

<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Add Project</h2>

<form method="post">

<input type="text" name="project_name" placeholder="Project Name" required>

<input type="email" name="owner_email" placeholder="Email" required>

<input type="text" name="status" placeholder="Status" required>

<button>Add</button>

</form>

</div>

</body>

</html>