<?php
if(!isLoggedIn()) {
    redirect('index.php?page=login');
}

$userId = getCurrentUserId();
$cartItems = $conn->query("
    SELECT c.id as cart_id, c.quantity, p.* 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = $userId
");

$total = 0;
while($item = $cartItems->fetch_assoc()) {
    $total += $item['price'] * $item['quantity'];
}

$cartItems->data_seek(0);

$_SESSION['cart_count'] = $cartItems->num_rows;
?>

<div class="cart-container">
    <h2 style="color: #fff; margin-bottom: 30px; font-size: 28px;">
        <i class="fa-solid fa-cart-shopping" style="color: var(--primary);"></i> My Cart
    </h2>
    
    <?php if($cartItems->num_rows == 0): ?>
    <div style="text-align: center; padding: 60px; color: rgba(255,255,255,0.5);">
        <i class="fa-solid fa-cart-shopping" style="font-size: 60px; margin-bottom: 20px;"></i>
        <p>Your cart is empty</p>
        <a href="index.php?page=shop" style="color: var(--primary); margin-top: 20px; display: inline-block;">
            <i class="fa-solid fa-arrow-right"></i> Continue Shopping
        </a>
    </div>
    <?php else: ?>
    <div class="cart-header">
        <span>Product</span>
        <span>Price</span>
        <span>Quantity</span>
        <span>Total</span>
        <span></span>
    </div>
    
    <?php while($item = $cartItems->fetch_assoc()): ?>
    <div class="cart-item">
        <div class="cart-item-product">
            <div class="cart-item-image">
                <i class="fa-solid fa-cube"></i>
            </div>
            <div class="cart-item-details">
                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                <span><?php echo htmlspecialchars($item['game']); ?></span>
            </div>
        </div>
        <div class="cart-item-price">$<?php echo number_format($item['price'], 2); ?></div>
        <div class="cart-item-qty">
            <input type="number" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" 
                   style="width: 60px; padding: 8px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; color: #fff; text-align: center;">
        </div>
        <div class="cart-item-total">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
        <div class="cart-item-actions">
            <button onclick="removeFromCart(<?php echo $item['cart_id']; ?>)" style="background: none; border: none; color: var(--danger); cursor: pointer; font-size: 18px;">
                <i class="fa-solid fa-trash"></i>
            </button>
        </div>
    </div>
    <?php endwhile; ?>
    
    <div class="cart-total">
        <h3>Total</h3>
        <div style="display: flex; align-items: center; gap: 20px;">
            <span class="total-amount">$<?php echo number_format($total, 2); ?></span>
            <a href="index.php?page=checkout" class="btn-checkout">
                <i class="fa-solid fa-credit-card"></i> Proceed to Checkout
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>
