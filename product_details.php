<?php
include "db.php";

if (!isset($_GET['id'])) {
    die("Product not found.");
}

$id = intval($_GET['id']);

$sql = "SELECT p.*, c.category_name
        FROM products p
        JOIN categories c
        ON p.category_id = c.category_id
        WHERE p.product_id = $id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Product not found.");
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['product_name']; ?> - Chonde Saj</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
    <h1>Chonde Saj</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
    </nav>
</header>

<section class="products">

    <div class="product-card">

        <div class="product-image">
            Product Image
        </div>

        <h2><?php echo $product['product_name']; ?></h2>

        <p>Category: <?php echo $product['category_name']; ?></p>

        <p><?php echo $product['description']; ?></p>

        <h3>৳<?php echo $product['price']; ?></h3>

        <p>Available Stock: <?php echo $product['stock']; ?></p>

        <?php if ($product['stock'] > 0) { ?>

            <form action="cart.php" method="POST">

                <input type="hidden"
                       name="product_id"
                       value="<?php echo $product['product_id']; ?>">

                <label>Quantity:</label>

                <input type="number"
                       name="quantity"
                       value="1"
                       min="1"
                       max="<?php echo $product['stock']; ?>">

                <br><br>

                <button type="submit" name="add_to_cart" class="btn">
                    Add to Cart
                </button>

            </form>

        <?php } else { ?>

            <p>Out of Stock</p>

        <?php } ?>

    </div>

</section>

</body>
</html>