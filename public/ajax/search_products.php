<?php
require_once '../../includes/session.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

$search = sanitizeInput($_POST['search'] ?? '');
$category = sanitizeInput($_POST['category'] ?? '');
$minPrice = $_POST['min_price'] ?? '';
$maxPrice = $_POST['max_price'] ?? '';
$size = sanitizeInput($_POST['size'] ?? '');
$sort = sanitizeInput($_POST['sort'] ?? 'upload_date DESC');

$products = getProducts(null, $category, $search, $minPrice, $maxPrice, $size, $sort);

echo json_encode(['products' => $products]);
?>
