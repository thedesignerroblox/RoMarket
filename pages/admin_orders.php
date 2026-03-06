<?php
if(!isAdmin()) {
    redirect('index.php');
}

$orders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="index.php?page=admin"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="index.php?page=admin_products"><i class="fa-solid fa-boxes-stacked"></i> Products</a></li>
            <li><a href="index.php?page=admin_orders" class="active"><i class="fa-solid fa-box-open"></i> Orders</a></li>
            <li><a href="index.php?page=admin_messages"><i class="fa-solid fa-comments"></i> Messages</a></li>
            <li><a href="index.php?page=admin_settings"><i class="fa-solid fa-cog"></i> Settings</a></li>
            <li><a href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fa-solid fa-box-open" style="color: var(--primary);"></i> Orders Management</h2>
        </div>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()): 
                    $orderItems = $conn->query("SELECT p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $order['id']);
                    $itemNames = [];
                    while($item = $orderItems->fetch_assoc()) {
                        $itemNames[] = $item['name'];
                    }
                ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td>
                        <div><?php echo htmlspecialchars($order['username']); ?></div>
                        <div style="font-size: 11px; color: rgba(255,255,255,0.4);">TXN: <?php echo substr($order['transaction_id'], 0, 15); ?>...</div>
                    </td>
                    <td>
                        <?php foreach(array_slice($itemNames, 0, 2) as $name): ?>
                        <div style="font-size: 12px;"><?php echo htmlspecialchars($name); ?></div>
                        <?php endforeach; ?>
                        <?php if(count($itemNames) > 2): ?>
                        <div style="font-size: 11px; color: var(--primary);">+<?php echo count($itemNames) - 2; ?> more</div>
                        <?php endif; ?>
                    </td>
                    <td style="color: var(--primary); font-weight: 700;">$<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></td>
                    <td>
                        <span class="order-status status-<?php echo $order['order_status']; ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                    <td class="actions">
                        <a href="index.php?page=order_detail&id=<?php echo $order['id']; ?>" class="btn-admin-action btn-edit" title="View Details">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="index.php?page=messages&order_id=<?php echo $order['id']; ?>&user_id=<?php echo $order['user_id']; ?>" class="btn-admin-action btn-edit" title="Message Customer">
                            <i class="fa-solid fa-comment"></i>
                        </a>
                        <?php if($order['order_status'] == 'pending'): ?>
                        <button class="btn-admin-action btn-approve" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'processing')" title="Approve/Process">
                            <i class="fa-solid fa-check"></i>
                        </button>
                        <?php endif; ?>
                        <?php if($order['order_status'] == 'processing'): ?>
                        <button class="btn-admin-action btn-approve" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'completed')" title="Complete Order">
                            <i class="fa-solid fa-check-double"></i>
                        </button>
                        <button class="btn-admin-action btn-cancel" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'refunded')" title="Refund">
                            <i class="fa-solid fa-rotate-left"></i>
                        </button>
                        <?php endif; ?>
                        <?php if($order['order_status'] != 'completed' && $order['order_status'] != 'cancelled' && $order['order_status'] != 'refunded'): ?>
                        <button class="btn-admin-action btn-cancel" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'cancelled')" title="Cancel">
                            <i class="fa-solid fa-times"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
