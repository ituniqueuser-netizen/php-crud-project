<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$size = $_FILES['image']['size']; // bytes


$allowed_ext = ['jpg', 'jpeg', 'png'];
$ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));


$max_size = 1024 * 1024;

if (!in_array($ext, $allowed_ext)) {
    die("Only JPG, JPEG aur PNG files allow.");
}

if ($size > $max_size) {
    die("Image do not above 1mb.");
}


$new_name = time() . "_" . $image;

move_uploaded_file($tmp, "uploads/" . $new_name);

mysqli_query($conn, "INSERT INTO crud_table (name,email,phone,image) 
VALUES ('$name','$email','$phone','$new_name')");

header("Location: display.php");
?>