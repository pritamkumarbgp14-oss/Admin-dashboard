<?php

include 'db.php';

$id=$_GET['id'];

$stmt=$pdo->prepare("SELECT * FROM projects WHERE id=?");

$stmt->execute([$id]);

$row=$stmt->fetch();

if($_SERVER['REQUEST_METHOD']=="POST"){

$project=$_POST['project_name'];

$email=$_POST['owner_email'];

$status=$_POST['status'];

$update=$pdo->prepare(
"UPDATE projects
SET project_name=?,owner_email=?,status=?
WHERE id=?");

$update->execute([$project,$email,$status,$id]);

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

<h2>Edit Project</h2>

<form method="post">

<input type="text"
name="project_name"
value="<?= htmlspecialchars($row['project_name']) ?>">

<input type="email"
name="owner_email"
value="<?= htmlspecialchars($row['owner_email']) ?>">

<input type="text"
name="status"
value="<?= htmlspecialchars($row['status']) ?>">

<button>Update</button>

</form>

</div>

</body>

</html>