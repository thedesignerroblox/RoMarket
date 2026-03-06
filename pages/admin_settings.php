<?php
if(!isAdmin()) {
    redirect('index.php');
}

$settings = $conn->query("SELECT * FROM payment_settings LIMIT 1")->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paypal = $_POST['paypal_email'] ?? '';
    $bitcoin = $_POST['bitcoin_address'] ?? '';
    $ethereum = $_POST['ethereum_address'] ?? '';
    $iban = $_POST['iban'] ?? '';
    $bankName = $_POST['bank_name'] ?? '';
    $accountHolder = $_POST['account_holder'] ?? '';
    
    $conn->query("UPDATE payment_settings SET 
        paypal_email = '$paypal',
        bitcoin_address = '$bitcoin',
        ethereum_address = '$ethereum',
        iban = '$iban',
        bank_name = '$bankName',
        account_holder = '$accountHolder'
        WHERE id = 1");
    
    $settings = $conn->query("SELECT * FROM payment_settings LIMIT 1")->fetch_assoc();
    
    echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Payment settings updated successfully!',
            timer: 1500
        });
    </script>";
}
?>

<div class="admin-container">
    <div class="admin-sidebar">
        <h3><i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i> Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="index.php?page=admin"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="index.php?page=admin_products"><i class="fa-solid fa-boxes-stacked"></i> Products</a></li>
            <li><a href="index.php?page=admin_orders"><i class="fa-solid fa-box-open"></i> Orders</a></li>
            <li><a href="index.php?page=admin_messages"><i class="fa-solid fa-comments"></i> Messages</a></li>
            <li><a href="index.php?page=admin_settings" class="active"><i class="fa-solid fa-cog"></i> Settings</a></li>
            <li><a href="index.php"><i class="fa-solid fa-arrow-left"></i> Back to Site</a></li>
        </ul>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h2><i class="fa-solid fa-cog" style="color: var(--primary);"></i> Payment Settings</h2>
        </div>
        
        <form method="POST" id="settingsForm">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <div class="form-section">
                    <h3><i class="fa-brands fa-paypal" style="color: #003087;"></i> PayPal</h3>
                    <div class="form-group">
                        <label>PayPal Email</label>
                        <input type="email" name="paypal_email" value="<?php echo htmlspecialchars($settings['paypal_email'] ?? ''); ?>" placeholder="admin@example.com">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fa-brands fa-bitcoin" style="color: #f7931a;"></i> Bitcoin</h3>
                    <div class="form-group">
                        <label>Bitcoin Address</label>
                        <input type="text" name="bitcoin_address" value="<?php echo htmlspecialchars($settings['bitcoin_address'] ?? ''); ?>" placeholder="Bitcoin wallet address">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fa-brands fa-ethereum" style="color: #627eea;"></i> Ethereum</h3>
                    <div class="form-group">
                        <label>Ethereum Address</label>
                        <input type="text" name="ethereum_address" value="<?php echo htmlspecialchars($settings['ethereum_address'] ?? ''); ?>" placeholder="Ethereum wallet address">
                    </div>
                </div>
                
                <div class="form-section">
                    <h3><i class="fa-solid fa-university" style="color: var(--primary);"></i> Bank Transfer</h3>
                    <div class="form-group">
                        <label>Bank Name</label>
                        <input type="text" name="bank_name" value="<?php echo htmlspecialchars($settings['bank_name'] ?? ''); ?>" placeholder="Bank name">
                    </div>
                    <div class="form-group">
                        <label>Account Holder</label>
                        <input type="text" name="account_holder" value="<?php echo htmlspecialchars($settings['account_holder'] ?? ''); ?>" placeholder="Account holder name">
                    </div>
                    <div class="form-group">
                        <label>IBAN</label>
                        <input type="text" name="iban" value="<?php echo htmlspecialchars($settings['iban'] ?? ''); ?>" placeholder="TR12 3456 7890 1234 5678 9012 34">
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 20px; padding: 20px; background: rgba(255,193,7,0.1); border: 1px solid var(--warning); border-radius: 12px;">
                <h4 style="color: var(--warning); margin-bottom: 10px;">
                    <i class="fa-solid fa-exclamation-triangle"></i> Important Note
                </h4>
                <p style="color: rgba(255,255,255,0.7); font-size: 14px;">
                    The user named <strong>"YUSUF"</strong> must write their IBAN information in this section. 
                    Please make sure all payment details are accurate before saving.
                </p>
            </div>
            
            <button type="submit" class="btn-auth" style="margin-top: 30px; width: auto; padding: 15px 40px;">
                <i class="fa-solid fa-save"></i> Save Settings
            </button>
        </form>
    </div>
</div>
