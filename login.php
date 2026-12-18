<?php

session_start();

include "db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM customers WHERE email = '$email'";

    $result = $conn->query($sql);

    if ($result->num_rows == 1) {

        $customer = $result->fetch_assoc();

        if (password_verify($password, $customer['password'])) {

            $_SESSION['customer_id'] = $customer['customer_id'];
            $_SESSION['customer_name'] = $customer['name'];

            header("Location: index.php");
            exit();

        } else {

            $message = "Incorrect password.";

        }

    } else {

        $message = "Account not found.";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Login - Chonde Saj</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Chonde Saj</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="register.php">Register</a>
    </nav>

</header>

<section class="products">

    <div class="product-card">

        <h2>Customer Login</h2>

        <br>

        <p><?php echo $message; ?></p>

        <br>

        <form method="POST">

            <label>Email</label>
            <br>

            <input type="email" name="email" required>

            <br><br>

            <label>Password</label>
            <br>

            <input type="password" name="password" required>

            <br><br>

            <button type="submit" name="login" class="btn">
                Login
            </button>

        </form>

        <br>

        <p>
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>

</section>

<footer>

    <p>© 2026 Chonde Saj | Online Fashion Store</p>

</footer>

</body>

</html>