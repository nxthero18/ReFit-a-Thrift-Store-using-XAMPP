<?php
require_once __DIR__ . '/../config/database.php';

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function getProducts($limit = null, $category = null, $search = null, $minPrice = null, $maxPrice = null, $size = null, $orderBy = 'upload_date DESC') {
    $db = new Database();
    $conn = $db->getConnection();
    
    $sql = "SELECT * FROM products WHERE status = 'active'";
    $params = [];
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    if ($search) {
        $sql .= " AND (name LIKE ? OR description LIKE ? OR brand LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    if ($minPrice) {
        $sql .= " AND price >= ?";
        $params[] = $minPrice;
    }
    
    if ($maxPrice) {
        $sql .= " AND price <= ?";
        $params[] = $maxPrice;
    }
    
    if ($size) {
        $sql .= " AND size = ?";
        $params[] = $size;
    }
    
    $sql .= " ORDER BY $orderBy";

    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($id) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addToCart($userId, $productId, $quantity = 1) {
    try {
        $db = new Database();
        $conn = $db->getConnection();
        
        // Verify product exists and is active
        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ? AND status = 'active'");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            return false;
        }
        
        // Check if item already in cart
        $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Update quantity
            $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
            $result = $stmt->execute([$quantity, $userId, $productId]);
        } else {
            // Add new item
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $result = $stmt->execute([$userId, $productId, $quantity]);
        }
        
        return $result;
        
    } catch (Exception $e) {
        return false;
    }
}

function getCartItems($userId) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        SELECT c.*, p.name, p.price, p.image_path, p.size, p.brand 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ? AND p.status = 'active'
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCartTotal($userId) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("
        SELECT SUM(c.quantity * p.price) as total 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ? AND p.status = 'active'
    ");
    $stmt->execute([$userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return floatval($result['total'] ?? 0);
}

function removeFromCart($userId, $productId) {
    $db = new Database();
    $conn = $db->getConnection();
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$userId, $productId]);
}

function updateCartQuantity($userId, $productId, $quantity) {
    $db = new Database();
    $conn = $db->getConnection();
    
    if ($quantity <= 0) {
        return removeFromCart($userId, $productId);
    }
    
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$quantity, $userId, $productId]);
}

function createOrder($userId, $totalAmount, $shippingAddress, $paymentMethod) {
    $db = new Database();
    $conn = $db->getConnection();
    
    try {
        // Get cart items before creating order
        $cartItems = getCartItems($userId);
        
        if (empty($cartItems)) {
            return false;
        }
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, order_status) VALUES (?, ?, ?, ?, 'pending')");
        $result = $stmt->execute([$userId, $totalAmount, $shippingAddress, $paymentMethod]);
        
        if (!$result) {
            return false;
        }
        
        $orderId = $conn->lastInsertId();
        
        if (!$orderId) {
            return false;
        }
        
        // Add order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($cartItems as $item) {
            $itemResult = $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
            if (!$itemResult) {
                // Clean up the order if items couldn't be added
                $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
                $stmt->execute([$orderId]);
                return false;
            }
        }
        
        // Clear cart
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
        
        return (int)$orderId;
        
    } catch (Exception $e) {
        // If we have an order ID, try to clean it up
        if (isset($orderId) && $orderId) {
            try {
                $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
                $stmt->execute([$orderId]);
            } catch (Exception $cleanupException) {
                // Ignore cleanup errors
            }
        }
        
        return false;
    }
}

function uploadProductImage($file) {
    $uploadDir = __DIR__ . '/../uploads/';
    
    // Create uploads directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return null;
    }
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, PNG, and GIF are allowed.');
    }
    
    // Validate file size (5MB max)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('File size too large. Maximum 5MB allowed.');
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return '../uploads/' . $filename;
    } else {
        throw new Exception('Failed to upload file.');
    }
}

function deleteProductImage($imagePath) {
    if ($imagePath && file_exists(__DIR__ . '/' . $imagePath)) {
        unlink(__DIR__ . '/' . $imagePath);
    }
}

function getImagePath($imagePath) {
    if (empty($imagePath)) {
        return '/placeholder.svg?height=250&width=280&text=No+Image';
    }
    
    // If it's already a placeholder URL, return as is
    if (strpos($imagePath, '/placeholder.svg') === 0) {
        return $imagePath;
    }
    
    // If it's a full URL starting with http, return as is
    if (strpos($imagePath, 'http') === 0) {
        return $imagePath;
    }
    
    // If it starts with ../uploads/, convert to web path
    if (strpos($imagePath, '../uploads/') === 0) {
        return $imagePath;
    }
    
    // If it starts with /uploads/, add .. prefix for relative path
    if (strpos($imagePath, '/uploads/') === 0) {
        return '..' . $imagePath;
    }
    
    // If it's just a filename, assume it's in uploads
    if (!empty($imagePath) && strpos($imagePath, '/') === false) {
        return '../uploads/' . $imagePath;
    }
    
    // Default fallback
    return '/placeholder.svg?height=250&width=280&text=No+Image';
}
?>
