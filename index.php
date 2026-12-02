<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Fruit Shop</title>
    <link rel="stylesheet" href="CSS/style.css?v=2">
    <style>
        .hero {
            padding: 60px 50px !important;
            background:
                linear-gradient(90deg, #ffffff 42%, rgba(255, 255, 255, 0.85) 55%, rgba(255, 255, 255, 0) 75%),
                url('images/fruit_banner.jpg') !important;
            background-position: right center !important;
            background-size: cover !important;
            background-repeat: no-repeat !important;
            min-height: 360px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
        }

        .hero-content {
            max-width: 520px !important;
            background: #ffffff !important;
            padding: 30px !important;
            border-radius: 14px !important;
            text-align: left !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .hero-content h1 {
            font-size: 36px !important;
            color: #247a35 !important;
            margin: 0 0 12px 0 !important;
        }

        .hero-content p {
            font-size: 16px !important;
            color: #333333 !important;
            margin: 0 0 20px 0 !important;
        }
    </style>
</head>
<body>

<header class="header">
    <h2>🍎 Fresh Fruit Shop</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Fruits</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
        <a href="cart.php">Cart</a>
        <a href="admin_login.php">Admin</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Fresh Fruits, Healthy Life!</h1>
        <p>Buy fresh and delicious fruits at affordable prices.</p>
        <a href="products.php" class="btn">Shop Now</a>
    </div>
</section>

<section class="container">
    <h2 class="section-title">Our Fresh Fruits</h2>

    <div class="products">
        <div class="card">
            <img src="images/apple.jpg" alt="Apple">
            <h3>Apple</h3>
        </div>

        <div class="card">
            <img src="images/mango.jpg" alt="Mango">
            <h3>Mango</h3>
        </div>

        <div class="card">
            <img src="images/banana.jpg" alt="Banana">
            <h3>Banana</h3>
        </div>

        <div class="card">
            <img src="images/orange.jpg" alt="Orange">
            <h3>Orange</h3>
        </div>

        <div class="card">
            <img src="images/grapes.jpg" alt="Grapes">
            <h3>Grapes</h3>
        </div>

        <div class="card">
            <img src="images/pomegranate.jpg" alt="Pomegranate">
            <h3>Pomegranate</h3>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 Fresh Fruit Shop. All Rights Reserved.</p>
</footer>

</body>
</html>
