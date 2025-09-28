<?php
session_start();
require '../includes/db_connect.php';
require '../includes/functions.php';

if (!isUserLoggedIn()) {
    redirect('index.php');
}

$product_id = $_GET['id'] ?? 0;

// Get product details with primary image
$stmt = $pdo->prepare("
    SELECT p.*, pi.image_path as primary_image 
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    WHERE p.id = ?
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// Get all product images
$stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
$stmt->execute([$product_id]);
$images = $stmt->fetchAll();

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = (int)$_POST['quantity'];
    
    // Get user's cart
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart = $stmt->fetch();
    
    if ($cart) {
        // Check if product already in cart
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
        $stmt->execute([$cart['id'], $product_id]);
        $existing_item = $stmt->fetch();
        
        if ($existing_item) {
            // Update quantity
            $new_quantity = $existing_item['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
            $stmt->execute([$new_quantity, $existing_item['id']]);
        } else {
            // Add new item
            $stmt = $pdo->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$cart['id'], $product_id, $quantity]);
        }
        
        $success = "Product added to cart!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($product['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .product-container { display: flex; gap: 30px; margin-top: 20px; }
        .product-images { flex: 1; }
        .product-details { flex: 1; }
        .main-image { width: 100%; height: 400px; object-fit: contain; margin-bottom: 10px; }
        .thumbnail-container { display: flex; gap: 10px; flex-wrap: wrap; }
        .thumbnail { width: 80px; height: 80px; object-fit: cover; cursor: pointer; border: 2px solid #ddd; }
        .thumbnail.active { border-color: #4CAF50; }
        .product-price { font-size: 1.5em; color: green; margin: 15px 0; }
        .nav-links { display: flex; gap: 15px; }
        .success { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <div class="nav-links">
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | 
            <a href="products.php">Products</a> | 
            <a href="cart.php">View Cart</a> | 
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <div class="product-container">
        <div class="product-images">
            <img id="mainImage" src="http://localhost:8000/test/admin/<?= $images[0]['image_path'] ?? '' ?>" class="main-image">
            
            <?php if (count($images) > 1): ?>
                <div class="thumbnail-container">
                    <?php foreach ($images as $index => $image): ?>
                        <img src="http://localhost:8000/test/admin/<?= $image['image_path'] ?>" 
                             class="thumbnail <?= $index === 0 ? 'active' : '' ?>" 
                             onclick="changeImage(this, '../<?= $image['image_path'] ?>')">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="product-details">
            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
            <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            
            <form method="post" class="mt-4">
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" style="width: 100px;">
                </div>
                <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
            </form>
        </div>
    </div>

    <script>
        function changeImage(thumb, src) {
            // Update main image
            document.getElementById('mainImage').src = src;
            
            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
        }
    </script>
</body>
</html>