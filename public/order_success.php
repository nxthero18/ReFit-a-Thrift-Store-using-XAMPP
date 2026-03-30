<?php
$pageTitle = 'Order Successful - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireLogin();

$orderId = $_SESSION['order_success'] ?? null;
$successMessage = $_SESSION['success_message'] ?? null;

// Clear session variables
unset($_SESSION['order_success']);
unset($_SESSION['success_message']);

if (!$orderId) {
    header('Location: ./index.php');
    exit();
}
?>

<div class="container text-center">
    <div style="background: white; padding: 3rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; margin: 2rem auto;">
        <i class="fas fa-check-circle" style="font-size: 4rem; color: #27ae60; margin-bottom: 1rem;"></i>
        <h1>Order Successful!</h1>
        
        <?php if ($successMessage): ?>
            <p style="font-size: 1.1rem; margin: 1.5rem 0; color: #27ae60; font-weight: bold;">
                <?php echo htmlspecialchars($successMessage); ?>
            </p>
        <?php else: ?>
            <p style="font-size: 1.1rem; margin: 1.5rem 0;">
                Thank you for your order! Your order #<?php echo $orderId; ?> has been placed successfully.
            </p>
        <?php endif; ?>
        
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin: 1.5rem 0;">
            <p><strong>What's Next?</strong></p>
            <p>You will receive an email confirmation shortly. We'll notify you when your order is ready for pickup or shipped.</p>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="./profile.php" class="btn">View Order History</a>
            <a href="./products.php" class="btn btn-secondary">Continue Shopping</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
