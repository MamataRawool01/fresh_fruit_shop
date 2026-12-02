<?php
session_start();
include 'includes/db.php';
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit;}
$uid=(int)$_SESSION['user_id'];
$result=mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$uid ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders - Fresh Fruit Shop</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>My Orders</h1>
<nav><a href="index.php">Home</a><a href="products.php">Fruits</a><a href="about.php">About</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container">
<h2>My Order Details</h2>
<table>
<tr><th>Order ID</th><th>Fruit</th><th>Quantity</th><th>Total Price</th><th>Status</th></tr>
<?php if(mysqli_num_rows($result)>0){while($o=mysqli_fetch_assoc($result)){?>
<tr>
<td><?php echo $o['id']; ?></td>
<td><?php echo htmlspecialchars($o['product_name']); ?></td>
<td><?php echo $o['quantity']; ?></td>
<td>₹<?php echo number_format($o['total_price'],2); ?></td>
<td><?php echo htmlspecialchars($o['status']); ?></td>
</tr>
<?php }}else{?>
<tr><td colspan="5">No orders found.</td></tr>
<?php }?>
</table>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>