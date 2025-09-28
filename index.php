<?php
session_start();
require 'db_connect.php'; // Database connection file

// Handle login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
    } else {
        $login_error = "Invalid username or password";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Cart operations (only if logged in)
if (isset($_SESSION['user_id'])) {
    // Add to cart
    if (isset($_POST['add_to_cart'])) {
        $product_id = (int)$_POST['product_id'];
        $user_id = $_SESSION['user_id'];
        
        // Check if product already in cart
        $stmt = $pdo->prepare("SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        $existing_item = $stmt->fetch();
        
        if ($existing_item) {
            // Update quantity
            $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?");
            $stmt->execute([$existing_item['id']]);
        } else {
            // Add new item
            $stmt = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $stmt->execute([$user_id, $product_id]);
        }
    }
    
    // Remove from cart
    if (isset($_GET['remove_from_cart'])) {
        $item_id = (int)$_GET['remove_from_cart'];
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
        $stmt->execute([$item_id, $_SESSION['user_id']]);
    }
    
    // Get cart items with product details
    $stmt = $pdo->prepare("
        SELECT ci.*, p.name, p.price 
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_items = $stmt->fetchAll();
    
    // Calculate total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}

// Get all products
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .products, .cart { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin: 20px 0; }
        .product, .cart-item { border: 1px solid #ddd; padding: 15px; border-radius: 5px; }
        .product h3, .cart-item h3 { margin-top: 0; }
        .product-price { font-weight: bold; color: #e63946; font-size: 1.2em; margin: 10px 0; }
        button { background: #4CAF50; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #45a049; }
        .login-form { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .error { color: red; }
        .cart-summary { margin-top: 20px; padding: 15px; background: #f9f9f9; border-radius: 5px; }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['user_id'])): ?>
    <!-- Login Form -->
    <div class="login-form">
        <h1>Login</h1>
        <?php if (isset($login_error)): ?>
            <p class="error"><?= $login_error ?></p>
        <?php endif; ?>
        <form method="post">
            <div>
                <label>Username:</label>
                <input type="text" name="username" required style="width: 100%; padding: 8px; margin: 5px 0 15px;">
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" required style="width: 100%; padding: 8px; margin: 5px 0 15px;">
            </div>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

<?php else: ?>
    <!-- Shopping Cart Interface -->
    <div class="header">
        <h1>PHP Shopping Cart</h1>
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | 
            <a href="?logout">Logout</a>
        </div>
    </div>

    <!-- Products List -->
    <h2>Products</h2>
    <div class="products">
        <?php foreach ($products as $product): ?>
            <div class="product">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Shopping Cart -->
    <h2>Your Cart</h2>
    <?php if (empty($cart_items)): ?>
        <p>Your cart is empty</p>
    <?php else: ?>
        <div class="cart">
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <h3><?= htmlspecialchars($item['name']) ?></h3>
                    <div class="product-price">$<?= number_format($item['price'], 2) ?></div>
                    <p>Quantity: <?= $item['quantity'] ?></p>
                    <p>Subtotal: $<?= number_format($item['price'] * $item['quantity'], 2) ?></p>
                    <a href="?remove_from_cart=<?= $item['id'] ?>">
                        <button>Remove</button>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="cart-summary">
            <h3>Total: $<?= number_format($total, 2) ?></h3>
            <button>Proceed to Checkout</button>
        </div>
    <?php endif; ?>
<?php endif; ?>

</body>
</html>