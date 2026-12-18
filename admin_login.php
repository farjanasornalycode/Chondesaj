<?php

session_start();

include "db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE email = '$email'";

    $result = $conn->query($sql);

    if ($result->num_rows == 1) {

        $admin = $result->fetch_assoc();

        if ($password == $admin['password']) {

            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['name'];

            header("Location: admin_dashboard.php");
            exit();

        } else {

            $message = "Incorrect password.";

        }

    } else {

        $message = "Admin account not found.";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Admin Login - Chonde Saj</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<header>

    <h1>Chonde Saj</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
    </nav>

</header>

<section class="products">

    <div class="product-card">

        <h2>Admin Login</h2>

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
                Admin Login
            </button>

        </form>

    </div>

</section>

</body>

</html>