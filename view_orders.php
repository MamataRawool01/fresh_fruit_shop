<?php
session_start();
include 'includes/db.php';
if(!isset($_SESSION['admin'])){header("Location: admin_login.php");exit;}
$result=mysqli_query($conn,"SELECT orders.*,users.name AS customer FROM orders LEFT JOIN users ON orders.user_id=users.id ORDER BY orders.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Orders - Fresh Fruit Shop</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Customer Orders</h1>
<nav><a href="admin_dashboard.php">Dashboard</a><a href="index.php">Home</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container">
<h2>All Customer Orders</h2>
<table>
<tr><th>Order ID</th><th>Customer</th><th>Fruit</th><th>Quantity</th><th>Total Price</th><th>Status</th></tr>
<?php if(mysqli_num_rows($result)>0){while($o=mysqli_fetch_assoc($result)){?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo htmlspecialchars($o['customer']??''); ?></td>
<td><?php echo htmlspecialchars($o['product_name']); ?></td>
<td><?php echo $o['quantity']; ?></td>
<td>₹<?php echo number_format($o['total_price'],2); ?></td>
<td><?php echo htmlspecialchars($o['status']); ?></td>
</tr>
<?php }}else{?>
<tr><td colspan="6">No orders available.</td></tr>
<?php }?>
</table>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>