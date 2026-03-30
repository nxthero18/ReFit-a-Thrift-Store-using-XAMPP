<?php
require_once '../../includes/session.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in JSON response

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
    exit();
}

$productId = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 1);
$userId = getUserId();

// Validation
if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit();
}

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit();
}

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'User session invalid']);
    exit();
}

// Check if product exists
$product = getProductById($productId);
if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit();
}

if ($product['status'] !== 'active') {
    echo json_encode(['success' => false, 'message' => 'Product is not available']);
    exit();
}

// Add to cart
$result = addToCart($userId, $productId, $quantity);

if ($result) {
    echo json_encode([
        'success' => true, 
        'message' => 'Product added to cart successfully',
        'product_name' => $product['name']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add product to cart. Please try again.']);
}
?>
