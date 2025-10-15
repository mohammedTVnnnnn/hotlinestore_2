// Checkout page functionality
document.addEventListener('DOMContentLoaded', function() {
    loadCartForCheckout();
    setupEventListeners();
    loadUserInfo();
});

function setupEventListeners() {
    const form = document.getElementById('checkoutForm');
    if (form) {
        form.addEventListener('submit', handleCheckout);
    }
}

async function loadCartForCheckout() {
    try {
        const response = await API.getCart();
        
        if (response.success) {
            if (response.data.cart_items && response.data.cart_items.length > 0) {
                displayOrderItems(response.data.cart_items);
                updateOrderTotals(response.data.cart_items);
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

function displayOrderItems(items) {
    const container = document.getElementById('orderItems');
    
    if (!container) return;
    
    container.innerHTML = items.map(item => `
        <div class="order-item">
            <img src="${item.product.image_url || 'images/placeholder.png'}" 
                 alt="${item.product.name}" class="order-item-image">
            <div class="order-item-details">
                <h4 class="order-item-name">${item.product.name}</h4>
                <p class="order-item-quantity">الكمية: ${item.quantity}</p>
                <p class="order-item-price">${(item.quantity * item.product.price).toFixed(2)} ريال</p>
            </div>
        </div>
    `).join('');
}

function updateOrderTotals(items) {
    const subtotal = items.reduce((sum, item) => 
        sum + (item.quantity * item.product.price), 0);
    const tax = subtotal * 0.15; // 15% tax
    const total = subtotal + tax;
    
    document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' ريال';
    document.getElementById('tax').textContent = tax.toFixed(2) + ' ريال';
    document.getElementById('total').textContent = total.toFixed(2) + ' ريال';
}

async function loadUserInfo() {
    try {
        const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
        
        if (userInfo.name) {
            document.getElementById('customerName').value = userInfo.name || '';
            document.getElementById('customerEmail').value = userInfo.email || '';
            document.getElementById('customerPhone').value = userInfo.phone || '';
            document.getElementById('shippingAddress').value = userInfo.address || '';
            document.getElementById('shippingCity').value = userInfo.city || '';
            document.getElementById('shippingPostalCode').value = userInfo.postal_code || '';
        }
    } catch (error) {
        console.error('Error loading user info:', error);
    }
}

async function handleCheckout(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitOrder');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري المعالجة...';
    
    try {
        const formData = new FormData(e.target);
        const checkoutData = {
            customer_name: formData.get('customerName'),
            customer_email: formData.get('customerEmail'),
            customer_phone: formData.get('customerPhone'),
            shipping_address: formData.get('shippingAddress'),
            shipping_city: formData.get('shippingCity'),
            shipping_postal_code: formData.get('shippingPostalCode'),
            payment_method: formData.get('payment_method'),
            notes: formData.get('notes')
        };
        
        const response = await API.checkout(checkoutData);
        
        if (response.success) {
            showNotification('تم تأكيد الطلب بنجاح!', 'success');
            // مسح السلة بعد الطلب الناجح
            await API.clearCart();
            // توجيه إلى صفحة الفواتير
            setTimeout(() => {
                window.location.href = 'invoices.html';
            }, 2000);
        } else {
            showNotification('حدث خطأ في تأكيد الطلب: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error processing checkout:', error);
        showNotification('حدث خطأ في معالجة الطلب', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'تأكيد الطلب';
    }
}

function getPaymentMethodName(method) {
    const methods = {
        'cash': 'الدفع عند الاستلام',
        'card': 'بطاقة ائتمان',
        'bank_transfer': 'تحويل بنكي'
    };
    return methods[method] || method;
}

function showEmptyCart() {
    const orderItems = document.getElementById('orderItems');
    if (orderItems) {
        orderItems.innerHTML = '<p style="text-align: center; padding: 2rem; color: #7f8c8d;">السلة فارغة</p>';
    }
}
