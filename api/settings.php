<?php
include '../config.php';

$action = $_POST['action'] ?? '';

if(!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

switch($action) {
    case 'save_settings':
        $paypal = $_POST['paypal_email'] ?? '';
        $bitcoin = $_POST['bitcoin_address'] ?? '';
        $ethereum = $_POST['ethereum_address'] ?? '';
        $iban = $_POST['iban'] ?? '';
        $bankName = $_POST['bank_name'] ?? '';
        $accountHolder = $_POST['account_holder'] ?? '';
        
        $conn->query("UPDATE payment_settings SET 
            paypal_email = '$paypal',
            bitcoin_address = '$bitcoin',
            ethereum_address = '$ethereum',
            iban = '$iban',
            bank_name = '$bankName',
            account_holder = '$accountHolder'
            WHERE id = 1");
        
        echo json_encode(['success' => true, 'message' => 'Settings saved successfully']);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
