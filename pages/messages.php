<?php
if(!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$adminId = 1;

$conversations = $conn->query("
    SELECT DISTINCT 
        CASE WHEN m.sender_id = $userId THEN m.receiver_id ELSE m.sender_id END as other_user_id,
        u.username, u.role,
        (SELECT message FROM messages WHERE (sender_id = $userId AND receiver_id = other_user_id) OR (sender_id = other_user_id AND receiver_id = $userId) ORDER BY created_at DESC LIMIT 1) as last_message,
        MAX(m.created_at) as last_time
    FROM messages m 
    JOIN users u ON u.id = CASE WHEN m.sender_id = $userId THEN m.receiver_id ELSE m.sender_id END
    WHERE m.sender_id = $userId OR m.receiver_id = $userId
    GROUP BY other_user_id, u.username, u.role
    ORDER BY last_time DESC
");

$selectedUserId = $_GET['user_id'] ?? $adminId;

$messages = $conn->query("
    SELECT m.*, u.username 
    FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE (m.sender_id = $userId AND m.receiver_id = $selectedUserId) 
       OR (m.sender_id = $selectedUserId AND m.receiver_id = $userId)
    ORDER BY m.created_at ASC
");

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = $_POST['message'];
    $orderId = $_POST['order_id'] ?? null;
    
    $conn->query("INSERT INTO messages (sender_id, receiver_id, order_id, message) VALUES ($userId, $selectedUserId, " . ($orderId ? $orderId : "NULL") . ", '$message')");
    redirect('index.php?page=messages&user_id=' . $selectedUserId);
}
?>

<div class="orders-container">
    <div class="orders-header">
        <h2><i class="fa-solid fa-comments" style="color: var(--primary);"></i> Messages</h2>
    </div>
    
    <div class="messages-container">
        <div class="conversations-list">
            <h4 style="color: #fff; margin-bottom: 15px;">Conversations</h4>
            <a href="index.php?page=messages&user_id=1" 
               class="conversation-item <?php echo $selectedUserId == 1 ? 'active' : ''; ?>" 
               id="conv_1">
                <h4><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> ADMIN</h4>
                <p>Contact support</p>
            </a>
            
            <?php 
            $conversations->data_seek(0);
            while($conv = $conversations->fetch_assoc()): 
                if($conv['other_user_id'] != 1):
            ?>
            <a href="index.php?page=messages&user_id=<?php echo $conv['other_user_id']; ?>" 
               class="conversation-item <?php echo $selectedUserId == $conv['other_user_id'] ? 'active' : ''; ?>" 
               id="conv_<?php echo $conv['other_user_id']; ?>">
                <h4><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($conv['username']); ?></h4>
                <p><?php echo htmlspecialchars($conv['last_message'] ?? 'No messages'); ?></p>
            </a>
            <?php endif; endwhile; ?>
        </div>
        
        <div class="chat-area">
            <?php 
            $user = $conn->query("SELECT username, role FROM users WHERE id = $selectedUserId")->fetch_assoc();
            ?>
            <div style="padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                <h4 style="color: #fff;">
                    <i class="fa-solid <?php echo $user['role'] == 'admin' ? 'fa-shield-halved' : 'fa-user'; ?>" 
                       style="color: <?php echo $user['role'] == 'admin' ? 'var(--primary)' : '#fff'; ?>;"></i> 
                    <?php echo htmlspecialchars($user['username']); ?>
                </h4>
            </div>
            
            <div class="chat-messages" id="chat_messages">
                <?php while($msg = $messages->fetch_assoc()): ?>
                <div class="chat-message <?php echo $msg['sender_id'] == $userId ? 'sent' : 'received'; ?>">
                    <?php echo htmlspecialchars($msg['message']); ?>
                    <div style="font-size: 10px; opacity: 0.7; margin-top: 5px;">
                        <?php echo date('H:i', strtotime($msg['created_at'])); ?>
                    </div>
                </div>
                <?php endwhile; ?>
                
                <?php if($messages->num_rows == 0): ?>
                <p style="color: rgba(255,255,255,0.5); text-align: center; padding: 20px;">No messages yet. Start the conversation!</p>
                <?php endif; ?>
            </div>
            
            <form method="POST" class="chat-input">
                <input type="hidden" name="order_id" value="<?php echo $_GET['order_id'] ?? ''; ?>">
                <input type="text" name="message" placeholder="Type your message..." required>
                <button type="submit"><i class="fa-solid fa-paper-plane"></i> Send</button>
            </form>
        </div>
    </div>
</div>
