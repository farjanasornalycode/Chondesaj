<?php
include "db.php";

$sql = "SELECT p.product_id, p.product_name, c.category_name, 
               p.price, p.stock, p.description
        FROM products p
        JOIN categories c
        ON p.category_id = c.category_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Chonde Saj - Online Fashion Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Chonde Saj</h1>
    <p>সাজে বাজে ছন্দের ছোঁয়া</p>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<section class="hero">
    <h2>Welcome to Chonde Saj</h2>
    <p>Discover beautiful fashion & handmade products</p>
    <a href="products.php" class="btn">Shop Now</a>
</section>

<section class="products">

    <h2>Our Products</h2>

    <div class="product-container">

        <?php while ($row = $result->fetch_assoc()) { ?>

            <div class="product-card">

                <div class="product-image">
                    Product Image
                </div>

                <h3><?php echo $row['product_name']; ?></h3>

                <p><?php echo $row['category_name']; ?></p>

                <h4>৳<?php echo $row['price']; ?></h4>

                <p>Stock: <?php echo $row['stock']; ?></p>

                <a class="btn"
                   href="product_details.php?id=<?php echo $row['product_id']; ?>">
                   View Details
                </a>

            </div>

        <?php } ?>

    </div>

</section>

<footer>
    <p>© 2026 Chonde Saj | Online Fashion Store</p>
</footer>

</body>
</html>