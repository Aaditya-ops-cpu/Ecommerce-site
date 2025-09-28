<?php
session_start();
require '../includes/db_connect.php';
require '../includes/functions.php';

if (!isUserLoggedIn()) {
    redirect('index.php');
}

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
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

// Get all products with their primary image
$products = $pdo->query("
    SELECT p.*, pi.image_path 
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
    ORDER BY p.created_at DESC
")->fetchAll();

// Function to get all images for a product
function getProductImages($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .product-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .product-card { border: 1px solid #ddd; border-radius: 5px; padding: 15px; }
        .product-image { max-width: 100%; height: 150px; object-fit: cover; }
        .product-name { font-weight: bold; margin: 10px 0; }
        .product-price { color: green; margin-bottom: 10px; }
        .add-to-cart-form { display: flex; gap: 10px; }
        input[type="number"] { width: 50px; }
        button { padding: 5px 10px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .success { color: green; margin-bottom: 15px; }
        .nav-links { display: flex; gap: 15px; }
        .image-slider { position: relative; height: 150px; overflow: hidden; margin-bottom: 10px; }
        .slider-image { position: absolute; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 0.5s; }
        .slider-image.active { opacity: 1; }
        .slider-nav { position: absolute; bottom: 5px; left: 0; right: 0; display: flex; justify-content: center; gap: 5px; }
        .slider-dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,0.5); cursor: pointer; }
        .slider-dot.active { background: white; }
        .no-image { height: 150px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Products</h1>
        <div class="nav-links">
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?> | 
            <a href="cart.php">View Cart</a> | 
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <div class="product-list">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="image-slider">
                    <?php 
                    $images = getProductImages($pdo, $product['id']);
                    if (!empty($images)): ?>
                        <?php foreach ($images as $index => $image): ?>
                            <img src="http://localhost:8000/test/admin/<?= htmlspecialchars($image['image_path']) ?>" 
                                 class="slider-image <?= $index === 0 ? 'active' : '' ?>" 
                                 data-index="<?= $index ?>"
                                 alt="<?= htmlspecialchars($product['name']) ?>">
                        <?php endforeach; ?>
                        <?php if (count($images) > 1): ?>
                            <div class="slider-nav">
                                <?php foreach ($images as $index => $image): ?>
                                    <div class="slider-dot <?= $index === 0 ? 'active' : '' ?>" 
                                         data-index="<?= $index ?>"></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-image">No Image Available</div>
                    <?php endif; ?>
                </div>
                <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>
                <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                <div class="product-description"><?= htmlspecialchars($product['description']) ?></div>
                <form method="post" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        // Improved image slider functionality
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.image-slider').forEach(slider => {
                const images = slider.querySelectorAll('.slider-image');
                const dots = slider.querySelectorAll('.slider-dot');
                
                if (images.length > 1) {
                    let currentIndex = 0;
                    let interval;
                    
                    function showImage(index) {
                        // Validate index
                        if (index < 0) index = images.length - 1;
                        if (index >= images.length) index = 0;
                        
                        // Update display
                        images.forEach(img => img.classList.remove('active'));
                        dots.forEach(dot => dot.classList.remove('active'));
                        
                        images[index].classList.add('active');
                        if (dots.length > 0) dots[index].classList.add('active');
                        currentIndex = index;
                    }
                    
                    // Dot navigation
                    dots.forEach((dot, index) => {
                        dot.addEventListener('click', () => {
                            showImage(index);
                            resetInterval();
                        });
                    });
                    
                    function startInterval() {
                        interval = setInterval(() => {
                            showImage((currentIndex + 1) % images.length);
                        }, 3000);
                    }
                    
                    function resetInterval() {
                        clearInterval(interval);
                        startInterval();
                    }
                    
                    startInterval();
                    
                    // Pause on hover
                    slider.addEventListener('mouseenter', () => clearInterval(interval));
                    slider.addEventListener('mouseleave', startInterval);
                }
            });
        });
    </script>
</body>
</html>