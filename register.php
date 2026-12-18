<?php

include "db.php";

$message = "";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = $_POST['address'];

    $sql = "INSERT INTO customers
            (name, email, phone, password, address)
            VALUES
            ('$name', '$email', '$phone', '$password', '$address')";

    if ($conn->query($sql)) {

        $message = "Registration successful! You can login now.";

    } else {

        $message = "Registration failed. Email or phone may already exist.";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Register - Chonde Saj</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Chonde Saj</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="login.php">Login</a>
    </nav>

</header>

<section class="products">

    <div class="product-card">

        <h2>Create Account</h2>

        <br>

        <p><?php echo $message; ?></p>

        <br>

        <form method="POST">

            <label>Name</label>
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

            <label>Password</label>
            <br>
            <input type="password" name="password" required>

            <br><br>

            <label>Address</label>
            <br>
            <textarea name="address" rows="4"></textarea>

            <br><br>

            <button type="submit" name="register" class="btn">
                Register
            </button>

        </form>

        <br>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</section>

</body>

</html>