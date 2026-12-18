<?php

session_start();
include "db.php";

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Your cart is empty.");
}

$total = 0;

foreach ($_SESSION['cart'] as $product_id => $quantity) {

    $product_id = intval($product_id);

    $sql = "SELECT * FROM products WHERE product_id = $product_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $product = $result->fetch_assoc();

        $subtotal = $product['price'] * $quantity;

        $total += $subtotal;
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>Checkout - Chonde Saj</title>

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

    <h2>Checkout</h2>

    <div class="product-card">

        <h3>Order Summary</h3>

        <h2>Total Amount: ৳<?php echo number_format($total, 2); ?></h2>

        <br>

        <form action="place_order.php" method="POST">

            <label>Full Name</label>
            <br>
            <input type="text" name="name" required>

            <br><br>

            <label>Email</label>
            <br>
            <input type="email" name="email" required>

            <br><br>

            <label>Phone</label>
            <br>
            <input type="text" name="phone" required>

            <br><br>

            <label>Delivery Address</label>
            <br>
            <textarea name="address" rows="4" required></textarea>

            <br><br>

            <label>Payment Method</label>
            <br>

            <select name="payment_method" required>

                <option value="">Select Payment Method</option>

                <option value="Cash on Delivery">
                    Cash on Delivery
                </option>

                <option value="bKash">
                    bKash
                </option>

                <option value="Nagad">
                    Nagad
                </option>

            </select>

            <br><br>

            <button type="submit" class="btn">
                Place Order
            </button>

        </form>

    </div>

</section>

<footer>

    <p>© 2026 Chonde Saj | Online Fashion Store</p>

</footer>

</body>
</html>