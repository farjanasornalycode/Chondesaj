<?php

session_start();

include "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$total_sales = 0;
$total_orders = 0;
$total_customers = 0;
$total_products = 0;

$result = $conn->query(
    "SELECT SUM(total_amount) AS total_sales FROM orders
     WHERE status != 'Cancelled'"
);

$row = $result->fetch_assoc();

$total_sales = $row['total_sales'] ?? 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total_orders FROM orders
     WHERE status != 'Cancelled'"
);

$row = $result->fetch_assoc();

$total_orders = $row['total_orders'];

$result = $conn->query(
    "SELECT COUNT(*) AS total_customers FROM customers"
);

$row = $result->fetch_assoc();

$total_customers = $row['total_customers'];

$result = $conn->query(
    "SELECT COUNT(*) AS total_products FROM products"
);

$row = $result->fetch_assoc();

$total_products = $row['total_products'];

$sales = $conn->query(
    "SELECT * FROM sales_report
     ORDER BY order_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>BI Reports - Chonde Saj</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Chonde Saj BI Dashboard</h1>

    <nav>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_products.php">Products</a>

        <a href="admin_orders.php">Orders</a>

        <a href="admin_reports.php">Reports</a>

        <a href="admin_logout.php">Logout</a>

    </nav>

</header>

<section class="products">

    <h2>Business Intelligence Reports</h2>

    <div class="product-container">

        <div class="product-card">

            <h3>Total Sales</h3>

            <h2>৳<?php echo number_format($total_sales, 2); ?></h2>

        </div>

        <div class="product-card">

            <h3>Total Orders</h3>

            <h2><?php echo $total_orders; ?></h2>

        </div>

        <div class="product-card">

            <h3>Total Customers</h3>

            <h2><?php echo $total_customers; ?></h2>

        </div>

        <div class="product-card">

            <h3>Total Products</h3>

            <h2><?php echo $total_products; ?></h2>

        </div>

    </div>

</section>

<section class="products">

    <h2>Sales Report</h2>

    <div class="product-container">

        <?php while ($row = $sales->fetch_assoc()) { ?>

            <div class="product-card">

                <h3>
                    Order #<?php echo $row['order_id']; ?>
                </h3>

                <p>
                    Customer:
                    <?php echo $row['customer_name']; ?>
                </p>

                <p>
                    Product:
                    <?php echo $row['product_name']; ?>
                </p>

                <p>
                    Category:
                    <?php echo $row['category_name']; ?>
                </p>

                <p>
                    Quantity:
                    <?php echo $row['quantity']; ?>
                </p>

                <p>
                    Unit Price:
                    ৳<?php echo $row['unit_price']; ?>
                </p>

                <h4>
                    Subtotal:
                    ৳<?php echo $row['subtotal']; ?>
                </h4>

            </div>

        <?php } ?>

    </div>

</section>

<footer>

    <p>© 2026 Chonde Saj | BI Dashboard</p>

</footer>

</body>

</html>