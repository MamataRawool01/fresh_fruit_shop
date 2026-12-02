<?php
session_start(); include 'includes/db.php'; $error="";
if(isset($_POST['login'])){
 $u=mysqli_real_escape_string($conn,$_POST['username']);$p=$_POST['password'];
 $q=mysqli_query($conn,"SELECT * FROM admin WHERE username='$u' LIMIT 1");$a=mysqli_fetch_assoc($q);
 if($a && password_verify($p,$a['password'])){$_SESSION['admin']=$u;header("Location: admin_dashboard.php");exit;}
 else{$error="Invalid admin username or password.";}
}
?>
<!DOCTYPE html><html><head><title>Admin Login</title><link rel="stylesheet" href="CSS/style.css"></head><body>
<main class="container"><h2>Admin Login</h2><p><?php echo htmlspecialchars($error); ?></p>
<form method="post"><input name="username" placeholder="Admin Username" required><input type="password" name="password" placeholder="Password" required><button name="login">Login</button></form></main></body></html>