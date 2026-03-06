<?php
include '../config.php';

$action = $_GET['action'] ?? '';
$userId = getCurrentUserId();

if(!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

switch($action) {
    case 'update_status':
        $orderId = $_GET['order_id'] ?? 0;
        $status = $_GET['status'] ?? '';
        
        $conn->query("UPDATE orders SET order_status = '$status' WHERE id = $orderId");
        
        $order = $conn->query("SELECT user_id FROM orders WHERE id = $orderId")->fetch_assoc();
        $orderUserId = $order['user_id'];
        
        $titles = [
            'processing' => 'Order Processing',
            'completed' => 'Order Completed',
            'cancelled' => 'Order Cancelled',
            'refunded' => 'Order Refunded'
        ];
        $messages = [
            'processing' => "Your order #$orderId is now being processed.",
            'completed' => "Your order #$orderId has been completed! Thank you for shopping with us.",
            'cancelled' => "Your order #$orderId has been cancelled.",
            'refunded' => "Your order #$orderId has been refunded."
        ];
        
        $conn->query("INSERT INTO notifications (user_id, title, message, is_global) 
                      VALUES ($orderUserId, '{$titles[$status]}', '{$messages[$status]}', 0)");
        
        echo json_encode(['success' => true, 'message' => 'Order status updated']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
