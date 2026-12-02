<?php
session_start();
if(!isset($_SESSION['admin'])){header("Location: admin_login.php");exit;}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Fresh Fruit Shop Admin</h1>
<nav><a href="index.php">Home</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container">
<h2>Welcome Admin</h2>
<a class="btn" href="manage_products.php">Manage Fruits</a>
<a class="btn" href="view_orders.php">View Orders</a>
</main>
</body>
</html>