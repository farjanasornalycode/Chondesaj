<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Admin Dashboard - Chonde Saj</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Chonde Saj Admin Panel</h1>

    <p>
        Welcome, <?php echo $_SESSION['admin_name']; ?>
    </p>

    <nav>

        <a href="admin_dashboard.php">Dashboard</a>

        <a href="admin_products.php">Products</a>

        <a href="admin_orders.php">Orders</a>

        <a href="admin_reports.php">Reports</a>

        <a href="admin_logout.php">Logout</a>

    </nav>

</header>

<section class="products">

    <h2>Admin Dashboard</h2>

    <div class="product-container">

        <div class="product-card">

            <h3>Manage Products</h3>

            <p>Add, edit and delete products.</p>

            <br>

            <a href="admin_products.php" class="btn">
                Manage Products
            </a>

        </div>

        <div class="product-card">

            <h3>Manage Orders</h3>

            <p>View customer orders and update status.</p>

            <br>

            <a href="admin_orders.php" class="btn">
                Manage Orders
            </a>

        </div>

        <div class="product-card">

            <h3>BI Reports</h3>

            <p>View sales and business intelligence reports.</p>

            <br>

            <a href="admin_reports.php" class="btn">
                View Reports
            </a>

        </div>

    </div>

</section>

<footer>

    <p>© 2026 Chonde Saj | Admin Panel</p>

</footer>

</body>

</html>