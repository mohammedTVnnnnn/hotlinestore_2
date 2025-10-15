// Main JavaScript functionality for HotLine
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Initialize common functionality
    setupEventListeners();
    checkAuthStatus();
    loadCartCount();
}

function setupEventListeners() {
    // CTA Call button
    const ctaCallBtn = document.getElementById('cta-call');
    if (ctaCallBtn) {
        ctaCallBtn.addEventListener('click', () => {
            alert('اتصال هاتفي: +995 591 03 51 12');
        });
    }

    // Enhanced button interactions
    setupButtonLoadingStates();
    setupInteractiveElements();
    setupSmoothAnimations();

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch(this.value);
            }
        });
    }

    const searchBtn = document.getElementById('searchBtn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                performSearch(searchInput.value);
            }
        });
    }
}

function checkAuthStatus() {
    const token = localStorage.getItem('auth_token');
    const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
    
    if (token && userInfo.name) {
        updateUserInterface(userInfo);
    } else {
        showLoginButtons();
    }
}

function updateUserInterface(userInfo) {
    // Hide login/register buttons
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    
    if (loginBtn) loginBtn.style.display = 'none';
    if (registerBtn) registerBtn.style.display = 'none';
    
    // Show user menu
    const userMenu = document.getElementById('userMenu');
    const userName = document.getElementById('userName');
    
    if (userMenu) {
        userMenu.style.display = 'block';
        if (userName) {
            userName.textContent = userInfo.name;
        }
    }
}

function showLoginButtons() {
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const userMenu = document.getElementById('userMenu');
    
    if (loginBtn) loginBtn.style.display = 'inline-block';
    if (registerBtn) registerBtn.style.display = 'inline-block';
    if (userMenu) userMenu.style.display = 'none';
}

async function loadCartCount() {
    const cartCount = document.querySelector('.cart-count');
    if (cartCount) {
        try {
            const response = await API.getCart();
            if (response.success) {
                const itemCount = response.data.cart_items ? response.data.cart_items.length : 0;
                cartCount.textContent = itemCount;
            } else {
                cartCount.textContent = '0';
            }
        } catch (error) {
            console.error('Error loading cart count:', error);
            cartCount.textContent = '0';
        }
    }
}

function performSearch(query) {
    if (query.trim()) {
        window.location.href = `products.html?search=${encodeURIComponent(query)}`;
    }
}

async function addToCart(productId, productName, price, image) {
    try {
        const response = await API.addToCart(productId, 1);
        
        if (response.success) {
            showNotification('تم إضافة المنتج للسلة بنجاح', 'success');
            loadCartCount();
        } else {
            showNotification('حدث خطأ في إضافة المنتج: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error adding to cart:', error);
        showNotification('حدث خطأ في إضافة المنتج للسلة', 'error');
    }
}

async function removeFromCart(productId) {
    try {
        const response = await API.removeFromCart(productId);
        
        if (response.success) {
            showNotification('تم حذف المنتج من السلة', 'success');
            loadCartCount();
        } else {
            showNotification('حدث خطأ في حذف المنتج: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error removing from cart:', error);
        showNotification('حدث خطأ في حذف المنتج من السلة', 'error');
    }
}

async function updateCartQuantity(productId, quantity) {
    try {
        if (quantity <= 0) {
            await removeFromCart(productId);
        } else {
            const response = await API.updateCartItem(productId, quantity);
            
            if (response.success) {
                loadCartCount();
            } else {
                showNotification('حدث خطأ في تحديث الكمية: ' + response.message, 'error');
            }
        }
    } catch (error) {
        console.error('Error updating cart quantity:', error);
        showNotification('حدث خطأ في تحديث الكمية', 'error');
    }
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Style the notification
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 5px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 1000;
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

function formatPrice(price) {
    return parseFloat(price).toFixed(2) + ' ريال';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('ar-SA');
}

// Animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Enhanced UI/UX Functions
function setupButtonLoadingStates() {
    // Add loading state to buttons that trigger async operations
    const buttons = document.querySelectorAll('.btn[data-async]');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const originalText = this.textContent;
            this.classList.add('loading');
            this.setAttribute('disabled', 'disabled');
            
            // Simulate async operation (replace with actual async call)
            setTimeout(() => {
                this.classList.remove('loading');
                this.removeAttribute('disabled');
                this.textContent = originalText;
                this.classList.add('success-bounce');
                
                setTimeout(() => {
                    this.classList.remove('success-bounce');
                }, 600);
            }, 2000);
        });
    });
}

function setupInteractiveElements() {
    // Add interactive class to clickable elements
    const interactiveElements = document.querySelectorAll('.card, .btn, .nav a, .social a');
    
    interactiveElements.forEach(element => {
        element.classList.add('interactive');
        
        // Add focus states for accessibility
        element.addEventListener('focus', function() {
            this.classList.add('focus-visible');
        });
        
        element.addEventListener('blur', function() {
            this.classList.remove('focus-visible');
        });
    });
}

function setupSmoothAnimations() {
    // Add fade-in animation to elements as they come into view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe cards and sections
    const elementsToAnimate = document.querySelectorAll('.card, .section, .stat-card');
    elementsToAnimate.forEach(el => {
        observer.observe(el);
    });
}

// Add skeleton loading for dynamic content
function showSkeletonLoading(container) {
    const skeletonHTML = `
        <div class="skeleton" style="height: 200px; border-radius: 12px; margin-bottom: 16px;"></div>
        <div class="skeleton" style="height: 20px; border-radius: 4px; margin-bottom: 8px;"></div>
        <div class="skeleton" style="height: 16px; border-radius: 4px; width: 70%;"></div>
    `;
    
    if (container) {
        container.innerHTML = skeletonHTML;
    }
}

// Enhanced error handling with visual feedback
function showError(message, element) {
    if (element) {
        element.classList.add('error-shake');
        setTimeout(() => {
            element.classList.remove('error-shake');
        }, 500);
    }
    
    // You can replace this with a proper notification system
    console.error(message);
}

// Success feedback
function showSuccess(message, element) {
    if (element) {
        element.classList.add('success-bounce');
        setTimeout(() => {
            element.classList.remove('success-bounce');
        }, 600);
    }
    
    console.log(message);
}

// Add pulse animation to important elements
function addPulseToElement(selector) {
    const element = document.querySelector(selector);
    if (element) {
        element.classList.add('pulse');
    }
}

// Remove pulse animation
function removePulseFromElement(selector) {
    const element = document.querySelector(selector);
    if (element) {
        element.classList.remove('pulse');
    }
}
