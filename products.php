<?php
session_start();
include 'includes/db.php';
if(isset($_GET['add'])){
$id=(int)$_GET['add'];
$q=mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
if($p=mysqli_fetch_assoc($q)){
if(!isset($_SESSION['cart'])){$_SESSION['cart']=[];}
if(isset($_SESSION['cart'][$id])){$_SESSION['cart'][$id]['quantity']++;}
else{$_SESSION['cart'][$id]=['id'=>$id,'name'=>$p['name'],'price'=>$p['price'],'quantity'=>1];}
}
header("Location: cart.php");
exit;
}
$result=mysqli_query($conn,"SELECT * FROM products ORDER BY id");
?>
<!DOCTYPE html>
<html>
<head>
<title>Fresh Fruits</title>
<link rel="stylesheet" href="CSS/style.css">
<style>
.products{display:flex;flex-wrap:wrap;gap:20px;justify-content:center}
.card{width:220px;padding:15px;text-align:center;background:white;border-radius:10px;box-shadow:0 2px 8px #ccc}
.card img{width:100%;height:160px;object-fit:cover;border-radius:8px}
.card h3{color:green}
</style>
</head>
<body>
<header>
<h1>Fresh Fruits</h1>
<nav><a href="index.php">Home</a><a href="cart.php">Cart</a><a href="orders.php">My Orders</a><a href="about.php">About</a></nav>
</header>
<main class="container">
<h2>Our Fruits</h2>
<div class="products">
<?php while($p=mysqli_fetch_assoc($result)){
$fruitImage=strtolower(preg_replace('/[^a-z]/i','',$p['name']));
$allowedImages=['apple','mango','banana','orange','grapes','pomegranate'];
if(!in_array($fruitImage,$allowedImages)){$fruitImage='apple';}
?>
<div class="card">
<img src="images/<?php echo $fruitImage; ?>.jpg" alt="<?php echo htmlspecialchars($p['name']); ?>">
<h3><?php echo htmlspecialchars($p['name']); ?></h3>
<p>Price: ₹<?php echo number_format($p['price'],2); ?> / kg</p>
<a class="btn" href="products.php?add=<?php echo $p['id']; ?>">Add to Cart</a>
</div>
<?php } ?>
</div>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>