<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM crud_table WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Edit User</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<input type="text" name="name" value="<?= $row['name']; ?>" class="form-control mb-2">

<input type="email" name="email" value="<?= $row['email']; ?>" class="form-control mb-2">

<input type="text" name="phone" value="<?= $row['phone']; ?>" class="form-control mb-2">

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-success">Update</button>

</form>

</body>
</html>