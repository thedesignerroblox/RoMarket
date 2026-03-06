<?php
if(!isAdmin()) {
    redirect('index.php');
}

$stats = [
    'users' => $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'],
    'products' => $conn->query("SELECT COUNT(*) as cnt FROM products")->fetch_assoc()['cnt'],
    'orders' => $conn->query("SELECT COUNT(*) as cnt FROM orders")->fetch_assoc()['cnt'],
    'pending_orders' => $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE order_status = 'pending'")->fetch_assoc()['cnt']
];

$recentOrders = $conn->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="index.php?page=admin" class="active"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="index.php?page=admin_products"><i class="fa-solid fa-boxes-stacked"></i> Products</a></li>
            <li><a href="index.php?page=admin_orders"><i class="fa-solid fa-box-open"></i> Orders</a></li>
            <li><a href="index.php?page=admin_messages"><i class="fa-solid fa-comments"></i> Messages</a></li>
            <li><a href="index.php?page=admin_settings"><i class="fa-solid fa-cog"></i> Settings</a></li>
            <li><a href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fa-solid fa-chart-line" style="color: var(--primary);"></i> Dashboard</h2>
        </div>
        
        <div class="admin-stats">
            <div class="stat-card">
                <i class="fa-solid fa-users"></i>
                <div class="stat-value"><?php echo $stats['users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-boxes-stacked"></i>
                <div class="stat-value"><?php echo $stats['products']; ?></div>
                <div class="stat-label">Products</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-box-open"></i>
                <div class="stat-value"><?php echo $stats['orders']; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-clock"></i>
                <div class="stat-value"><?php echo $stats['pending_orders']; ?></div>
                <div class="stat-label">Pending Orders</div>
            </div>
        </div>
        
        <h3 style="color: #fff; margin-bottom: 20px;"><i class="fa-solid fa-clock" style="color: var(--warning);"></i> Recent Orders</h3>
        
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $recentOrders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td>
                        <span class="order-status status-<?php echo $order['order_status']; ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 30px;">
            <h3 style="color: #fff; margin-bottom: 20px;"><i class="fa-solid fa-bell" style="color: var(--primary);"></i> Send Notification</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <input type="text" id="notif_title" placeholder="Notification Title" 
                       style="padding: 14px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: #fff;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" id="notif_global" style="width: 20px; height: 20px;">
                    <label for="notif_global" style="color: #fff;">Send to all users (Global)</label>
                </div>
            </div>
            <textarea id="notif_message" placeholder="Notification message..." rows="3" 
                      style="width: 100%; margin-top: 15px; padding: 14px 16px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; color: #fff; font-family: inherit;"></textarea>
            <button onclick="sendNotification()" style="margin-top: 15px; padding: 14px 30px; background: var(--gradient); border: none; border-radius: 10px; color: #fff; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-paper-plane"></i> Send Notification
            </button>
        </div>
    </div>
</div>
