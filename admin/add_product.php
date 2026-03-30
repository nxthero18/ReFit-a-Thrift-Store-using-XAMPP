<?php
$pageTitle = 'Add Product - Admin';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireAdmin();

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $size = sanitizeInput($_POST['size'] ?? '');
    $condition = sanitizeInput($_POST['condition'] ?? '');
    $brand = sanitizeInput($_POST['brand'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    $stockQuantity = intval($_POST['stock_quantity'] ?? 1);
    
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
    $imagePath = null;
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        try {
            $imagePath = uploadProductImage($_FILES['product_image']);
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
    
    if (empty($errors)) {
        $db = new Database();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("
            INSERT INTO products (name, description, price, size, condition_status, brand, category, stock_quantity, image_path) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$name, $description, $price, $size, $condition, $brand, $category, $stockQuantity, $imagePath])) {
            $success = 'Product added successfully!';
            // Clear form
            $_POST = [];
        } else {
            $errors[] = 'Failed to add product';
            // Delete uploaded image if database insert failed
            if ($imagePath) {
                deleteProductImage($imagePath);
            }
        }
    }
}
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3>
            <i class="fas fa-cog"></i>
            Admin Panel
        </h3>
        <div class="admin-nav">
            <a href="./dashboard.php">
                <i class="fas fa-chart-line"></i>
                Dashboard
            </a>
            <a href="./products.php">
                <i class="fas fa-box"></i>
                Manage Products
            </a>
            <a href="./users.php">
                <i class="fas fa-users"></i>
                Manage Users
            </a>
            <a href="./orders.php">
                <i class="fas fa-shopping-bag"></i>
                Manage Orders
            </a>
            <a href="./add_product.php" class="active">
                <i class="fas fa-plus"></i>
                Add Product
            </a>
        </div>
    </div>
    
    <div class="admin-main">
        <div class="admin-header">
            <h1>
                <i class="fas fa-plus-circle"></i>
                Add New Product
            </h1>
            <p>Create a new product listing for the ReFit store</p>
        </div>
        
        <div class="admin-section">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <p><?php echo htmlspecialchars($success); ?></p>
                        <p><a href="./products.php" style="color: var(--success-green); text-decoration: none; font-weight: var(--font-weight-medium);">View All Products</a></p>
                    </div>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" data-validate class="product-form">
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="name">
                            <i class="fas fa-tag"></i>
                            Product Name *
                        </label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                               placeholder="Enter product name">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="description">
                            <i class="fas fa-align-left"></i>
                            Description
                        </label>
                        <textarea id="description" name="description" rows="4" 
                                  placeholder="Describe the product condition, style, and any notable features"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="product_image">
                            <i class="fas fa-image"></i>
                            Product Image
                        </label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="product_image" name="product_image" accept="image/*" class="file-input">
                            <label for="product_image" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose Image</span>
                            </label>
                        </div>
                        <small>Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">
                            <i class="fas fa-dollar-sign"></i>
                            Price *
                        </label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required 
                               value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                               placeholder="0.00">
                    </div>
                    
                    <div class="form-group">
                        <label for="size">
                            <i class="fas fa-ruler"></i>
                            Size *
                        </label>
                        <input type="text" id="size" name="size" required 
                               value="<?php echo htmlspecialchars($_POST['size'] ?? ''); ?>"
                               placeholder="e.g., M, L, 32, 9">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="condition">
                            <i class="fas fa-star"></i>
                            Condition *
                        </label>
                        <select id="condition" name="condition" required>
                            <option value="">Select Condition</option>
                            <option value="Excellent" <?php echo ($_POST['condition'] ?? '') === 'Excellent' ? 'selected' : ''; ?>>Excellent</option>
                            <option value="Good" <?php echo ($_POST['condition'] ?? '') === 'Good' ? 'selected' : ''; ?>>Good</option>
                            <option value="Fair" <?php echo ($_POST['condition'] ?? '') === 'Fair' ? 'selected' : ''; ?>>Fair</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="brand">
                            <i class="fas fa-copyright"></i>
                            Brand *
                        </label>
                        <input type="text" id="brand" name="brand" required 
                               value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>"
                               placeholder="e.g., Nike, H&M, Vintage">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">
                            <i class="fas fa-list"></i>
                            Category *
                        </label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Jackets" <?php echo ($_POST['category'] ?? '') === 'Jackets' ? 'selected' : ''; ?>>Jackets</option>
                            <option value="Dresses" <?php echo ($_POST['category'] ?? '') === 'Dresses' ? 'selected' : ''; ?>>Dresses</option>
                            <option value="Shoes" <?php echo ($_POST['category'] ?? '') === 'Shoes' ? 'selected' : ''; ?>>Shoes</option>
                            <option value="Sweaters" <?php echo ($_POST['category'] ?? '') === 'Sweaters' ? 'selected' : ''; ?>>Sweaters</option>
                            <option value="Accessories" <?php echo ($_POST['category'] ?? '') === 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                            <option value="Pants" <?php echo ($_POST['category'] ?? '') === 'Pants' ? 'selected' : ''; ?>>Pants</option>
                            <option value="Shirts" <?php echo ($_POST['category'] ?? '') === 'Shirts' ? 'selected' : ''; ?>>Shirts</option>
                            <option value="Skirts" <?php echo ($_POST['category'] ?? '') === 'Skirts' ? 'selected' : ''; ?>>Skirts</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_quantity">
                            <i class="fas fa-boxes"></i>
                            Stock Quantity
                        </label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="1" 
                               value="<?php echo htmlspecialchars($_POST['stock_quantity'] ?? '1'); ?>"
                               placeholder="1">
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-large">
                        <i class="fas fa-plus"></i>
                        Add Product
                    </button>
                    <a href="./products.php" class="btn btn-outline btn-large">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.product-form {
    max-width: none;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-lg);
    margin-bottom: var(--spacing-lg);
}

.form-row .form-group.full-width {
    grid-column: 1 / -1;
}

.file-upload-wrapper {
    position: relative;
    display: block;
}

.file-input {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.file-upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: var(--spacing-2xl);
    border: 2px dashed var(--neutral-border);
    border-radius: var(--radius-md);
    background: var(--accent-soft-beige);
    cursor: pointer;
    transition: var(--transition-normal);
    text-align: center;
}

.file-upload-label:hover {
    border-color: var(--primary-sage);
    background: rgba(139, 154, 122, 0.05);
}

.file-upload-label i {
    font-size: 2rem;
    color: var(--primary-sage);
    margin-bottom: var(--spacing-sm);
}

.file-upload-label span {
    color: var(--neutral-warm-gray);
    font-weight: var(--font-weight-medium);
}

.form-actions {
    display: flex;
    gap: var(--spacing-md);
    justify-content: center;
    margin-top: var(--spacing-2xl);
    padding-top: var(--spacing-xl);
    border-top: 1px solid var(--neutral-border);
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: var(--spacing-md);
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
