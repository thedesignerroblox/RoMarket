<?php
if(!isAdmin()) {
    redirect('index.php');
}

$conversations = $conn->query("
    SELECT DISTINCT 
        CASE WHEN m.sender_id = 1 THEN m.receiver_id ELSE m.sender_id END as user_id,
        u.username,
        MAX(m.created_at) as last_message
    FROM messages m 
    JOIN users u ON u.id = CASE WHEN m.sender_id = 1 THEN m.receiver_id ELSE m.sender_id END
    WHERE m.sender_id = 1 OR m.receiver_id = 1
    GROUP BY user_id, u.username
    ORDER BY last_message DESC
");

$selectedUserId = $_GET['user_id'] ?? ($conversations->num_rows > 0 ? $conversations->fetch_assoc()['user_id'] : 0);
$conversations->data_seek(0);

$currentUserId = 1;
$messages = [];

if($selectedUserId) {
    $msgResult = $conn->query("
        SELECT m.*, u.username 
        FROM messages m 
        JOIN users u ON m.sender_id = u.id 
        WHERE (m.sender_id = $currentUserId AND m.receiver_id = $selectedUserId) 
           OR (m.sender_id = $selectedUserId AND m.receiver_id = $currentUserId)
        ORDER BY m.created_at ASC
    ");
    while($msg = $msgResult->fetch_assoc()) {
        $messages[] = $msg;
    }
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = $_POST['message'];
    $orderId = $_POST['order_id'] ?? null;
    
    $conn->query("INSERT INTO messages (sender_id, receiver_id, order_id, message) VALUES ($currentUserId, $selectedUserId, " . ($orderId ? $orderId : "NULL") . ", '$message')");
    redirect('index.php?page=admin_messages&user_id=' . $selectedUserId);
}
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="index.php?page=admin"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="index.php?page=admin_products"><i class="fa-solid fa-boxes-stacked"></i> Products</a></li>
            <li><a href="index.php?page=admin_orders"><i class="fa-solid fa-box-open"></i> Orders</a></li>
            <li><a href="index.php?page=admin_messages" class="active"><i class="fa-solid fa-comments"></i> Messages</a></li>
            <li><a href="index.php?page=admin_settings"><i class="fa-solid fa-cog"></i> Settings</a></li>
            <li><a href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fa-solid fa-comments" style="color: var(--primary);"></i> Messages</h2>
        </div>
        
        <div class="messages-container">
            <div class="conversations-list">
                <h4 style="color: #fff; margin-bottom: 15px;">Conversations</h4>
                <?php if($conversations->num_rows == 0): ?>
                <p style="color: rgba(255,255,255,0.5); text-align: center; padding: 20px;">No conversations yet</p>
                <?php else: ?>
                    <?php while($conv = $conversations->fetch_assoc()): ?>
                    <a href="index.php?page=admin_messages&user_id=<?php echo $conv['user_id']; ?>" 
                       class="conversation-item <?php echo $selectedUserId == $conv['user_id'] ? 'active' : ''; ?>" 
                       id="conv_<?php echo $conv['user_id']; ?>">
                        <h4><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($conv['username']); ?></h4>
                        <p>Click to view conversation</p>
                    </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            
            <div class="chat-area">
                <?php if($selectedUserId): ?>
                <?php 
                $user = $conn->query("SELECT username FROM users WHERE id = $selectedUserId")->fetch_assoc();
                ?>
                <div style="padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <h4 style="color: #fff;"><i class="fa-solid fa-user" style="color: var(--primary);"></i> <?php echo htmlspecialchars($user['username']); ?></h4>
                </div>
                
                <div class="chat-messages" id="chat_messages">
                    <?php foreach($messages as $msg): ?>
                    <div class="chat-message <?php echo $msg['sender_id'] == $currentUserId ? 'sent' : 'received'; ?>">
                        <?php echo htmlspecialchars($msg['message']); ?>
                        <div style="font-size: 10px; opacity: 0.7; margin-top: 5px;">
                            <?php echo date('H:i', strtotime($msg['created_at'])); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if(empty($messages)): ?>
                    <p style="color: rgba(255,255,255,0.5); text-align: center; padding: 20px;">No messages yet</p>
                    <?php endif; ?>
                </div>
                
                <form method="POST" class="chat-input">
                    <input type="hidden" name="order_id" value="<?php echo $_GET['order_id'] ?? ''; ?>">
                    <input type="text" name="message" placeholder="Type your message..." required>
                    <button type="submit"><i class="fa-solid fa-paper-plane"></i> Send</button>
                </form>
                <?php else: ?>
                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: rgba(255,255,255,0.5);">
                    Select a conversation to view messages
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
