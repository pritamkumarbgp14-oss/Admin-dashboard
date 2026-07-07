<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Project Dashboard</h2>

<a class="btn" href="add.php">Add Project</a>

<table>

<tr>
<th>ID</th>
<th>Project</th>
<th>Email</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php foreach($projects as $row): ?>

<tr>

<td><?= htmlspecialchars($row['id']) ?></td>

<td><?= htmlspecialchars($row['project_name']) ?></td>

<td><?= htmlspecialchars($row['owner_email']) ?></td>

<td><?= htmlspecialchars($row['status']) ?></td>

<td><?= htmlspecialchars($row['created_at']) ?></td>

<td>

<a href="edit.php?id=<?= $row['id']?>">Edit</a>

|

<a href="delete.php?id=<?= $row['id']?>"
onclick="return confirm('Delete?')">Delete</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>