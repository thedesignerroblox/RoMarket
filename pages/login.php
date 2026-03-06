<?php
if(isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = $conn->query("SELECT * FROM users WHERE username = '$username' OR email = '$username'");
    
    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            redirect('index.php');
        } else {
            $error = 'Invalid password';
        }
    } else {
        $error = 'User not found';
    }
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h2><i class="fa-solid fa-sign-in-alt" style="color: var(--primary);"></i> Login</h2>
        
        <?php if($error): ?>
        <div style="background: rgba(255,71,87,0.2); border: 1px solid var(--danger); border-radius: 10px; padding: 15px; margin-bottom: 20px; color: var(--danger);">
            <i class="fa-solid fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username or Email</label>
                <input type="text" name="username" required placeholder="Enter username or email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn-auth">
                <i class="fa-solid fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <div class="auth-footer">
            Don't have an account? <a href="index.php?page=register">Register now</a>
        </div>
        
        <div style="margin-top: 30px; padding: 15px; background: rgba(255,107,53,0.1); border-radius: 10px; border: 1px solid rgba(255,107,53,0.3);">
            <div style="color: var(--primary); font-weight: 600; margin-bottom: 10px;">
                <i class="fa-solid fa-shield-halved"></i> Admin Login
            </div>
            <div style="color: rgba(255,255,255,0.7); font-size: 13px;">
                Username: <strong>ADMIN</strong><br>
                Password: <strong>Admin123!</strong>
            </div>
        </div>
    </div>
</div>
