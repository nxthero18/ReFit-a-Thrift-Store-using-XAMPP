<?php
$pageTitle = 'Product Details - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

$productId = $_GET['id'] ?? 0;
$product = getProductById($productId);

if (!$product) {
    header('Location: ./products.php');
    exit();
}

$pageTitle = htmlspecialchars($product['name']) . ' - ReFit';

// Handle add to cart
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        $message = 'Please login to add items to cart';
        $messageType = 'error';
    } else {
        $quantity = intval($_POST['quantity'] ?? 1);
        $userId = getUserId();
        
        if (addToCart($userId, $productId, $quantity)) {
            $message = 'Product added to cart successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to add product to cart';
            $messageType = 'error';
        }
    }
}
?>

<div class="container">
    <?php if ($message): ?>
        <div style="background: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
            <p><?php echo htmlspecialchars($message); ?></p>
            <?php if ($messageType === 'success'): ?>
                <p><a href="./cart.php">View Cart</a> | <a href="./products.php">Continue Shopping</a></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin: 2rem 0;">
        <div class="product-image-large">
            <?php 
            $imagePath = getImagePath($product['image_path']);
            if (strpos($imagePath, '/placeholder.svg') === 0): ?>
                <img src="<?php echo $imagePath; ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     style="width:100%;height:400px;object-fit:cover;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <?php elseif ($imagePath && file_exists(__DIR__ . '/' . $imagePath)): ?>
                <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     style="width:100%;height:400px;object-fit:cover;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <?php else: ?>
                <img src="/placeholder.svg?height=400&width=400&text=<?php echo urlencode($product['name']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     style="width:100%;height:400px;object-fit:cover;border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
            <?php endif; ?>
        </div>
        
        <div class="product-details-section">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="product-price" style="font-size: 2rem; margin: 1rem 0;">
                $<?php echo number_format($product['price'], 2); ?>
            </div>
            
            <div class="product-meta" style="margin: 1.5rem 0;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <strong>Brand:</strong> <?php echo htmlspecialchars($product['brand']); ?>
                    </div>
                    <div>
                        <strong>Size:</strong> <?php echo htmlspecialchars($product['size']); ?>
                    </div>
                    <div>
                        <strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?>
                    </div>
                    <div>
                        <strong>Condition:</strong> 
                        <span class="product-condition condition-<?php echo strtolower($product['condition_status']); ?>">
                            <?php echo htmlspecialchars($product['condition_status']); ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="product-description" style="margin: 2rem 0;">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <?php if (isLoggedIn()): ?>
                <form method="POST" style="margin-top: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <label for="quantity"><strong>Quantity:</strong></label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" 
                               style="width: 80px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
                        <span style="color: #666; font-size: 0.9rem;">(<?php echo $product['stock_quantity']; ?> available)</span>
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" name="add_to_cart" class="btn" style="flex: 1;">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                        <a href="./cart.php" class="btn btn-secondary">
                            <i class="fas fa-shopping-cart"></i> View Cart
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-top: 2rem;">
                    <p><strong>Please login to add items to cart</strong></p>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="./login.php" class="btn">Login</a>
                        <a href="./register.php" class="btn btn-secondary">Register</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div style="margin-top: 3rem;">
        <a href="./products.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .container > div:first-child {
        grid-template-columns: 1fr !important;
        gap: 2rem !important;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
