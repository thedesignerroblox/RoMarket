<?php
if(!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$notifications = $conn->query("SELECT * FROM notifications WHERE user_id = $userId OR is_global = 1 ORDER BY created_at DESC");
?>

<div class="orders-container">
    <div class="orders-header">
        <h2><i class="fa-solid fa-bell" style="color: var(--primary);"></i> Notifications</h2>
    </div>
    
    <?php if($notifications->num_rows == 0): ?>
    <div style="text-align: center; padding: 60px; color: rgba(255,255,255,0.5);">
        <i class="fa-solid fa-bell-slash" style="font-size: 60px; margin-bottom: 20px;"></i>
        <p>No notifications yet</p>
    </div>
    <?php else: ?>
    <div class="notifications-list">
        <?php while($notif = $notifications->fetch_assoc()): ?>
        <div class="notification-item">
            <div class="notification-title">
                <i class="fa-solid fa-bell" style="color: var(--primary);"></i> 
                <?php echo htmlspecialchars($notif['title']); ?>
                <?php if($notif['is_global']): ?>
                <span style="background: var(--primary); font-size: 10px; padding: 2px 8px; border-radius: 10px; margin-left: 10px;">GLOBAL</span>
                <?php endif; ?>
            </div>
            <div class="notification-message"><?php echo htmlspecialchars($notif['message']); ?></div>
            <div class="notification-time">
                <i class="fa-solid fa-clock"></i> <?php echo date('M d, Y H:i', strtotime($notif['created_at'])); ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>
