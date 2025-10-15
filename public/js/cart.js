// Cart page functionality
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
    setupEventListeners();
});

function setupEventListeners() {
    // Clear cart button
    const clearCartBtn = document.getElementById('clearCartBtn');
    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', clearCart);
    }
    
    // Checkout button
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', proceedToCheckout);
    }
}

async function loadCart() {
    try {
        const response = await API.getCart();
        
        if (response.success) {
            if (response.data.cart_items && response.data.cart_items.length > 0) {
                displayCartItems(response.data.cart_items);
                updateSummary(response.data);
            } else {
                showEmptyCart();
            }
        } else {
            showNotification('حدث خطأ في تحميل السلة: ' + response.message, 'error');
            showEmptyCart();
        }
    } catch (error) {
        console.error('Error loading cart:', error);
        showNotification('حدث خطأ في تحميل السلة', 'error');
        showEmptyCart();
    }
}

function displayCartItems(items) {
    const container = document.getElementById('cartList');
    
    if (!container) return;
    
    container.innerHTML = items.map(item => `
        <div class="cart-item" data-item-id="${item.id}">
            <img src="${item.product.image_url || 'images/placeholder.png'}" 
                 alt="${item.product.name}" class="cart-item-image">
            <div class="cart-item-details">
                <h4 class="cart-item-name">${item.product.name}</h4>
                <p class="cart-item-price">${item.product.price} ريال</p>
                <div class="cart-item-controls">
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" 
                               min="1" max="100" 
                               onchange="updateQuantity(${item.id}, this.value)">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                    </div>
                    <button class="remove-item-btn" onclick="removeItem(${item.id})">
                        حذف
                    </button>
                </div>
            </div>
        </div>
    `).join('');
    
    // إظهار قائمة السلة وإخفاء السلة الفارغة
    container.style.display = 'block';
    const emptyCart = document.getElementById('emptyCart');
    if (emptyCart) {
        emptyCart.style.display = 'none';
    }
}

function updateSummary(cartData) {
    const itemsCount = cartData.cart_items.length;
    const subtotal = cartData.cart_items.reduce((sum, item) => 
        sum + (item.quantity * item.product.price), 0);
    const tax = subtotal * 0.15; // 15% tax
    const total = subtotal + tax;
    
    document.getElementById('itemsCount').textContent = itemsCount;
    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' ريال';
    document.getElementById('tax').textContent = tax.toFixed(2) + ' ريال';
    document.getElementById('total').textContent = total.toFixed(2) + ' ريال';
}

function showEmptyCart() {
    // إخفاء السلة الفارغة إذا كانت موجودة
    const emptyCart = document.getElementById('emptyCart');
    if (emptyCart) {
        emptyCart.style.display = 'none';
    }
    
    // إظهار قائمة السلة
    const cartList = document.getElementById('cartList');
    if (cartList) {
        cartList.style.display = 'block';
    }
    
    // إظهار زر الدفع
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.style.display = 'block';
    }
}

async function updateQuantity(itemId, newQuantity) {
    if (newQuantity < 1) {
        removeItem(itemId);
        return;
    }
    
    try {
        const response = await API.updateCartItem(itemId, newQuantity);
        
        if (response.success) {
            // تحديث الكمية في الواجهة
            const quantityInput = document.querySelector(`[data-item-id="${itemId}"] .quantity-input`);
            if (quantityInput) {
                quantityInput.value = newQuantity;
            }
            
            // إعادة تحميل السلة
            loadCart();
        } else {
            showNotification('حدث خطأ في تحديث الكمية: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
        showNotification('حدث خطأ في تحديث الكمية', 'error');
    }
}

async function removeItem(itemId) {
    if (!confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟')) {
        return;
    }
    
    try {
        const response = await API.removeFromCart(itemId);
        
        if (response.success) {
            showNotification('تم حذف المنتج من السلة', 'success');
            loadCart();
        } else {
            showNotification('حدث خطأ في حذف المنتج: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error removing item:', error);
        showNotification('حدث خطأ في حذف المنتج', 'error');
    }
}

async function clearCart() {
    if (!confirm('هل أنت متأكد من مسح جميع المنتجات من السلة؟')) {
        return;
    }
    
    try {
        const response = await API.clearCart();
        
        if (response.success) {
            showNotification('تم مسح السلة بنجاح', 'success');
            loadCart();
        } else {
            showNotification('حدث خطأ في مسح السلة: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error clearing cart:', error);
        showNotification('حدث خطأ في مسح السلة', 'error');
    }
}

function proceedToCheckout() {
    window.location.href = 'checkout.html';
}
