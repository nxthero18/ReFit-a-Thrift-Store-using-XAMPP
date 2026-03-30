<?php
$pageTitle = 'Checkout - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireLogin();

$userId = getUserId();
$cartItems = getCartItems($userId);
$cartTotal = getCartTotal($userId);

if (empty($cartItems)) {
    header('Location: ./cart.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingAddress = sanitizeInput($_POST['shipping_address'] ?? '');
    $paymentMethod = sanitizeInput($_POST['payment_method'] ?? '');
    
    // Validation
    if (empty($shippingAddress)) {
        $errors[] = 'Shipping address is required';
    }
    
    if (empty($paymentMethod)) {
        $errors[] = 'Payment method is required';
    }
    
    if (empty($cartItems)) {
        $errors[] = 'Your cart is empty';
    }
    
    if ($cartTotal <= 0) {
        $errors[] = 'Invalid cart total';
    }
    
    // Process order if no validation errors
    if (empty($errors)) {
        $orderId = createOrder($userId, $cartTotal, $shippingAddress, $paymentMethod);
        
        if ($orderId) {
            // Success - redirect to success page
            $_SESSION['order_success'] = $orderId;
            $_SESSION['success_message'] = "Order placed successfully! Order #$orderId";
            
            header('Location: ./order_success.php');
            exit();
        } else {
            // Failed - show error
            $errors[] = 'Order processing failed. Please try again.';
        }
    }
}
?>

<div class="container" style="max-width: 800px;">
    <h1 class="text-center mb-2">Checkout</h1>
    
    <?php if (!empty($errors)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h2>Order Summary</h2>
            <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <?php foreach ($cartItems as $item): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #eee;">
                        <div>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                            <small>Size: <?php echo htmlspecialchars($item['size']); ?> | Qty: <?php echo $item['quantity']; ?></small>
                        </div>
                        <div>
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; font-size: 1.2rem; font-weight: bold;">
                    <div>Total:</div>
                    <div>$<?php echo number_format($cartTotal, 2); ?></div>
                </div>
            </div>
        </div>
        
        <div>
            <h2>Checkout Details</h2>
            <form method="POST" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div class="form-group">
                    <label for="shipping_address">Shipping Address *</label>
                    <textarea id="shipping_address" name="shipping_address" rows="4" required><?php echo htmlspecialchars($_POST['shipping_address'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="payment_method">Payment Method *</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="credit_card" <?php echo ($_POST['payment_method'] ?? '') === 'credit_card' ? 'selected' : ''; ?>>Credit Card</option>
                        <option value="debit_card" <?php echo ($_POST['payment_method'] ?? '') === 'debit_card' ? 'selected' : ''; ?>>Debit Card</option>
                        <option value="paypal" <?php echo ($_POST['payment_method'] ?? '') === 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                        <option value="cash_on_delivery" <?php echo ($_POST['payment_method'] ?? '') === 'cash_on_delivery' ? 'selected' : ''; ?>>Cash on Delivery</option>
                    </select>
                </div>
                
                <div style="background: #fff3cd; color: #856404; padding: 1rem; border-radius: 5px; margin: 1rem 0;">
                    <p><strong>Note:</strong> This is a demo checkout. No actual payment will be processed.</p>
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Place Order</button>
            </form>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .container > div:first-child {
        grid-template-columns: 1fr !important;
        gap: 1rem !important;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>
