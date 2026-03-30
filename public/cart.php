<?php
$pageTitle = 'Shopping Cart - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireLogin();

$userId = getUserId();
$message = '';
$messageType = '';

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $productId = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        
        if (updateCartQuantity($userId, $productId, $quantity)) {
            $message = 'Cart updated successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to update cart';
            $messageType = 'error';
        }
    } elseif (isset($_POST['remove_item'])) {
        $productId = intval($_POST['product_id']);
        
        if (removeFromCart($userId, $productId)) {
            $message = 'Item removed from cart';
            $messageType = 'success';
        } else {
            $message = 'Failed to remove item';
            $messageType = 'error';
        }
    }
}

$cartItems = getCartItems($userId);
$cartTotal = getCartTotal($userId);
?>

<div class="cart-container">
    <h1 class="text-center mb-2">Shopping Cart</h1>
    
    <?php if ($message): ?>
        <div style="background: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; padding: 1rem; border-radius: 5px; margin-bottom: 2rem;">
            <p><?php echo htmlspecialchars($message); ?></p>
        </div>
    <?php endif; ?>
    
    <?php if (empty($cartItems)): ?>
        <div class="text-center" style="background: white; padding: 3rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: #bdc3c7; margin-bottom: 1rem;"></i>
            <h2>Your cart is empty</h2>
            <p>Start shopping to add items to your cart.</p>
            <a href="./products.php" class="btn mt-1">Shop Now</a>
        </div>
    <?php else: ?>
        <?php foreach ($cartItems as $item): ?>
            <div class="cart-item">
                <div class="cart-item-image">
                    <?php 
                    $imagePath = getImagePath($item['image_path']);
                    if (strpos($imagePath, '/placeholder.svg') === 0): ?>
                        <img src="<?php echo $imagePath; ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             style="width:100%;height:100%;object-fit:cover;border-radius:5px;">
                    <?php elseif ($imagePath && file_exists(__DIR__ . '/' . $imagePath)): ?>
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             style="width:100%;height:100%;object-fit:cover;border-radius:5px;">
                    <?php else: ?>
                        <img src="/placeholder.svg?height=80&width=80&text=<?php echo urlencode($item['name']); ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             style="width:100%;height:100%;object-fit:cover;border-radius:5px;">
                    <?php endif; ?>
                </div>
                
                <div class="cart-item-info">
                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                    <div class="cart-item-price">$<?php echo number_format($item['price'], 2); ?></div>
                    <div style="font-size: 0.9rem; color: #666;">
                        Size: <?php echo htmlspecialchars($item['size']); ?> | 
                        Brand: <?php echo htmlspecialchars($item['brand']); ?>
                    </div>
                    
                    <form method="POST" style="display: inline;">
                        <div class="quantity-controls">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <button type="submit" name="update_quantity" class="quantity-btn" 
                                    onclick="this.form.quantity.value = Math.max(1, parseInt(this.form.quantity.value) - 1)">-</button>
                            <input type="number" name="quantity" class="quantity-input" min="1" 
                                   value="<?php echo $item['quantity']; ?>" 
                                   onchange="this.form.submit()">
                            <button type="submit" name="update_quantity" class="quantity-btn"
                                    onclick="this.form.quantity.value = parseInt(this.form.quantity.value) + 1">+</button>
                        </div>
                    </form>
                    
                    <div style="margin-top: 0.5rem;">
                        <strong>Subtotal: $<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                    </div>
                </div>
                
                <div>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                        <button type="submit" name="remove_item" class="btn btn-danger"
                                onclick="return confirm('Remove this item from cart?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
        
        <div class="cart-summary">
            <div class="cart-total">
                Total: $<?php echo number_format($cartTotal, 2); ?>
            </div>
            <div style="display: flex; gap: 1rem;">
                <a href="./products.php" class="btn btn-secondary">Continue Shopping</a>
                <a href="./checkout.php" class="btn" style="flex: 1;">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
