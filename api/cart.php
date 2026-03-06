<?php
include '../config.php';

$action = $_GET['action'] ?? '';
$userId = getCurrentUserId();

if(!$userId) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

switch($action) {
    case 'add':
        $productId = $_GET['product_id'] ?? 0;
        $check = $conn->query("SELECT id FROM cart WHERE user_id = $userId AND product_id = $productId");
        if($check->num_rows > 0) {
            $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id = $userId AND product_id = $productId");
        } else {
            $conn->query("INSERT INTO cart (user_id, product_id) VALUES ($userId, $productId)");
        }
        echo json_encode(['success' => true, 'message' => 'Added to cart']);
        break;
        
    case 'remove':
        $cartId = $_GET['cart_id'] ?? 0;
        $conn->query("DELETE FROM cart WHERE id = $cartId AND user_id = $userId");
        echo json_encode(['success' => true, 'message' => 'Removed from cart']);
        break;
        
    case 'count':
        $result = $conn->query("SELECT SUM(quantity) as cnt FROM cart WHERE user_id = $userId");
        $count = $result->fetch_assoc()['cnt'] ?? 0;
        echo json_encode(['count' => (int)$count]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
