<?php
if(!isLoggedIn()) {
    redirect('index.php?page=login');
}

$orderId = $_GET['id'] ?? 0;
$userId = getCurrentUserId();

$order = $conn->query("SELECT * FROM orders WHERE id = $orderId AND user_id = $userId")->fetch_assoc();

if(!$order) {
    redirect('index.php?page=orders');
}

$orderItems = $conn->query("SELECT oi.*, p.name, p.game, p.rarity FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $orderId");

$statusClass = 'status-pending';
if($order['order_status'] == 'processing') $statusClass = 'status-processing';
elseif($order['order_status'] == 'completed') $statusClass = 'status-completed';
elseif($order['order_status'] == 'cancelled') $statusClass = 'status-cancelled';
elseif($order['order_status'] == 'refunded') $statusClass = 'status-refunded';

$paymentSettings = $conn->query("SELECT * FROM payment_settings LIMIT 1")->fetch_assoc();
?>

<div class="order-detail-container">
    <div class="order-detail-header">
        <div class="order-detail-info">
            <h2>Order #<?php echo $order['id']; ?></h2>
            <div class="order-detail-meta">
                <span><i class="fa-solid fa-calendar"></i> <strong><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></strong></span>
                <span><i class="fa-solid fa-tag"></i> Transaction ID: <strong><?php echo htmlspecialchars($order['transaction_id']); ?></strong></span>
            </div>
        </div>
        <span class="order-status <?php echo $statusClass; ?>" style="font-size: 16px; padding: 10px 20px;">
            <i class="fa-solid fa-<?php 
                echo $order['order_status'] == 'pending' ? 'clock' : 
                    ($order['order_status'] == 'processing' ? 'sync' : 
                    ($order['order_status'] == 'completed' ? 'check' : 'times')); 
            ?>"></i> 
            <?php echo ucfirst($order['order_status']); ?>
        </span>
    </div>
    
    <div class="order-items-list">
        <h3 style="color: #fff; margin-bottom: 20px;"><i class="fa-solid fa-cubes" style="color: var(--primary);"></i> Order Items</h3>
        
        <?php while($item = $orderItems->fetch_assoc()): ?>
        <div class="order-item-detail">
            <div class="order-item-detail-image">
                <i class="fa-solid fa-cube"></i>
            </div>
            <div class="order-item-detail-info">
                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                <span><?php echo htmlspecialchars($item['game']); ?> - <?php echo htmlspecialchars($item['rarity']); ?></span>
            </div>
            <div class="order-item-detail-price">
                <div class="price">$<?php echo number_format($item['price'], 2); ?></div>
                <div class="qty">Qty: <?php echo $item['quantity']; ?></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div class="order-totals">
            <h3 style="color: #fff; margin-bottom: 15px;"><i class="fa-solid fa-credit-card" style="color: var(--primary);"></i> Payment Information</h3>
            <div class="order-totals-row">
                <span>Payment Method</span>
                <span><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
            </div>
            <div class="order-totals-row">
                <span>Payment Status</span>
                <span style="color: <?php echo $order['payment_status'] == 'paid' ? 'var(--success)' : 'var(--warning)'; ?>;">
                    <?php echo ucfirst($order['payment_status']); ?>
                </span>
            </div>
            
            <?php if($order['payment_method'] == 'bank_transfer'): ?>
            <div style="margin-top: 15px; padding: 15px; background: rgba(255,107,53,0.1); border-radius: 10px;">
                <div style="font-weight: 600; color: var(--primary); margin-bottom: 10px;">Bank Transfer Details:</div>
                <div style="font-size: 14px; color: rgba(255,255,255,0.7);">
                    <div>IBAN: <?php echo htmlspecialchars($paymentSettings['iban']); ?></div>
                    <div>Bank: <?php echo htmlspecialchars($paymentSettings['bank_name']); ?></div>
                    <div>Account Holder: <?php echo htmlspecialchars($paymentSettings['account_holder']); ?></div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="order-totals">
            <h3 style="color: #fff; margin-bottom: 15px;"><i class="fa-solid fa-calculator" style="color: var(--primary);"></i> Order Summary</h3>
            <div class="order-totals-row">
                <span>Subtotal</span>
                <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
            <div class="order-totals-row">
                <span>Processing Fee</span>
                <span>$0.00</span>
            </div>
            <div class="order-totals-row total">
                <span>Total</span>
                <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; gap: 15px;">
        <a href="index.php?page=orders" style="color: var(--primary);">
            <i class="fa-solid fa-arrow-left"></i> Back to My Orders
        </a>
        <a href="index.php?page=messages&user_id=1&order_id=<?php echo $order['id']; ?>" style="color: var(--primary);">
            <i class="fa-solid fa-comment"></i> Message Seller
        </a>
    </div>
</div>
