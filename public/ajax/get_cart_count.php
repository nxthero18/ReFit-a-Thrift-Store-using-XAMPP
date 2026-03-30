<?php
require_once '../../includes/session.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['count' => 0]);
    exit();
}

$userId = getUserId();
$cartItems = getCartItems($userId);
$count = array_sum(array_column($cartItems, 'quantity'));

echo json_encode(['count' => $count]);
?>
