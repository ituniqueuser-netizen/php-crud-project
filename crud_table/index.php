<!DOCTYPE html>
<html>
<head>
    <title>CRUD App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Add User</h2>

<form action="insert.php" method="POST" enctype="multipart/form-data" class="card p-3">

    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
    
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    
    <input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>
    
    <input type="file" name="image" class="form-control mb-2" required>

    <button class="btn btn-primary">Save</button>

</form>

<a href="display.php" class="btn btn-success mt-3">View Users</a>

</body>
</html>