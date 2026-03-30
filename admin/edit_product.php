<?php
$pageTitle = 'Edit Product - Admin';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireAdmin();

$productId = intval($_GET['id'] ?? 0);
$product = getProductById($productId);

if (!$product) {
    header('Location: ./products.php');
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel'])) {
        header('Location: ./products.php');
        exit();
    }
    
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $size = sanitizeInput($_POST['size'] ?? '');
    $condition = sanitizeInput($_POST['condition'] ?? '');
    $brand = sanitizeInput($_POST['brand'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    $stockQuantity = intval($_POST['stock_quantity'] ?? 1);
    $status = sanitizeInput($_POST['status'] ?? 'active');
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Product name is required';
    }
    
    if ($price <= 0) {
        $errors[] = 'Price must be greater than 0';
    }
    
    if (empty($size)) {
        $errors[] = 'Size is required';
    }
    
    if (empty($condition)) {
        $errors[] = 'Condition is required';
    }
    
    if (empty($brand)) {
        $errors[] = 'Brand is required';
    }
    
    if (empty($category)) {
        $errors[] = 'Category is required';
    }
    
    // Handle image upload
    $imagePath = $product['image_path']; // Keep existing image by default
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        try {
            $newImagePath = uploadProductImage($_FILES['product_image']);
            // Delete old image if new one uploaded successfully
            if ($imagePath) {
                deleteProductImage($imagePath);
            }
            $imagePath = $newImagePath;
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    
    if (empty($errors)) {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("
            UPDATE products 
            SET name = ?, description = ?, price = ?, size = ?, condition_status = ?, 
                brand = ?, category = ?, stock_quantity = ?, status = ?, image_path = ?
            WHERE product_id = ?
        ");
        
        if ($stmt->execute([$name, $description, $price, $size, $condition, $brand, $category, $stockQuantity, $status, $imagePath, $productId])) {
            header('Location: ./products.php?updated=1');
            exit();
        } else {
            $errors[] = 'Failed to update product';
        }
    }
}
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Edit Product</h1>
    </div>
    
    <div class="admin-nav">
        <a href="./dashboard.php">Dashboard</a>
        <a href="./products.php">Manage Products</a>
        <a href="./users.php">Manage Users</a>
        <a href="./orders.php">Manage Orders</a>
        <a href="./add_product.php">Add Product</a>
    </div>
    
    <div style="display: flex; justify-content: center; width: 1050px; padding: 0 20px;">
        <div class="admin-section" style="width: 100%">
        <?php if (!empty($errors)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" data-validate style="width: 100%">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" required 
                       value="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="product_image">Product Image</label>
                <?php if ($product['image_path']): ?>
                    <div style="margin-bottom: 0.5rem;">
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                             alt="Current product image" 
                             style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;">
                        <p style="font-size: 0.9rem; color: #666;">Current image</p>
                    </div>
                <?php endif; ?>
                <input type="file" id="product_image" name="product_image" accept="image/*">
                <small style="color: #666;">Leave empty to keep current image. Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="price">Price *</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required 
                           value="<?php echo $product['price']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="size">Size *</label>
                    <input type="text" id="size" name="size" required 
                           value="<?php echo htmlspecialchars($product['size']); ?>">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="condition">Condition *</label>
                    <select id="condition" name="condition" required>
                        <option value="">Select Condition</option>
                        <option value="Excellent" <?php echo $product['condition_status'] === 'Excellent' ? 'selected' : ''; ?>>Excellent</option>
                        <option value="Good" <?php echo $product['condition_status'] === 'Good' ? 'selected' : ''; ?>>Good</option>
                        <option value="Fair" <?php echo $product['condition_status'] === 'Fair' ? 'selected' : ''; ?>>Fair</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="brand">Brand *</label>
                    <input type="text" id="brand" name="brand" required 
                           value="<?php echo htmlspecialchars($product['brand']); ?>">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="Jackets" <?php echo $product['category'] === 'Jackets' ? 'selected' : ''; ?>>Jackets</option>
                        <option value="Dresses" <?php echo $product['category'] === 'Dresses' ? 'selected' : ''; ?>>Dresses</option>
                        <option value="Shoes" <?php echo $product['category'] === 'Shoes' ? 'selected' : ''; ?>>Shoes</option>
                        <option value="Sweaters" <?php echo $product['category'] === 'Sweaters' ? 'selected' : ''; ?>>Sweaters</option>
                        <option value="Accessories" <?php echo $product['category'] === 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                        <option value="Pants" <?php echo $product['category'] === 'Pants' ? 'selected' : ''; ?>>Pants</option>
                        <option value="Shirts" <?php echo $product['category'] === 'Shirts' ? 'selected' : ''; ?>>Shirts</option>
                        <option value="Skirts" <?php echo $product['category'] === 'Skirts' ? 'selected' : ''; ?>>Skirts</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="stock_quantity">Stock Quantity</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" min="1" 
                           value="<?php echo $product['stock_quantity']; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn" style="flex: 1;">Update Product</button>
                <button type="submit" name="cancel" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
