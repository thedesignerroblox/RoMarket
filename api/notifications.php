<?php
include '../config.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$userId = getCurrentUserId();

if(!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

switch($action) {
    case 'send':
        $title = $_POST['title'] ?? '';
        $message = $_POST['message'] ?? '';
        $isGlobal = $_POST['is_global'] ?? '0';
        
        if($isGlobal == '1') {
            $allUsers = $conn->query("SELECT id FROM users WHERE role = 'user'");
            while($user = $allUsers->fetch_assoc()) {
                $conn->query("INSERT INTO notifications (user_id, title, message, is_global) 
                              VALUES ({$user['id']}, '$title', '$message', 1)");
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Select a user or enable global']);
            exit;
        }
        
        echo json_encode(['success' => true, 'message' => 'Notification sent successfully']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
