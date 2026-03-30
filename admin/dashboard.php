<?php
$pageTitle = 'Admin Dashboard - ReFit';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireAdmin();

$db = new Database();
$conn = $db->getConnection();

// Get statistics
$stats = [];

// Total products
$stmt = $conn->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'");
$stats['products'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total users
$stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE user_type = 'customer'");
$stats['users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total orders
$stmt = $conn->query("SELECT COUNT(*) as count FROM orders");
$stats['orders'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Total revenue
$stmt = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE order_status != 'cancelled'");
$stats['revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Recent orders
$stmt = $conn->query("
    SELECT o.*, u.name as user_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    ORDER BY o.order_date DESC 
    LIMIT 10
");
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Admin Dashboard</h1>
        <p>Welcome back, <?php echo htmlspecialchars(getUserName()); ?>!</p>
    </div>
    
    <div class="admin-nav">
        <a href="./dashboard.php" class="active">Dashboard</a>
        <a href="./products.php">Manage Products</a>
        <a href="./users.php">Manage Users</a>
        <a href="./orders.php">Manage Orders</a>
        <a href="./add_product.php">Add Product</a>
    </div>
    
    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <i class="fas fa-box" style="font-size: 3rem; color: #3498db; margin-bottom: 1rem;"></i>
            <h3><?php echo $stats['products']; ?></h3>
            <p>Active Products</p>
        </div>
        
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <i class="fas fa-users" style="font-size: 3rem; color: #27ae60; margin-bottom: 1rem;"></i>
            <h3><?php echo $stats['users']; ?></h3>
            <p>Registered Users</p>
        </div>
        
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #f39c12; margin-bottom: 1rem;"></i>
            <h3><?php echo $stats['orders']; ?></h3>
            <p>Total Orders</p>
        </div>
        
        <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <i class="fas fa-dollar-sign" style="font-size: 3rem; color: #e74c3c; margin-bottom: 1rem;"></i>
            <h3>$<?php echo number_format($stats['revenue'], 2); ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>
    
    <!-- Recent Orders -->
    <div class="admin-section">
        <h2>Recent Orders</h2>
        <?php if (empty($recentOrders)): ?>
            <p>No orders found.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['order_id']; ?></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td style="text-transform: capitalize;"><?php echo htmlspecialchars($order['order_status']); ?></td>
                            <td>
                                <a href="./order_detail.php?id=<?php echo $order['order_id']; ?>" class="btn" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
