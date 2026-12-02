<?php
session_start();
include 'includes/db.php';
if(!isset($_SESSION['admin'])){header("Location: admin_login.php");exit;}
$msg="";
if(isset($_POST['add'])){
$name=mysqli_real_escape_string($conn,$_POST['name']);
$price=(float)$_POST['price'];
if($price>0){
mysqli_query($conn,"INSERT INTO products(name,price) VALUES('$name',$price)");
$msg="Fruit added successfully.";
}else{$msg="Please enter a valid price.";}
}
if(isset($_GET['delete'])){
$id=(int)$_GET['delete'];
mysqli_query($conn,"DELETE FROM products WHERE id=$id");
header("Location: manage_products.php");
exit;
}
$result=mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Fruits</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Manage Fruits</h1>
<nav><a href="admin_dashboard.php">Dashboard</a><a href="index.php">Home</a><a href="logout.php">Logout</a></nav>
</header>
<main class="container">
<h2>Add New Fruit</h2>
<p><?php echo htmlspecialchars($msg); ?></p>
<form method="post">
<input type="text" name="name" placeholder="Fruit Name" required>
<input type="number" step="0.01" min="0.01" name="price" placeholder="Price per kg (₹)" required>
<button type="submit" name="add">Add Fruit</button>
</form>
<h2>Available Fruits</h2>
<table>
<tr><th>ID</th><th>Fruit</th><th>Price per kg</th><th>Action</th></tr>
<?php while($p=mysqli_fetch_assoc($result)){?>
<tr>
<td><?php echo $p['id']; ?></td>
<td><?php echo htmlspecialchars($p['name']); ?></td>
<td>₹<?php echo number_format($p['price'],2); ?></td>
<td><a href="manage_products.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure you want to delete this fruit?')">Delete</a></td>
</tr>
<?php } ?>
</table>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>