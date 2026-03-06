// MarketBlox - Main JavaScript

// Cart Functions
function addToCart(productId) {
    fetch('api/cart.php?action=add&product_id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Added to Cart!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                updateCartCount();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message
                });
            }
        });
}

function removeFromCart(cartId) {
    Swal.fire({
        title: 'Remove from Cart?',
        text: 'Are you sure you want to remove this item?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff6b35',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, remove it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('api/cart.php?action=remove&cart_id=' + cartId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        }
    });
}

function updateCartCount() {
    fetch('api/cart.php?action=count')
        .then(response => response.json())
        .then(data => {
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = data.count;
            }
        });
}

// Payment Method Selection
function selectPaymentMethod(method) {
    document.querySelectorAll('.payment-method').forEach(el => {
        el.classList.remove('selected');
    });
    event.target.closest('.payment-method').classList.add('selected');
    document.getElementById('selected_payment').value = method;
}

// Order Functions
function updateOrderStatus(orderId, status) {
    Swal.fire({
        title: 'Update Order Status',
        text: 'Are you sure you want to ' + status + ' this order?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff6b35',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('api/orders.php?action=update_status&order_id=' + orderId + '&status=' + status)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: data.message,
                            timer: 1500
                        }).then(() => location.reload());
                    }
                });
        }
    });
}

// Product Functions
function openProductModal(productId = null) {
    const modal = document.getElementById('productModal');
    modal.classList.add('active');
    
    if (productId) {
        fetch('api/products.php?action=get&id=' + productId)
            .then(response => response.json())
            .then(data => {
                document.getElementById('product_id').value = data.id;
                document.getElementById('product_name').value = data.name;
                document.getElementById('product_description').value = data.description;
                document.getElementById('product_price').value = data.price;
                document.getElementById('product_category').value = data.category;
                document.getElementById('product_game').value = data.game;
                document.getElementById('product_rarity').value = data.rarity;
                document.getElementById('product_stock').value = data.stock;
            });
    } else {
        document.getElementById('productForm').reset();
        document.getElementById('product_id').value = '';
    }
}

function closeProductModal() {
    document.getElementById('productModal').classList.remove('active');
}

function saveProduct() {
    const formData = new FormData(document.getElementById('productForm'));
    formData.append('action', 'save');
    
    fetch('api/products.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 1500
            }).then(() => {
                closeProductModal();
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    });
}

function deleteProduct(productId) {
    Swal.fire({
        title: 'Delete Product',
        text: 'Are you sure you want to delete this product?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff4757',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('api/products.php?action=delete&id=' + productId)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: data.message,
                            timer: 1500
                        }).then(() => location.reload());
                    }
                });
        }
    });
}

// Settings Functions
function saveSettings() {
    const formData = new FormData(document.getElementById('settingsForm'));
    formData.append('action', 'save_settings');
    
    fetch('api/settings.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                timer: 1500
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    });
}

// Notification Functions
function sendNotification() {
    const formData = new FormData();
    formData.append('action', 'send');
    formData.append('title', document.getElementById('notif_title').value);
    formData.append('message', document.getElementById('notif_message').value);
    formData.append('is_global', document.getElementById('notif_global').checked ? '1' : '0');
    
    fetch('api/notifications.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Sent!',
                text: data.message,
                timer: 1500
            }).then(() => {
                document.getElementById('notif_title').value = '';
                document.getElementById('notif_message').value = '';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    });
}

// Message Functions
function sendMessage(orderId) {
    const message = document.getElementById('message_input_' + orderId).value;
    if (!message.trim()) return;
    
    const formData = new FormData();
    formData.append('action', 'send');
    formData.append('order_id', orderId);
    formData.append('message', message);
    
    fetch('api/messages.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function loadConversation(userId, orderId = null) {
    document.querySelectorAll('.conversation-item').forEach(el => {
        el.classList.remove('active');
    });
    document.getElementById('conv_' + userId).classList.add('active');
    
    fetch('api/messages.php?action=get&user_id=' + userId + (orderId ? '&order_id=' + orderId : ''))
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('chat_messages');
            container.innerHTML = '';
            data.messages.forEach(msg => {
                const div = document.createElement('div');
                div.className = 'chat-message ' + (msg.sender_id == currentUserId ? 'sent' : 'received');
                div.textContent = msg.message;
                container.appendChild(div);
            });
        });
}

// Search and Filter
function searchProducts(query) {
    window.location.href = 'index.php?page=shop&search=' + encodeURIComponent(query);
}

function filterByCategory(category) {
    window.location.href = 'index.php?page=shop&category=' + category;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count on page load
    updateCartCount();
    
    // Close modals on outside click
    document.querySelectorAll('.form-modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });
});
