<?php
session_start();
include 'includes/db.php';
$error="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$username=mysqli_real_escape_string($conn,$_POST['username']);
$password=$_POST['password'];
$q=mysqli_query($conn,"SELECT * FROM users WHERE username='$username' LIMIT 1");
$u=mysqli_fetch_assoc($q);
if($u && password_verify($password,$u['password'])){
$_SESSION['user_id']=$u['id'];
$_SESSION['username']=$u['username'];
header("Location: products.php");
exit;
}else{$error="Invalid username or password.";}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Login - Fresh Fruit Shop</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Fresh Fruit Shop</h1>
<nav><a href="index.php">Home</a><a href="register.php">Register</a><a href="about.php">About</a></nav>
</header>
<main class="container">
<h2>User Login</h2>
<p><?php echo htmlspecialchars($error); ?></p>
<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<p>New user? <a href="register.php">Register here</a></p>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>