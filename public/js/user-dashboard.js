/**
 * User Dashboard JavaScript
 * إدارة لوحة تحكم المستخدم والتفاعلات
 */

class UserDashboard {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateCartCount();
        this.setupNotifications();
    }

    setupEventListeners() {
        // تحديث عداد السلة
        document.addEventListener('cartUpdated', (e) => {
            this.updateCartCount(e.detail.count);
        });

        // إدارة الإشعارات
        this.setupNotificationListeners();

        // إدارة التبويبات
        this.setupTabSwitching();

        // إدارة النماذج
        this.setupFormHandlers();
    }

    setupNotificationListeners() {
        // إظهار إشعارات النجاح
        if (window.location.search.includes('success=')) {
            const urlParams = new URLSearchParams(window.location.search);
            const message = urlParams.get('success');
            this.showNotification(message, 'success');
        }

        // إظهار إشعارات الخطأ
        if (window.location.search.includes('error=')) {
            const urlParams = new URLSearchParams(window.location.search);
            const message = urlParams.get('error');
            this.showNotification(message, 'error');
        }
    }

    setupTabSwitching() {
        // التبديل بين التبويبات
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', (e) => {
                const tabName = e.target.getAttribute('onclick')?.match(/showTab\('([^']+)'\)/)?.[1];
                if (tabName) {
                    this.showTab(tabName);
                }
            });
        });
    }

    setupFormHandlers() {
        // معالجة نماذج AJAX
        document.querySelectorAll('form[data-ajax="true"]').forEach(form => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.handleAjaxForm(form);
            });
        });
    }

    showTab(tabName) {
        // إخفاء جميع المحتويات
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        
        // إزالة التفعيل من جميع الأزرار
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        
        // إظهار المحتوى المحدد
        const targetContent = document.getElementById(tabName);
        if (targetContent) {
            targetContent.classList.add('active');
        }
        
        // تفعيل الزر المحدد
        const targetButton = document.querySelector(`[onclick*="showTab('${tabName}')"]`);
        if (targetButton) {
            targetButton.classList.add('active');
        }
    }

    updateCartCount(count = null) {
        const cartCountElement = document.querySelector('.cart-count');
        if (cartCountElement) {
            if (count !== null) {
                cartCountElement.textContent = count;
            } else {
                // جلب عدد العناصر من الخادم
                this.fetchCartCount();
            }
        }
    }

    async fetchCartCount() {
        try {
            const response = await fetch('/api/cart/count', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                const cartCountElement = document.querySelector('.cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.count || 0;
                }
            }
        } catch (error) {
            console.error('Error fetching cart count:', error);
        }
    }

    async addToCart(productId, quantity = 1) {
        try {
            const response = await fetch('/user/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('تم إضافة المنتج للسلة بنجاح', 'success');
                this.updateCartCount(data.cart_count);
                
                // إطلاق حدث تحديث السلة
                document.dispatchEvent(new CustomEvent('cartUpdated', {
                    detail: { count: data.cart_count }
                }));
            } else {
                this.showNotification(data.message || 'حدث خطأ في إضافة المنتج', 'error');
            }
        } catch (error) {
            console.error('Error adding to cart:', error);
            this.showNotification('حدث خطأ في إضافة المنتج', 'error');
        }
    }

    async updateCartItem(itemId, quantity) {
        try {
            const response = await fetch(`/user/cart/update/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ quantity: quantity })
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('تم تحديث الكمية بنجاح', 'success');
                this.updateCartCount();
            } else {
                this.showNotification(data.message || 'حدث خطأ في تحديث الكمية', 'error');
            }
        } catch (error) {
            console.error('Error updating cart item:', error);
            this.showNotification('حدث خطأ في تحديث الكمية', 'error');
        }
    }

    async removeFromCart(itemId) {
        if (confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟')) {
            try {
                const response = await fetch(`/user/cart/remove/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('تم حذف المنتج من السلة', 'success');
                    this.updateCartCount();
                    
                    // إزالة العنصر من الواجهة
                    const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);
                    if (cartItem) {
                        cartItem.remove();
                    }
                } else {
                    this.showNotification(data.message || 'حدث خطأ في حذف المنتج', 'error');
                }
            } catch (error) {
                console.error('Error removing from cart:', error);
                this.showNotification('حدث خطأ في حذف المنتج', 'error');
            }
        }
    }

    async clearCart() {
        if (confirm('هل أنت متأكد من مسح السلة بالكامل؟')) {
            try {
                const response = await fetch('/user/cart/clear', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification('تم مسح السلة بنجاح', 'success');
                    this.updateCartCount(0);
                    location.reload();
                } else {
                    this.showNotification(data.message || 'حدث خطأ في مسح السلة', 'error');
                }
            } catch (error) {
                console.error('Error clearing cart:', error);
                this.showNotification('حدث خطأ في مسح السلة', 'error');
            }
        }
    }

    showNotification(message, type = 'info') {
        // إنشاء عنصر الإشعار
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-message">${message}</span>
                <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
            </div>
        `;

        // إضافة الأنماط
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
            color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
            border: 1px solid ${type === 'success' ? '#c3e6cb' : type === 'error' ? '#f5c6cb' : '#bee5eb'};
            border-radius: 8px;
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 1000;
            max-width: 400px;
            animation: slideIn 0.3s ease;
        `;

        // إضافة الإشعار للصفحة
        document.body.appendChild(notification);

        // إزالة الإشعار تلقائياً بعد 5 ثوان
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }

    async handleAjaxForm(form) {
        const formData = new FormData(form);
        const url = form.action;
        const method = form.method || 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification(data.message || 'تم الحفظ بنجاح', 'success');
                
                // إعادة تحميل الصفحة إذا لزم الأمر
                if (data.reload) {
                    setTimeout(() => location.reload(), 1000);
                }
            } else {
                this.showNotification(data.message || 'حدث خطأ في الحفظ', 'error');
            }
        } catch (error) {
            console.error('Error handling form:', error);
            this.showNotification('حدث خطأ في الحفظ', 'error');
        }
    }

    // دوال مساعدة للتفاعل مع المنتجات
    quickAddToCart(productId, quantity = 1) {
        this.addToCart(productId, quantity);
    }

    // دوال مساعدة للتفاعل مع الفواتير
    downloadInvoice(invoiceId) {
        // يمكن إضافة وظيفة تحميل الفاتورة هنا
        this.showNotification('سيتم إضافة وظيفة تحميل الفاتورة قريباً', 'info');
    }

    reorder(invoiceId) {
        if (confirm('هل تريد إضافة جميع منتجات هذا الطلب إلى السلة؟')) {
            // يمكن إضافة وظيفة إعادة الطلب هنا
            this.showNotification('سيتم إضافة وظيفة إعادة الطلب قريباً', 'info');
        }
    }

    cancelOrder(invoiceId) {
        if (confirm('هل أنت متأكد من إلغاء هذا الطلب؟')) {
            // يمكن إضافة وظيفة إلغاء الطلب هنا
            this.showNotification('سيتم إضافة وظيفة إلغاء الطلب قريباً', 'info');
        }
    }
}

// تهيئة لوحة التحكم عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    window.userDashboard = new UserDashboard();
});

// دوال عامة للاستخدام في HTML
function showTab(tabName) {
    if (window.userDashboard) {
        window.userDashboard.showTab(tabName);
    }
}

function updateQuantity(itemId, newQuantity) {
    if (window.userDashboard) {
        window.userDashboard.updateCartItem(itemId, newQuantity);
    }
}

function removeItem(itemId) {
    if (window.userDashboard) {
        window.userDashboard.removeFromCart(itemId);
    }
}

function clearCart() {
    if (window.userDashboard) {
        window.userDashboard.clearCart();
    }
}

function proceedToCheckout() {
    window.location.href = '/checkout';
}

function downloadInvoice(invoiceId) {
    if (window.userDashboard) {
        window.userDashboard.downloadInvoice(invoiceId);
    }
}

function reorder(invoiceId) {
    if (window.userDashboard) {
        window.userDashboard.reorder(invoiceId);
    }
}

function cancelOrder(invoiceId) {
    if (window.userDashboard) {
        window.userDashboard.cancelOrder(invoiceId);
    }
}

// إضافة أنماط CSS للرسوم المتحركة
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        margin-left: 10px;
        opacity: 0.7;
    }
    
    .notification-close:hover {
        opacity: 1;
    }
`;
document.head.appendChild(style);

