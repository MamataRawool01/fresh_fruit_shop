<?php
include 'includes/db.php';
$msg="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$name=mysqli_real_escape_string($conn,$_POST['name']);
$username=mysqli_real_escape_string($conn,$_POST['username']);
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$check=mysqli_query($conn,"SELECT id FROM users WHERE username='$username'");
if(mysqli_num_rows($check)>0){
$msg="Username already exists.";
}else{
$insert=mysqli_query($conn,"INSERT INTO users(name,username,password) VALUES('$name','$username','$password')");
if($insert){$msg="Registration successful. Please login.";}
else{$msg="Registration failed. Please try again.";}
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register - Fresh Fruit Shop</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Fresh Fruit Shop</h1>
<nav><a href="index.php">Home</a><a href="login.php">Login</a><a href="about.php">About</a></nav>
</header>
<main class="container">
<h2>Create Account</h2>
<p><?php echo htmlspecialchars($msg); ?></p>
<form method="post">
<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login here</a></p>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>