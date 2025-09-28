<?php
session_start();
require 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Get product details
$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: admin_products.php");
    exit();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Handle image update
    $image_path = $product['image_path'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Delete old image if exists
        if ($image_path && file_exists($image_path)) {
            unlink($image_path);
        }
        
        // Upload new image
        $upload_dir = 'uploads/';
        $image_name = basename($_FILES['image']['name']);
        $target_path = $upload_dir . uniqid() . '_' . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $image_path = $target_path;
        }
    }
    
    $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ?, image_path = ? WHERE id = ?");
    $stmt->execute([$name, $price, $description, $image_path, $id]);
    $success = "Product updated successfully!";
    
    // Refresh product data
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .product-form { padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        textarea { height: 100px; }
        button { padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .success { color: green; margin-bottom: 15px; }
        .product-image { max-width: 200px; max-height: 200px; display: block; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Edit Product</h1>
        <div>
            <a href="admin_products.php">Back to Products</a>
        </div>
    </div>

    <?php if (isset($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <div class="product-form">
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Price:</label>
                <input type="number" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Current Image:</label>
                <?php if ($product['image_path']): ?>
                    <img src="<?= $product['image_path'] ?>" class="product-image">
                <?php else: ?>
                    <p>No image uploaded</p>
                <?php endif; ?>
                <label>Update Image:</label>
                <input type="file" name="image">
            </div>
            <button type="submit" name="update_product">Update Product</button>
        </form>
    </div>
</body>
</html>