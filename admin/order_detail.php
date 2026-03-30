<?php
$pageTitle = 'Order Details - Admin';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireAdmin();

$orderId = intval($_GET['id'] ?? 0);

$db = new Database();
$conn = $db->getConnection();

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    WHERE o.order_id = ?
");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: ./orders.php');
    exit();
}

// Get order items
$stmt = $conn->prepare("
    SELECT oi.*, p.name as product_name, p.brand, p.size, p.condition_status 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.product_id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Order Details - #<?php echo $order['order_id']; ?></h1>
    </div>
    
    <div class="admin-nav">
        <a href="./dashboard.php">Dashboard</a>
        <a href="./products.php">Manage Products</a>
        <a href="./users.php">Manage Users</a>
        <a href="./orders.php">Manage Orders</a>
        <a href="./add_product.php">Add Product</a>
    </div>
    
    <div style="max-width: 1200px; margin: 0 auto; width: 100%;">
        <div style="display: grid; grid-template-columns: 400px 1fr; gap: 2rem; align-items: start;">
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <div class="admin-section" style="height: fit-content;">
                    <h2>Order Information</h2>
                    <div style="display: grid; gap: 1rem;">
                        <div>
                            <strong>Order ID:</strong> #<?php echo $order['order_id']; ?>
                        </div>
                        <div>
                            <strong>Order Date:</strong> <?php echo date('M j, Y H:i', strtotime($order['order_date'])); ?>
                        </div>
                        <div>
                            <strong>Status:</strong> 
                            <span style="text-transform: capitalize; padding: 0.25rem 0.5rem; background: #ecf0f1; border-radius: 15px;">
                                <?php echo htmlspecialchars($order['order_status']); ?>
                            </span>
                        </div>
                        <div>
                            <strong>Total Amount:</strong> $<?php echo number_format($order['total_amount'], 2); ?>
                        </div>
                        <div>
                            <strong>Payment Method:</strong> <?php echo str_replace('_', ' ', ucwords($order['payment_method'])); ?>
                        </div>
                    </div>
                </div>
                
                <div class="admin-section" style="height: fit-content;">
                    <h2>Customer Information</h2>
                    <div style="display: grid; gap: 1rem;">
                        <div>
                            <strong>Name:</strong> <?php echo htmlspecialchars($order['user_name']); ?>
                        </div>
                        <div>
                            <strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?>
                        </div>
                        <div>
                            <strong>Phone:</strong> <?php echo htmlspecialchars($order['user_phone'] ?? 'N/A'); ?>
                        </div>
                        <div>
                            <strong>Shipping Address:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-section" style="height: 100%;">
                <h2>Order Items</h2>
                <div style="overflow-x: auto;">
                <table class="data-table" style="min-width: 800px;">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Size</th>
                    <th>Condition</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($item['brand']); ?></td>
                        <td><?php echo htmlspecialchars($item['size']); ?></td>
                        <td><?php echo htmlspecialchars($item['condition_status']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="font-weight: bold; background: #f8f9fa;">
                    <td colspan="6" style="text-align: right;">Total:</td>
                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                </tr>
            </tfoot>
        </table>
            </div>
        </div>
        
        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="./orders.php" class="btn btn-secondary">Back to Orders</a>
            <a href="./dashboard.php" class="btn">Dashboard</a>
        </div>
    </div>
</div><?php require_once '../includes/footer.php'; ?>
