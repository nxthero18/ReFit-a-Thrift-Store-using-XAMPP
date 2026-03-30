<?php
$pageTitle = 'Manage Users - Admin';
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireAdmin();

$db = new Database();
$conn = $db->getConnection();

$message = '';
$messageType = '';

// Handle delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $userId = intval($_POST['user_id']);
    
    // Prevent admin from deleting themselves
    if ($userId == getUserId()) {
        $message = 'Cannot delete your own account';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND user_type != 'admin'");
        if ($stmt->execute([$userId])) {
            $message = 'User deleted successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to delete user';
            $messageType = 'error';
        }
    }
}

// Get all users
$stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-container">
    <div class="admin-header">
        <h1>Manage Users</h1>
    </div>
    
    <div class="admin-nav">
        <a href="./dashboard.php">Dashboard</a>
        <a href="./products.php">Manage Products</a>
        <a href="./users.php" class="active">Manage Users</a>
        <a href="./orders.php">Manage Orders</a>
        <a href="./add_product.php">Add Product</a>
    </div>
    
    <div class="admin-section">
        <h2>All Users</h2>
        
        <?php if ($message): ?>
            <div style="background: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                <p><?php echo htmlspecialchars($message); ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (empty($users)): ?>
            <p>No users found.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td style="text-transform: capitalize;"><?php echo htmlspecialchars($user['user_type']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['user_id'] != getUserId() && $user['user_type'] != 'admin'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                        <button type="submit" name="delete_user" 
                                                class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;"
                                                onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #666; font-size: 0.8rem;">
                                        <?php echo $user['user_id'] == getUserId() ? 'Current User' : 'Admin'; ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
