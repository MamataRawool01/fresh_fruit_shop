<?php
session_start();
if(isset($_GET['remove'])){unset($_SESSION['cart'][(int)$_GET['remove']]);header("Location: cart.php");exit;}
if(isset($_GET['update']) && isset($_GET['id'])){$id=(int)$_GET['id'];$qty=(int)$_GET['update'];if(isset($_SESSION['cart'][$id])){if($qty>=1){$_SESSION['cart'][$id]['quantity']=$qty;}else{unset($_SESSION['cart'][$id]);}}header("Location: cart.php");exit;}
$total=0;
?>
<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>
<link rel="stylesheet" href="CSS/style.css">
<style>
table{width:100%;border-collapse:collapse;background:white}
th,td{padding:12px;text-align:center;border:1px solid #ddd}
th{background:green;color:white}
.qty a{padding:5px 12px;background:green;color:white;text-decoration:none;border-radius:5px}
.remove{color:red;text-decoration:none;font-weight:bold}
</style>
</head>
<body>
<header>
<h1>Shopping Cart</h1>
<nav><a href="index.php">Home</a><a href="products.php">Continue Shopping</a></nav>
</header>
<main class="container">
<h2>Your Cart</h2>
<table>
<tr><th>Fruit</th><th>Quantity</th><th>Price</th><th>Total</th><th>Action</th></tr>
<?php if(!empty($_SESSION['cart'])){foreach($_SESSION['cart'] as $id=>$item){$sub=$item['price']*$item['quantity'];$total+=$sub;?>
<tr>
<td><?php echo htmlspecialchars($item['name']); ?></td>
<td class="qty"><a href="cart.php?id=<?php echo $id; ?>&update=<?php echo $item['quantity']-1; ?>">−</a> <?php echo $item['quantity']; ?> <a href="cart.php?id=<?php echo $id; ?>&update=<?php echo $item['quantity']+1; ?>">+</a></td>
<td>₹<?php echo number_format($item['price'],2); ?></td>
<td>₹<?php echo number_format($sub,2); ?></td>
<td><a class="remove" href="cart.php?remove=<?php echo $id; ?>">Remove</a></td>
</tr>
<?php }}else{echo "<tr><td colspan='5'>Your cart is empty.</td></tr>";} ?>
</table>
<h3>Total: ₹<?php echo number_format($total,2); ?></h3>
<?php if($total>0){?><a class="btn" href="payment.php">Place Order</a><?php }?>
</main>
</body>
</html>