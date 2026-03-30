<?php
$pageTitle = 'Manage Products - Admin';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireAdmin();

$db = new Database();
$conn = $db->getConnection();

$message = '';
$messageType = '';

// Handle delete product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $productId = intval($_POST['product_id']);
    
    // Get product to delete image
    $product = getProductById($productId);
    
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    if ($stmt->execute([$productId])) {
        // Delete associated image
        if ($product && $product['image_path']) {
            deleteProductImage($product['image_path']);
        }
        $message = 'Product deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Failed to delete product';
        $messageType = 'error';
    }
}

// Get all products
$stmt = $conn->query("SELECT * FROM products ORDER BY upload_date DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Products</h1>
    </div>
    
    <div class="admin-nav">
        <a href="./dashboard.php">Dashboard</a>
        <a href="./products.php" class="active">Manage Products</a>
        <a href="./users.php">Manage Users</a>
        <a href="./orders.php">Manage Orders</a>
        <a href="./add_product.php">Add Product</a>
    </div>
    
    <div class="admin-section">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2>All Products</h2>
            <a href="./add_product.php" class="btn">Add New Product</a>
        </div>
        
        <?php if ($message): ?>
            <div style="background: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                <p><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (empty($products)): ?>
            <p>No products found.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Condition</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?php 
                                $imagePath = getImagePath($product['image_path']);
                                if (strpos($imagePath, '/placeholder.svg') === 0): ?>
                                    <img src="<?php echo $imagePath; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php elseif ($imagePath && file_exists(__DIR__ . '/' . $imagePath)): ?>
                                    <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php else: ?>
                                    <img src="/placeholder.svg?height=50&width=50&text=<?php echo urlencode($product['name']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php endif; ?>
                            </td>
                            <td><?php echo $product['product_id']; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['brand']); ?></td>
                            <td><?php echo htmlspecialchars($product['category']); ?></td>
                            <td><?php echo htmlspecialchars($product['size']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($product['condition_status']); ?></td>
                            <td style="text-transform: capitalize;"><?php echo htmlspecialchars($product['status']); ?></td>
                            <td>
                                <a href="./edit_product.php?id=<?php echo $product['product_id']; ?>" 
                                   class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.8rem; margin-right: 0.5rem;">Edit</a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                    <button type="submit" name="delete_product" 
                                            class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"
                                            onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
