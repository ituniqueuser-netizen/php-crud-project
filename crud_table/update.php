<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$image = $_FILES['image']['name'];

if($image != ""){
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $image);

    mysqli_query($conn, "UPDATE crud_table SET 
    name='$name', email='$email', phone='$phone', image='$image'
    WHERE id=$id");
} else {
    mysqli_query($conn, "UPDATE crud_table SET 
    name='$name', email='$email', phone='$phone'
    WHERE id=$id");
}

header("Location: display.php");
?>