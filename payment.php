<?php
session_start();
include 'includes/db.php';
if(empty($_SESSION['cart'])){header("Location: cart.php");exit;}
if(!isset($_SESSION['user_id'])){header("Location: login.php");exit;}
$total=0;
foreach($_SESSION['cart'] as $item){$total+=$item['price']*$item['quantity'];}
if(isset($_POST['place_order'])){
$uid=(int)$_SESSION['user_id'];
foreach($_SESSION['cart'] as $item){
$name=mysqli_real_escape_string($conn,$item['name']);
$qty=(int)$item['quantity'];
$amount=(float)($item['price']*$qty);
mysqli_query($conn,"INSERT INTO orders(user_id,product_name,quantity,total_price,status,created_at) VALUES($uid,'$name',$qty,$amount,'Pending',NOW())");
}
unset($_SESSION['cart']);
header("Location: payment_success.php");
exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout - Fresh Fruit Shop</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Fresh Fruit Shop</h1>
<nav><a href="index.php">Home</a><a href="cart.php">Back to Cart</a></nav>
</header>
<main class="container">
<h2>Checkout</h2>
<h3>Total Amount: ₹<?php echo number_format($total,2); ?></h3>
<p>Payment Method: Cash on Delivery</p>
<form method="post">
<button type="submit" name="place_order">Confirm Order</button>
</form>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>