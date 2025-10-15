// Profile page functionality
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAuth()) return;
    
    loadUserProfile();
    setupEventListeners();
});

function setupEventListeners() {
    // Profile form
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', handleProfileUpdate);
    }
    
    // Change password button
    const changePasswordBtn = document.getElementById('changePasswordBtn');
    if (changePasswordBtn) {
        changePasswordBtn.addEventListener('click', openPasswordModal);
    }
    
    // Logout button
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', logout);
    }
    
    // Password form
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', handlePasswordChange);
    }
    
    // Modal close buttons
    const closePasswordModal = document.getElementById('closePasswordModal');
    const cancelPasswordBtn = document.getElementById('cancelPasswordBtn');
    
    if (closePasswordModal) {
        closePasswordModal.addEventListener('click', closePasswordModal);
    }
    if (cancelPasswordBtn) {
        cancelPasswordBtn.addEventListener('click', closePasswordModal);
    }
}

async function loadUserProfile() {
    try {
        const response = await API.getUser('me');
        
        if (response.success) {
            const user = response.data;
            
            // Fill form fields
            document.getElementById('name').value = user.name || '';
            document.getElementById('email').value = user.email || '';
            document.getElementById('phone').value = user.phone || '';
            document.getElementById('company').value = user.company || '';
            document.getElementById('address').value = user.address || '';
            
            // Load user stats
            loadUserStats();
        } else {
            showNotification('حدث خطأ في تحميل البيانات: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading user profile:', error);
        showNotification('حدث خطأ في تحميل البيانات', 'error');
    }
}

async function loadUserStats() {
    try {
        const response = await API.getInvoices({ per_page: 1000 });
        
        if (response.success) {
            const invoices = response.data || [];
            const totalOrders = invoices.length;
            const totalSpent = invoices.reduce((sum, invoice) => sum + parseFloat(invoice.total), 0);
            
            const totalOrdersEl = document.getElementById('totalOrders');
            const totalSpentEl = document.getElementById('totalSpent');
            
            if (totalOrdersEl) totalOrdersEl.textContent = totalOrders;
            if (totalSpentEl) totalSpentEl.textContent = totalSpent.toFixed(2) + ' ريال';
        }
    } catch (error) {
        console.error('Error loading user stats:', error);
        const totalOrdersEl = document.getElementById('totalOrders');
        const totalSpentEl = document.getElementById('totalSpent');
        
        if (totalOrdersEl) totalOrdersEl.textContent = '0';
        if (totalSpentEl) totalSpentEl.textContent = '0.00 ريال';
    }
}

async function handleProfileUpdate(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const userData = {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        company: formData.get('company'),
        address: formData.get('address')
    };
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري الحفظ...';
    
    try {
        const response = await API.updateUser('me', userData);
        
        if (response.success) {
            // Update stored user info
            const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
            const updatedUserInfo = { ...userInfo, ...userData };
            localStorage.setItem('user_info', JSON.stringify(updatedUserInfo));
            
            showNotification('تم تحديث البيانات بنجاح', 'success');
        } else {
            showNotification('حدث خطأ في تحديث البيانات: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error updating profile:', error);
        showNotification('حدث خطأ في تحديث البيانات', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'حفظ التغييرات';
    }
}

function openPasswordModal() {
    document.getElementById('passwordModal').style.display = 'block';
}

function closePasswordModal() {
    document.getElementById('passwordModal').style.display = 'none';
    document.getElementById('passwordForm').reset();
}

async function handlePasswordChange(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const passwordData = {
        currentPassword: formData.get('currentPassword'),
        newPassword: formData.get('newPassword'),
        confirmNewPassword: formData.get('confirmNewPassword')
    };
    
    // Validate passwords match
    if (passwordData.newPassword !== passwordData.confirmNewPassword) {
        showNotification('كلمات المرور الجديدة غير متطابقة', 'error');
        return;
    }
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري التغيير...';
    
    try {
        const response = await API.updateUser('me', {
            current_password: passwordData.currentPassword,
            password: passwordData.newPassword
        });
        
        if (response.success) {
            showNotification('تم تغيير كلمة المرور بنجاح', 'success');
            closePasswordModal();
        } else {
            showNotification('حدث خطأ في تغيير كلمة المرور: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error changing password:', error);
        showNotification('حدث خطأ في تغيير كلمة المرور', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'تغيير كلمة المرور';
    }
}
