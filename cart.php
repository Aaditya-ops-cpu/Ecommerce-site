<?php
include 'login.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .login-form, .products, .cart { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
        .product, .cart-item { margin: 10px 0; padding: 10px; background: #f9f9f9; }
        button, input[type="submit"] { padding: 5px 10px; cursor: pointer; }
        .error { color: red; }
        .user-info { float: right; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['logged_in'])): ?>
    <div class="login-form">
        <h1>Login</h1>
        <?php if (isset($login_error)): ?>
            <p class="error"><?= $login_error ?></p>
        <?php endif; ?>
        <form method="post">
            <p>
                <label>Username:</label><br>
                <input type="text" name="username" required>
            </p>
            <p>
                <label>Password:</label><br>
                <input type="password" name="password" required>
            </p>
            <input type="submit" name="login" value="Login">
        </form>
    </div>

<?php else: ?>
    <div class="user-info">
        Welcome, <?= $_SESSION['username'] ?> | <a href="?logout=1"><button>Logout</button></a>
    </div>
    
    <h1>Shopping Cart</h1>
    
    <div class="products">
        <h2>Products</h2>
        <?php foreach ($products as $id => $product): ?>
            <div class="product">
                <h3><?= $product['name'] ?></h3>
                <p>Rs.<?= number_format($product['price'], 2) ?></p>
                <form method="post">
                    <input type="hidden" name="add" value="<?= $id ?>">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="cart">
        <h2>Your Cart</h2>
        <?php if (empty($_SESSION['cart'])): ?>
            <p>Your cart is empty</p>
        <?php else: ?>
            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <div class="cart-item">
                    <h3><?= $item['name'] ?></h3>
                    <p>Price: $<?= number_format($item['price'], 2) ?></p>
                    <p>Qty: <?= $item['qty'] ?></p>
                    <p>Subtotal: $<?= number_format($item['price'] * $item['qty'], 2) ?></p>
                    <form method="post">
                        <input type="hidden" name="remove" value="<?= $id ?>">
                        <button type="submit">Remove</button>
                    </form>
                </div>
            <?php endforeach; ?>
            <h3>Total: $<?= number_format($total, 2) ?></h3>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>