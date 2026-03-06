<?php
if(!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $userId ORDER BY created_at DESC");
?>

<div class="orders-container">
    <div class="orders-header">
        <h2><i class="fa-solid fa-box-open" style="color: var(--primary);"></i> My Orders</h2>
    </div>
    
    <?php if($orders->num_rows == 0): ?>
    <div style="text-align: center; padding: 60px; color: rgba(255,255,255,0.5);">
        <i class="fa-solid fa-box-open" style="font-size: 60px; margin-bottom: 20px;"></i>
        <p>You haven't placed any orders yet</p>
        <a href="index.php?page=shop" style="color: var(--primary); margin-top: 20px; display: inline-block;">
            <i class="fa-solid fa-arrow-right"></i> Start Shopping
        </a>
    </div>
    <?php else: ?>
    <?php while($order = $orders->fetch_assoc()): ?>
    <?php 
    $orderItems = $conn->query("SELECT oi.*, p.name, p.game FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $order['id']);
    $statusClass = 'status-pending';
    if($order['order_status'] == 'processing') $statusClass = 'status-processing';
    elseif($order['order_status'] == 'completed') $statusClass = 'status-completed';
    elseif($order['order_status'] == 'cancelled') $statusClass = 'status-cancelled';
    elseif($order['order_status'] == 'refunded') $statusClass = 'status-refunded';
    ?>
    <div class="order-card">
        <div class="order-header">
            <div>
                <div class="order-id">Order #<strong><?php echo $order['id']; ?></strong></div>
                <div style="color: rgba(255,255,255,0.5); font-size: 13px; margin-top: 5px;">
                    <i class="fa-solid fa-calendar"></i> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?>
                </div>
            </div>
            <span class="order-status <?php echo $statusClass; ?>">
                <i class="fa-solid fa-<?php 
                    echo $order['order_status'] == 'pending' ? 'clock' : 
                        ($order['order_status'] == 'processing' ? 'sync' : 
                        ($order['order_status'] == 'completed' ? 'check' : 'times')); 
                ?>"></i> 
                <?php echo ucfirst($order['order_status']); ?>
            </span>
        </div>
        
        <div class="order-items-preview">
            <?php while($item = $orderItems->fetch_assoc()): ?>
            <div class="order-item-mini">
                <i class="fa-solid fa-cube"></i> <?php echo htmlspecialchars($item['name']); ?>
            </div>
            <?php endwhile; ?>
        </div>
        
        <div class="order-footer">
            <div>
                <span style="color: rgba(255,255,255,0.5); font-size: 13px;">
                    <i class="fa-solid fa-credit-card"></i> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?>
                </span>
                <div class="order-amount">$<?php echo number_format($order['total_amount'], 2); ?></div>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="index.php?page=messages&user_id=1&order_id=<?php echo $order['id']; ?>" class="btn-view-order" style="background: rgba(52,152,219,0.2); color: var(--info);">
                    <i class="fa-solid fa-comment"></i> Message
                </a>
                <a href="index.php?page=order_detail&id=<?php echo $order['id']; ?>" class="btn-view-order">
                    <i class="fa-solid fa-eye"></i> View Details
                </a>
            </div>
        </div>
            <a href="index.php?page=order_detail&id=<?php echo $order['id']; ?>" class="btn-view-order">
                <i class="fa-solid fa-eye"></i> View Details
            </a>
        </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
</div>
