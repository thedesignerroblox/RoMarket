<?php
include '../config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$userId = getCurrentUserId();

if(!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

switch($action) {
    case 'send':
        $receiverId = $_POST['receiver_id'] ?? 0;
        $message = $_POST['message'] ?? '';
        $orderId = $_POST['order_id'] ?? null;
        
        $conn->query("INSERT INTO messages (sender_id, receiver_id, order_id, message) 
                      VALUES ($userId, $receiverId, " . ($orderId ? $orderId : "NULL") . ", '$message')");
        echo json_encode(['success' => true, 'message' => 'Message sent']);
        break;
        
    case 'get':
        $otherUserId = $_GET['user_id'] ?? 0;
        $messages = [];
        $result = $conn->query("
            SELECT m.*, u.username 
            FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE (m.sender_id = $userId AND m.receiver_id = $otherUserId) 
               OR (m.sender_id = $otherUserId AND m.receiver_id = $userId)
            ORDER BY m.created_at ASC
        ");
        while($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
        echo json_encode(['messages' => $messages, 'currentUserId' => $userId]);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
