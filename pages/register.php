<?php
if(isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif(strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $checkUser = $conn->query("SELECT id FROM users WHERE username = '$username' OR email = '$email'");
        if($checkUser->num_rows > 0) {
            $error = 'Username or email already exists';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', 'user')");
            
            $newUserId = $conn->insert_id;
            $_SESSION['user_id'] = $newUserId;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'user';
            
            $conn->query("INSERT INTO notifications (user_id, title, message, is_global) 
                          VALUES ($newUserId, 'Welcome to MarketBlox!', 'Thank you for registering. Start shopping now!', 0)");
            
            redirect('index.php');
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h2><i class="fa-solid fa-user-plus" style="color: var(--primary);"></i> Register</h2>
        
        <?php if($error): ?>
        <div style="background: rgba(255,71,87,0.2); border: 1px solid var(--danger); border-radius: 10px; padding: 15px; margin-bottom: 20px; color: var(--danger);">
            <i class="fa-solid fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Choose a username">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Create a password">
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required placeholder="Confirm your password">
            </div>
            <button type="submit" class="btn-auth">
                <i class="fa-solid fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="auth-footer">
            Already have an account? <a href="index.php?page=login">Login here</a>
        </div>
    </div>
</div>
