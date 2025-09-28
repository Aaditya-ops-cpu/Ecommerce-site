<?php
session_start();
require '../includes/db_connect.php';
require '../includes/functions.php';

if (!isAdminLoggedIn()) {
    redirect('index.php');
}

$success = $error = '';
$product = ['id' => '', 'name' => '', 'price' => '', 'description' => ''];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_product'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        
        if (empty($_POST['id'])) {
            // Add new product
            $stmt = $pdo->prepare("INSERT INTO products (name, price, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $price, $description]);
            $product_id = $pdo->lastInsertId();
            $success = "Product added successfully!";
        } else {
            // Update existing product
            $product_id = $_POST['id'];
            $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $price, $description, $product_id]);
            $success = "Product updated successfully!";
        }
        
        // Handle image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $uploaded_images = [];
            
            // Loop through each uploaded file
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $image_path = uploadImage([
                        'name' => $_FILES['images']['name'][$key],
                        'tmp_name' => $tmp_name,
                        'error' => $_FILES['images']['error'][$key]
                    ]);
                    
                    if ($image_path) {
                        // First image is set as primary
                        $is_primary = empty($uploaded_images) ? 1 : 0;
                        $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)");
                        $stmt->execute([$product_id, $image_path, $is_primary]);
                        $uploaded_images[] = $image_path;
                    }
                }
            }
            
            if (!empty($uploaded_images)) {
                $success .= " ".count($uploaded_images)." images uploaded.";
            }
        }
    }
} elseif (isset($_GET['action'])) {
    if ($_GET['action'] === 'edit' && isset($_GET['id'])) {
        // Edit product
        $id = $_GET['id'];
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
    } elseif ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        // Delete product
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Product deleted successfully!";
    } elseif ($_GET['action'] === 'delete_image' && isset($_GET['image_id'])) {
        // Delete product image
        $image_id = $_GET['image_id'];
        
        // Get image path first
        $stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE id = ?");
        $stmt->execute([$image_id]);
        $image = $stmt->fetch();
        
        if ($image) {
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM product_images WHERE id = ?");
            $stmt->execute([$image_id]);
            
            // Delete file
            if (file_exists($image['image_path'])) {
                unlink($image['image_path']);
            }
            
            $success = "Image deleted successfully!";
        }
    } elseif ($_GET['action'] === 'set_primary' && isset($_GET['image_id'])) {
        // Set image as primary
        $image_id = $_GET['image_id'];
        
        // Get product ID first
        $stmt = $pdo->prepare("SELECT product_id FROM product_images WHERE id = ?");
        $stmt->execute([$image_id]);
        $image = $stmt->fetch();
        
        if ($image) {
            // Reset all primary flags for this product
            $stmt = $pdo->prepare("UPDATE product_images SET is_primary = 0 WHERE product_id = ?");
            $stmt->execute([$image['product_id']]);
            
            // Set the selected image as primary
            $stmt = $pdo->prepare("UPDATE product_images SET is_primary = 1 WHERE id = ?");
            $stmt->execute([$image_id]);
            
            $success = "Primary image set successfully!";
        }
    }
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();

// Function to get product images
function getProductImages($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .menu { display: flex; gap: 15px; margin-bottom: 20px; }
        .menu a { padding: 8px 15px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
        .product-form, .product-list { margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        textarea { height: 100px; }
        button { padding: 8px 15px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .success { color: green; margin-bottom: 15px; }
        .error { color: red; margin-bottom: 15px; }
        .product-image { max-width: 100px; max-height: 100px; }
        .image-gallery { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .image-gallery img { max-width: 80px; max-height: 80px; object-fit: cover; }
        .image-container { position: relative; margin: 5px; }
        .image-actions { position: absolute; bottom: 5px; left: 0; right: 0; display: flex; justify-content: center; gap: 5px; }
        .primary-badge { position: absolute; top: 5px; right: 5px; background: green; color: white; padding: 2px 5px; border-radius: 3px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Manage Products</h1>
        <div>
            Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?> | 
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="menu">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Manage Products</a>
    </div>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <!-- Product Form -->
    <div class="product-form">
        <h2><?= empty($product['id']) ? 'Add New' : 'Edit' ?> Product</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">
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
                <label>Product Images:</label>
                <input type="file" name="images[]" multiple>
                <small>You can select multiple images (first image will be set as primary)</small>
            </div>
            
            <?php if (!empty($product['id'])): ?>
                <h3>Current Images</h3>
                <div class="image-gallery">
                    <?php foreach (getProductImages($pdo, $product['id']) as $image): ?>
                        <div class="image-container">
                            <img src="<?= $image['image_path'] ?>" class="product-image">
                            <?php if ($image['is_primary']): ?>
                                <span class="primary-badge">Primary</span>
                            <?php endif; ?>
                            <div class="image-actions">
                                <?php if (!$image['is_primary']): ?>
                                    <a href="products.php?action=set_primary&image_id=<?= $image['id'] ?>&id=<?= $product['id'] ?>" class="btn btn-sm btn-success">Set Primary</a>
                                <?php endif; ?>
                                <a href="products.php?action=delete_image&image_id=<?= $image['id'] ?>&id=<?= $product['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this image?')">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <button type="submit" name="save_product">Save Product</button>
        </form>
    </div>

    <!-- Products List -->
    <div class="product-list">
        <h2>Product List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Images</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td>$<?= number_format($p['price'], 2) ?></td>
                        <td>
                            <?php 
                            $images = getProductImages($pdo, $p['id']);
                            if (!empty($images)): ?>
                                <div class="image-gallery">
                                    <?php foreach ($images as $image): ?>
                                        <img src="<?= $image['image_path'] ?>" class="product-image">
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                No images
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="products.php?action=edit&id=<?= $p['id'] ?>">Edit</a> | 
                            <a href="products.php?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>