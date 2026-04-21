<?php
include 'db.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM crud_table WHERE id=$id");

header("Location: display.php");
?>
