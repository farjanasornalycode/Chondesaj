<?php

session_start();

include "db.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {

    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

$total = 0;

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - Chonde Saj</title>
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

<h2>Your Shopping Cart</h2>

<?php

if (empty($_SESSION['cart'])) {

    echo "<p>Your cart is empty.</p>";

} else {

    foreach ($_SESSION['cart'] as $product_id => $quantity) {

        $sql = "SELECT * FROM products WHERE product_id = $product_id";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {

            $product = $result->fetch_assoc();

            $subtotal = $product['price'] * $quantity;

            $total += $subtotal;

            echo "<div class='product-card'>";

            echo "<h3>" . $product['product_name'] . "</h3>";

            echo "<p>Price: ৳" . $product['price'] . "</p>";

            echo "<p>Quantity: " . $quantity . "</p>";

            echo "<p>Subtotal: ৳" . $subtotal . "</p>";

            echo "</div>";
        }
    }

    echo "<h2>Total: ৳" . $total . "</h2>";

    echo "<br>";

    echo "<a class='btn' href='checkout.php'>Proceed to Checkout</a>";
}

?>

</section>

</body>
</html>