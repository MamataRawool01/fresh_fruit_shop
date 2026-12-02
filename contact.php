<?php
include 'includes/db.php';
$msg="";
if($_SERVER["REQUEST_METHOD"]=="POST"){
$name=mysqli_real_escape_string($conn,$_POST['name']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$message=mysqli_real_escape_string($conn,$_POST['message']);
$sql="INSERT INTO contact_messages(name,email,message) VALUES('$name','$email','$message')";
if(mysqli_query($conn,$sql)){$msg="Your message has been sent successfully!";}
else{$msg="Message not sent. Please try again.";}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us - Fresh Fruit Shop</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<header>
<h1>Fresh Fruit Shop</h1>
<nav><a href="index.php">Home</a><a href="products.php">Fruits</a><a href="about.php">About</a></nav>
</header>
<main class="container">
<h2>Contact Us</h2>
<p><?php echo htmlspecialchars($msg); ?></p>
<form method="post">
<input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Your Email" required>
<textarea name="message" placeholder="Your Message" required></textarea>
<button type="submit">Send Message</button>
</form>
</main>
<footer>© 2026 Fresh Fruit Shop</footer>
</body>
</html>