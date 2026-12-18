<?php

session_start();

include "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['add_product'])) {

    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $sku = $_POST['sku'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'];

    $sql = "INSERT INTO products
            (product_name, category_id, sku, price, stock, description)
            VALUES
            ('$product_name', $category_id, '$sku', $price, $stock, '$description')";

    if ($conn->query($sql)) {
        $message = "Product added successfully.";
    } else {
        $message = "Failed to add product.";
    }
}

if (isset($_GET['delete'])) {

    $product_id = intval($_GET['delete']);

    $sql = "DELETE FROM products
            WHERE product_id = $product_id";

    if ($conn->query($sql)) {
        $message = "Product deleted successfully.";
    } else {
        $message = "Product cannot be deleted because it may have orders.";
    }
}

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name"
);

$products = $conn->query(
    "SELECT p.*, c.category_name
     FROM products p
     JOIN categories c
     ON p.category_id = c.category_id
     ORDER BY p.product_id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Manage Products - Chonde Saj</title>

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

    <h2>Add New Product</h2>

    <p><?php echo $message; ?></p>

    <br>

    <div class="product-card">

        <form method="POST">

            <label>Product Name</label>
            <br>
            <input type="text" name="product_name" required>

            <br><br>

            <label>Category</label>
            <br>

            <select name="category_id" required>

                <option value="">Select Category</option>

                <?php while ($category = $categories->fetch_assoc()) { ?>

                    <option value="<?php echo $category['category_id']; ?>">

                        <?php echo $category['category_name']; ?>

                    </option>

                <?php } ?>

            </select>

            <br><br>

            <label>SKU</label>
            <br>
            <input type="text" name="sku" required>

            <br><br>

            <label>Price</label>
            <br>
            <input type="number" step="0.01" name="price" required>

            <br><br>

            <label>Stock</label>
            <br>
            <input type="number" name="stock" min="0" required>

            <br><br>

            <label>Description</label>
            <br>
            <textarea name="description" rows="4"></textarea>

            <br><br>

            <button type="submit"
                    name="add_product"
                    class="btn">

                Add Product

            </button>

        </form>

    </div>

</section>

<section class="products">

    <h2>All Products</h2>

    <div class="product-container">

        <?php while ($product = $products->fetch_assoc()) { ?>

            <div class="product-card">

                <h3>
                    <?php echo $product['product_name']; ?>
                </h3>

                <p>
                    Category:
                    <?php echo $product['category_name']; ?>
                </p>

                <p>
                    SKU: <?php echo $product['sku']; ?>
                </p>

                <p>
                    Price: ৳<?php echo $product['price']; ?>
                </p>

                <p>
                    Stock: <?php echo $product['stock']; ?>
                </p>

                <br>

                <a class="btn"
                   href="admin_products.php?delete=<?php echo $product['product_id']; ?>"
                   onclick="return confirm('Delete this product?')">

                    Delete

                </a>

            </div>

        <?php } ?>

    </div>

</section>

</body>

</html>