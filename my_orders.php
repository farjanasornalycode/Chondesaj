<?php
session_start();
include "db.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

$sql = "SELECT order_id, order_date, status, total_amount
        FROM orders
        WHERE customer_id = ?
        ORDER BY order_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Chonde Saj</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Chonde Saj</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="my_orders.php">My Orders</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="products">
    <h2>My Orders</h2>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($order = $result->fetch_assoc()): ?>

            <div class="product-card">
                <h3>Order #<?php echo $order['order_id']; ?></h3>

                <p>
                    <strong>Date:</strong>
                    <?php echo $order['order_date']; ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <?php echo $order['status']; ?>
                </p>

                <p>
                    <strong>Total:</strong>
                    ৳<?php echo $order['total_amount']; ?>
                </p>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>You have no orders yet.</p>

    <?php endif; ?>

</div>

</body>
</html>