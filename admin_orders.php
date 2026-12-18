<?php

session_start();

include "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['update_status'])) {

    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    $sql = "UPDATE orders
            SET status = '$status'
            WHERE order_id = $order_id";

    if ($conn->query($sql)) {
        $message = "Order status updated successfully.";
    } else {
        $message = "Failed to update order status.";
    }
}

$sql = "SELECT
            o.order_id,
            c.name AS customer_name,
            c.email,
            c.phone,
            o.order_date,
            o.status,
            o.total_amount
        FROM orders o
        JOIN customers c
        ON o.customer_id = c.customer_id
        ORDER BY o.order_id DESC";

$orders = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Manage Orders - Chonde Saj</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Chonde Saj Admin</h1>

    <nav>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_products.php">Products</a>

        <a href="admin_orders.php">Orders</a>

        <a href="admin_reports.php">Reports</a>

        <a href="admin_logout.php">Logout</a>

    </nav>

</header>

<section class="products">

    <h2>Manage Orders</h2>

    <p><?php echo $message; ?></p>

    <br>

    <?php if ($orders->num_rows > 0) { ?>

        <?php while ($order = $orders->fetch_assoc()) { ?>

            <div class="product-card">

                <h3>
                    Order #<?php echo $order['order_id']; ?>
                </h3>

                <p>
                    Customer:
                    <?php echo $order['customer_name']; ?>
                </p>

                <p>
                    Email:
                    <?php echo $order['email']; ?>
                </p>

                <p>
                    Phone:
                    <?php echo $order['phone']; ?>
                </p>

                <p>
                    Order Date:
                    <?php echo $order['order_date']; ?>
                </p>

                <p>
                    Total:
                    ৳<?php echo $order['total_amount']; ?>
                </p>

                <p>
                    Current Status:
                    <strong><?php echo $order['status']; ?></strong>
                </p>

                <br>

                <form method="POST">

                    <input type="hidden"
                           name="order_id"
                           value="<?php echo $order['order_id']; ?>">

                    <select name="status">

                        <option value="Pending"
                            <?php if ($order['status'] == 'Pending') echo 'selected'; ?>>
                            Pending
                        </option>

                        <option value="Processing"
                            <?php if ($order['status'] == 'Processing') echo 'selected'; ?>>
                            Processing
                        </option>

                        <option value="Shipped"
                            <?php if ($order['status'] == 'Shipped') echo 'selected'; ?>>
                            Shipped
                        </option>

                        <option value="Delivered"
                            <?php if ($order['status'] == 'Delivered') echo 'selected'; ?>>
                            Delivered
                        </option>

                        <option value="Cancelled"
                            <?php if ($order['status'] == 'Cancelled') echo 'selected'; ?>>
                            Cancelled
                        </option>

                    </select>

                    <button type="submit"
                            name="update_status"
                            class="btn">

                        Update Status

                    </button>

                </form>

            </div>

            <br>

        <?php } ?>

    <?php } else { ?>

        <p>No orders found.</p>

    <?php } ?>

</section>

</body>

</html>