<?php
if(!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$cartItems = $conn->query("
    SELECT c.id as cart_id, c.quantity, p.* 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = $userId
");

if($cartItems->num_rows == 0) {
    redirect('index.php?page=cart');
}

$total = 0;
while($item = $cartItems->fetch_assoc()) {
    $total += $item['price'] * $item['quantity'];
}
$cartItems->data_seek(0);

$paymentSettings = $conn->query("SELECT * FROM payment_settings LIMIT 1")->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paymentMethod = $_POST['payment_method'] ?? '';
    $transactionId = 'TXN' . time() . rand(1000, 9999);
    
    $conn->query("INSERT INTO orders (user_id, total_amount, payment_method, payment_status, order_status, transaction_id) 
                  VALUES ($userId, $total, '$paymentMethod', 'pending', 'pending', '$transactionId')");
    $orderId = $conn->insert_id;
    
    while($item = $cartItems->fetch_assoc()) {
        $productId = $item['id'];
        $qty = $item['quantity'];
        $price = $item['price'];
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($orderId, $productId, $qty, $price)");
        
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id = $productId");
    }
    
    $conn->query("DELETE FROM cart WHERE user_id = $userId");
    
    $conn->query("INSERT INTO notifications (user_id, title, message, is_global) 
                  VALUES ($userId, 'Order Placed Successfully', 'Your order #$orderId has been placed. Please complete your payment.', 0)");
    
    redirect('index.php?page=order_detail&id=' . $orderId);
}
?>

<div class="checkout-container">
    <div class="checkout-form">
        <form method="POST">
            <div class="form-section">
                <h3><i class="fa-solid fa-user"></i> Customer Information</h3>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required placeholder="Enter your full name">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label>Roblox Username (for item delivery)</label>
                    <input type="text" name="roblox_username" required placeholder="Enter your Roblox username">
                </div>
            </div>
            
            <div class="form-section">
                <h3><i class="fa-solid fa-credit-card"></i> Payment Method</h3>
                <div class="payment-methods">
                    <div class="payment-method" onclick="selectPaymentMethod('paypal')">
                        <i class="fa-brands fa-paypal" style="color: #003087;"></i>
                        <span>PayPal</span>
                    </div>
                    <div class="payment-method" onclick="selectPaymentMethod('bitcoin')">
                        <i class="fa-brands fa-bitcoin" style="color: #f7931a;"></i>
                        <span>Bitcoin</span>
                    </div>
                    <div class="payment-method" onclick="selectPaymentMethod('ethereum')">
                        <i class="fa-brands fa-ethereum" style="color: #627eea;"></i>
                        <span>Ethereum</span>
                    </div>
                    <div class="payment-method" onclick="selectPaymentMethod('bank_transfer')">
                        <i class="fa-solid fa-university" style="color: var(--primary);"></i>
                        <span>Bank Transfer (IBAN)</span>
                    </div>
                </div>
                <input type="hidden" name="payment_method" id="selected_payment" value="">
            </div>
            
            <div class="form-section">
                <h3><i class="fa-solid fa-comment"></i> Additional Notes</h3>
                <div class="form-group">
                    <textarea name="notes" rows="3" placeholder="Any special instructions..."></textarea>
                </div>
            </div>
            
            <button type="submit" class="btn-auth" style="width: 100%;">
                <i class="fa-solid fa-lock"></i> Place Order - $<?php echo number_format($total, 2); ?>
            </button>
        </form>
    </div>
    
    <div class="order-summary">
        <h3><i class="fa-solid fa-receipt"></i> Order Summary</h3>
        
        <?php while($item = $cartItems->fetch_assoc()): ?>
        <div class="summary-item">
            <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
        </div>
        <?php endwhile; ?>
        
        <div class="summary-item total">
            <span>Total</span>
            <span>$<?php echo number_format($total, 2); ?></span>
        </div>
        
        <div class="payment-details-box">
            <h4><i class="fa-solid fa-info-circle"></i> Payment Details</h4>
            <div class="payment-detail-item">
                <span>PayPal:</span>
                <span><?php echo htmlspecialchars($paymentSettings['paypal_email'] ?? 'Not set'); ?></span>
            </div>
            <div class="payment-detail-item">
                <span>Bitcoin:</span>
                <span style="font-size: 11px;"><?php echo htmlspecialchars(substr($paymentSettings['bitcoin_address'] ?? 'Not set', 0, 20)); ?>...</span>
            </div>
            <div class="payment-detail-item">
                <span>Ethereum:</span>
                <span style="font-size: 11px;"><?php echo htmlspecialchars(substr($paymentSettings['ethereum_address'] ?? 'Not set', 0, 20)); ?>...</span>
            </div>
            <div class="payment-detail-item">
                <span>IBAN:</span>
                <span><?php echo htmlspecialchars($paymentSettings['iban'] ?? 'Not set'); ?></span>
            </div>
            <div class="payment-detail-item">
                <span>Bank:</span>
                <span><?php echo htmlspecialchars($paymentSettings['bank_name'] ?? 'Not set'); ?></span>
            </div>
            
            <div class="admin-note">
                <i class="fa-solid fa-exclamation-triangle"></i> 
                IMPORTANT: The user named "YUSUF" must write their IBAN information in this section. 
                Please contact the seller before making payment.
            </div>
        </div>
    </div>
</div>
