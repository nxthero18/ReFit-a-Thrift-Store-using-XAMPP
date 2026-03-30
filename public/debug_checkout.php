<?php
// Temporary debug file to test order creation
require_once '../includes/header.php';
require_once '../includes/functions.php';

requireLogin();

$userId = getUserId();
echo "<h1>Debug Checkout Process</h1>";

// Test database connection
try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "<p style='color: green;'>✅ Database connection successful</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    exit();
}

// Test cart items
$cartItems = getCartItems($userId);
echo "<p>Cart items count: " . count($cartItems) . "</p>";

if (empty($cartItems)) {
    echo "<p style='color: red;'>❌ Cart is empty</p>";
    exit();
}

// Test cart total
$cartTotal = getCartTotal($userId);
echo "<p>Cart total: $" . number_format($cartTotal, 2) . "</p>";

// Test order creation with sample data
if (isset($_GET['test_order'])) {
    echo "<h2>Testing Order Creation...</h2>";
    
    $testAddress = "123 Test Street, Test City, TC 12345";
    $testPayment = "credit_card";
    
    echo "<p>Testing with:</p>";
    echo "<ul>";
    echo "<li>User ID: $userId</li>";
    echo "<li>Total: $cartTotal</li>";
    echo "<li>Address: $testAddress</li>";
    echo "<li>Payment: $testPayment</li>";
    echo "</ul>";
    
    $orderId = createOrder($userId, $cartTotal, $testAddress, $testPayment);
    
    echo "<p><strong>Result:</strong></p>";
    echo "<p>Order ID returned: " . var_export($orderId, true) . "</p>";
    echo "<p>Type: " . gettype($orderId) . "</p>";
    
    if ($orderId && $orderId > 0) {
        echo "<p style='color: green;'>✅ Order created successfully! ID: $orderId</p>";
        
        // Check if order exists in database
        $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            echo "<p style='color: green;'>✅ Order found in database</p>";
            echo "<pre>" . print_r($order, true) . "</pre>";
        } else {
            echo "<p style='color: red;'>❌ Order NOT found in database</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Order creation failed</p>";
    }
}

echo "<p><a href='?test_order=1' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Order Creation</a></p>";
echo "<p><a href='./checkout.php' style='background: #666; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Back to Checkout</a></p>";

require_once '../includes/footer.php';
?>
