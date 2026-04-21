<?php
$conn = mysqli_connect("localhost", "root", "", "crud_table");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>