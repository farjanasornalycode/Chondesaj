<?php

session_start();
include "db.php";

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Cart is empty.");
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];

try {

    $conn->begin_transaction();

    $customer_sql = "SELECT customer_id 
                     FROM customers 
                     WHERE email = '$email' 
                     AND phone = '$phone'";

    $customer_result = $conn->query($customer_sql);

    if ($customer_result->num_rows > 0) {

        $customer = $customer_result->fetch_assoc();

        $customer_id = $customer['customer_id'];

    } else {

        $password = "123456";

        $insert_customer = "INSERT INTO customers
        (name, email, phone, password, address)
        VALUES
        ('$name', '$email', '$phone', '$password', '$address')";

        if (!$conn->query($insert_customer)) {
            throw new Exception("Customer creation failed.");
        }

        $customer_id = $conn->insert_id;
    }

    $total = 0;

    foreach ($_SESSION['cart'] as $product_id => $quantity) {

        $product_id = intval($product_id);
        $quantity = intval($quantity);

        $sql = "SELECT * FROM products 
                WHERE product_id = $product_id 
                FOR UPDATE";

        $result = $conn->query($sql);

        if ($result->num_rows == 0) {
            throw new Exception("Product not found.");
        }

        $product = $result->fetch_assoc();

        if ($product['stock'] < $quantity) {
            throw new Exception(
                "Not enough stock for " . $product['product_name']
            );
        }

        $total += $product['price'] * $quantity;
    }

    $order_sql = "INSERT INTO orders
    (customer_id, status, total_amount)
    VALUES
    ($customer_id, 'Pending', $total)";

    if (!$conn->query($order_sql)) {
        throw new Exception("Order creation failed.");
    }

    $order_id = $conn->insert_id;

    foreach ($_SESSION['cart'] as $product_id => $quantity) {

        $product_id = intval($product_id);
        $quantity = intval($quantity);

        $sql = "SELECT * FROM products
                WHERE product_id = $product_id
                FOR UPDATE";

        $result = $conn->query($sql);

        $product = $result->fetch_assoc();

        $unit_price = $product['price'];

        $item_sql = "INSERT INTO order_items
        (order_id, product_id, quantity, unit_price)
        VALUES
        ($order_id, $product_id, $quantity, $unit_price)";

        if (!$conn->query($item_sql)) {
            throw new Exception("Order item creation failed.");
        }

        $new_stock = $product['stock'] - $quantity;

        $stock_sql = "UPDATE products
                      SET stock = $new_stock
                      WHERE product_id = $product_id";

        if (!$conn->query($stock_sql)) {
            throw new Exception("Stock update failed.");
        }
    }

    $payment_sql = "INSERT INTO payments
    (order_id, payment_method, amount, payment_status)
    VALUES
    ($order_id, '$payment_method', $total, 'Pending')";

    if (!$conn->query($payment_sql)) {
        throw new Exception("Payment creation failed.");
    }

    $delivery_sql = "INSERT INTO deliveries
    (order_id, delivery_address, delivery_status)
    VALUES
    ($order_id, '$address', 'Processing')";

    if (!$conn->query($delivery_sql)) {
        throw new Exception("Delivery creation failed.");
    }

    $conn->commit();

    $_SESSION['cart'] = [];

    echo "<h2>Order Placed Successfully!</h2>";
    echo "<p>Your Order ID: #" . $order_id . "</p>";
    echo "<p>Total Amount: ৳" . number_format($total, 2) . "</p>";
    echo "<br>";
    echo "<a href='index.php'>Continue Shopping</a>";

} catch (Exception $e) {

    $conn->rollback();

    echo "<h2>Order Failed</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<br>";
    echo "<a href='cart.php'>Back to Cart</a>";
}

?>