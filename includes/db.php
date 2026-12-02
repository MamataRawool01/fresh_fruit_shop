<?php
$conn = mysqli_connect("localhost", "root", "", "fruit_shop", 3308);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>