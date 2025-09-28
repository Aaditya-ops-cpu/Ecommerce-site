<?php
session_start();
require '../includes/db_connect.php';
require '../includes/functions.php';

if (!isUserLoggedIn()) {
    redirect('index.php');
}

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        // Update quantities
        foreach ($_POST['quantities'] as $item_id => $quantity) {
            $quantity = (int)$quantity;
            if ($quantity > 0) {
                $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
                $stmt->execute([$quantity, $item_id]);
            } else {
                // Remove item if quantity is 0
                $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ?");
                $stmt->execute([$item_id]);
            }
        }
        $success = "Cart updated successfully!";
    } elseif (isset($_POST['remove_item'])) {
        $item_id = (int)$_POST['item_id'];
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ?");
        $stmt->execute([$item_id]);
        $success = "Item removed from cart!";
    } elseif (isset($_POST['checkout'])) {
        // Handle checkout (you can expand this with payment processing)
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = (SELECT id FROM carts WHERE user_id = ?)");
        $stmt->execute([$_SESSION['user_id']]);
        $success = "Checkout completed! Your cart has been cleared.";
    }
}

// Get cart items with product details
$stmt = $pdo->prepare("
    SELECT ci.id as item_id, ci.quantity, p.id as product_id, p.name, p.price, pi.image_path
    FROM cart_items ci
    JOIN products p ON ci.product_id = p.id
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE ci.cart_id = (SELECT id FROM carts WHERE user_id = ?)
");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.10; // Example 10% tax
$total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Shopping Cart</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .cart-container { display: flex; gap: 30px; margin-top: 20px; }
        .cart-items { flex: 2; }
        .cart-summary { flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .product-image { width: 80px; height: 80px; object-fit: cover; }
        .quantity-input { width: 60px; text-align: center; }
        .summary-card { padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .summary-total { font-weight: bold; font-size: 1.2em; border-top: 1px solid #ddd; padding-top: 10px; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 4px; cursor: pointer; }
        .btn-primary { background: #4CAF50; color: white; border: none; }
        .btn-danger { background: #f44336; color: white; border: none; }
        .btn-checkout { background: #2196F3; color: white; border: none; width: 100%; padding: 12px; font-size: 1.1em; }
        .nav-links { display: flex; gap: 15px; }
        .success { color: green; margin-bottom: 15px; }
        .empty-cart { text-align: center; padding: 40px; border: 1px dashed #ddd; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Your Shopping Cart</h1>
        <div class="nav-links">
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | 
            <a href="products.php">Continue Shopping</a> | 
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <div class="cart-container">
        <?php if (!empty($cart_items)): ?>
            <div class="cart-items">
                <form method="post">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 15px;">
                                            <?php if ($item['image_path']): ?>
                                                <img src="http://localhost:8000/test/admin/<?= $item['image_path'] ?>" class="product-image">
                                            <?php else: ?>
                                                <div style="width: 80px; height: 80px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                                    No Image
                                                </div>
                                            <?php endif; ?>
                                            <div><?= htmlspecialchars($item['name']) ?></div>
                                        </div>
                                    </td>
                                    <td>$<?= number_format($item['price'], 2) ?></td>
                                    <td>
                                        <input type="hidden" name="quantities[<?= $item['item_id'] ?>]" value="0">
                                        <input type="number" name="quantities[<?= $item['item_id'] ?>]" 
                                               value="<?= $item['quantity'] ?>" min="0" class="quantity-input">
                                    </td>
                                    <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                                    <td>
                                        <button type="submit" name="remove_item" value="<?= $item['item_id'] ?>" class="btn btn-danger">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div style="text-align: right; margin-top: 20px;">
                        <button type="submit" name="update_cart" class="btn btn-primary">Update Cart</button>
                    </div>
                </form>
            </div>

            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>$<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (10%):</span>
                        <span>$<?= number_format($tax, 2) ?></span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total:</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <form method="post" style="margin-top: 20px;">
                        <button type="submit" name="checkout" class="btn btn-checkout">Proceed to Checkout</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart" style="width: 100%;">
                <h2>Your cart is empty</h2>
                <p>You haven't added any items to your cart yet.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>