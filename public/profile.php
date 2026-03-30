<?php
$pageTitle = 'My Profile - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireLogin();

$userId = getUserId();
$db = new Database();
$conn = $db->getConnection();

// Get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user orders
$stmt = $conn->prepare("
    SELECT o.*, COUNT(oi.item_id) as item_count 
    FROM orders o 
    LEFT JOIN order_items oi ON o.order_id = oi.order_id 
    WHERE o.user_id = ? 
    GROUP BY o.order_id 
    ORDER BY o.order_date DESC
");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitizeInput($_POST['name'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $address = sanitizeInput($_POST['address'] ?? '');
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE user_id = ?");
        if ($stmt->execute([$name, $phone, $address, $userId])) {
            $success = 'Profile updated successfully!';
            $_SESSION['user_name'] = $name;
            // Refresh user data
            $user['name'] = $name;
            $user['phone'] = $phone;
            $user['address'] = $address;
        } else {
            $errors[] = 'Failed to update profile';
        }
    }
}
?>

<div class="container">
    <h1 class="text-center mb-2">My Profile</h1>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <h2>Profile Information</h2>
            
            <?php if (!empty($errors)): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                    <p><?php echo htmlspecialchars($success); ?></p>
                </div>
            <?php endif; ?>
            
            <form method="POST" style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required 
                           value="<?php echo htmlspecialchars($user['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    <small style="color: #666;">Email cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="update_profile" class="btn" style="width: 100%;">Update Profile</button>
            </form>
        </div>
        
        <div>
            <h2>Order History</h2>
            <div style="background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <?php if (empty($orders)): ?>
                    <p>No orders found.</p>
                    <a href="./products.php" class="btn">Start Shopping</a>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div style="border-bottom: 1px solid #eee; padding: 1rem 0;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong>Order #<?php echo $order['order_id']; ?></strong><br>
                                    <small><?php echo date('M j, Y', strtotime($order['order_date'])); ?></small><br>
                                    <small><?php echo $order['item_count']; ?> item(s)</small>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 1.1rem; font-weight: bold;">
                                        $<?php echo number_format($order['total_amount'], 2); ?>
                                    </div>
                                    <div style="font-size: 0.9rem; color: #666; text-transform: capitalize;">
                                        <?php echo htmlspecialchars($order['order_status']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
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
