// Users admin functionality
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAdmin()) return;
    
    loadUsers();
    setupEventListeners();
});

function setupEventListeners() {
    // Add user button
    const addUserBtn = document.getElementById('addUserBtn');
    if (addUserBtn) {
        addUserBtn.addEventListener('click', openUserModal);
    }
    
    // Modal close buttons
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    
    if (closeModal) {
        closeModal.addEventListener('click', closeUserModal);
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeUserModal);
    }
    
    // User form
    const userForm = document.getElementById('userForm');
    if (userForm) {
        userForm.addEventListener('submit', handleUserSubmit);
    }
    
    // Filters
    const applyFiltersBtn = document.getElementById('applyFilters');
    const clearFiltersBtn = document.getElementById('clearFilters');
    
    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', applyFilters);
    }
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', clearFilters);
    }
}

async function loadUsers() {
    try {
        const searchInput = document.getElementById('searchInput');
        const roleFilter = document.getElementById('roleFilter');
        const statusFilter = document.getElementById('statusFilter');
        
        const params = {
            search: searchInput?.value || '',
            role: roleFilter?.value || '',
            status: statusFilter?.value || '',
            per_page: 20
        };
        
        const response = await API.getUsers(params);
        
        if (response.success) {
            displayUsers(response.data);
            displayPagination(response.pagination);
        } else {
            showNotification('حدث خطأ في تحميل المستخدمين: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading users:', error);
        showNotification('حدث خطأ في تحميل المستخدمين', 'error');
    }
}

function displayUsers(users) {
    const tbody = document.getElementById('usersTable');
    
    if (!tbody) return;
    
    if (!users || users.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; padding: 2rem;">
                    لا توجد مستخدمين
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = users.map(user => `
        <tr>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>${user.phone || 'غير محدد'}</td>
            <td>
                <span class="role-badge role-${user.role}">
                    ${user.role === 'admin' ? 'أدمن' : 'عميل'}
                </span>
            </td>
            <td>
                <span class="status-badge status-${user.status || 'active'}">
                    ${user.status === 'active' ? 'نشط' : 'غير نشط'}
                </span>
            </td>
            <td>${formatDate(user.created_at)}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="editUser(${user.id})">
                        تعديل
                    </button>
                    <button class="btn btn-warning btn-sm" onclick="toggleUserStatus(${user.id}, '${user.status}')">
                        ${user.status === 'active' ? 'إلغاء تفعيل' : 'تفعيل'}
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">
                        حذف
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function displayPagination(pagination) {
    const container = document.getElementById('pagination');
    
    if (!pagination || pagination.last_page <= 1) {
        container.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Previous button
    html += `<button ${pagination.current_page === 1 ? 'disabled' : ''} 
             onclick="changePage(${pagination.current_page - 1})">السابق</button>`;
    
    // Page numbers
    for (let i = 1; i <= pagination.last_page; i++) {
        if (i === pagination.current_page) {
            html += `<button class="active">${i}</button>`;
        } else {
            html += `<button onclick="changePage(${i})">${i}</button>`;
        }
    }
    
    // Next button
    html += `<button ${pagination.current_page === pagination.last_page ? 'disabled' : ''} 
             onclick="changePage(${pagination.current_page + 1})">التالي</button>`;
    
    container.innerHTML = html;
}

function openUserModal(userId = null) {
    const modal = document.getElementById('userModal');
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('userForm');
    
    if (userId) {
        modalTitle.textContent = 'تعديل المستخدم';
        form.dataset.userId = userId;
        loadUserData(userId);
    } else {
        modalTitle.textContent = 'إضافة مستخدم جديد';
        form.reset();
        form.removeAttribute('data-user-id');
    }
    
    modal.style.display = 'block';
}

function closeUserModal() {
    const modal = document.getElementById('userModal');
    modal.style.display = 'none';
    
    // Reset form
    const form = document.getElementById('userForm');
    form.reset();
    form.removeAttribute('data-user-id');
}

async function loadUserData(userId) {
    try {
        const response = await API.getUser(userId);
        
        if (response.success) {
            const user = response.data;
            document.getElementById('userName').value = user.name || '';
            document.getElementById('userEmail').value = user.email || '';
            document.getElementById('userPhone').value = user.phone || '';
            document.getElementById('userCompany').value = user.company || '';
            document.getElementById('userRole').value = user.role || 'customer';
            
            // Hide password field for existing users
            const passwordField = document.getElementById('userPassword');
            if (passwordField) {
                passwordField.required = false;
                passwordField.placeholder = 'اتركه فارغاً للحفاظ على كلمة المرور الحالية';
            }
        } else {
            showNotification('حدث خطأ في تحميل بيانات المستخدم: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading user data:', error);
        showNotification('حدث خطأ في تحميل بيانات المستخدم', 'error');
    }
}

async function handleUserSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const userId = e.target.dataset.userId;
    
    const userData = {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        company: formData.get('company'),
        role: formData.get('role')
    };
    
    // Only include password if provided
    const password = formData.get('password');
    if (password && password.trim()) {
        userData.password = password;
    }
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري الحفظ...';
    
    try {
        let response;
        
        if (userId) {
            response = await API.updateUser(userId, userData);
        } else {
            response = await API.createUser(userData);
        }
        
        if (response.success) {
            showNotification(userId ? 'تم تحديث المستخدم بنجاح' : 'تم إضافة المستخدم بنجاح', 'success');
            closeUserModal();
            loadUsers();
        } else {
            showNotification('حدث خطأ في حفظ المستخدم: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error saving user:', error);
        showNotification('حدث خطأ في حفظ المستخدم', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'حفظ';
    }
}

function editUser(userId) {
    openUserModal(userId);
}

async function toggleUserStatus(userId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    const action = newStatus === 'active' ? 'تفعيل' : 'إلغاء تفعيل';
    
    if (!confirm(`هل أنت متأكد من ${action} هذا المستخدم؟`)) {
        return;
    }
    
    try {
        const response = await API.updateUser(userId, { status: newStatus });
        
        if (response.success) {
            showNotification(`تم ${action} المستخدم بنجاح`, 'success');
            loadUsers();
        } else {
            showNotification(`حدث خطأ في ${action} المستخدم: ` + response.message, 'error');
        }
    } catch (error) {
        console.error('Error toggling user status:', error);
        showNotification(`حدث خطأ في ${action} المستخدم`, 'error');
    }
}

async function deleteUser(userId) {
    if (!confirm('هل أنت متأكد من حذف هذا المستخدم؟')) {
        return;
    }
    
    try {
        const response = await API.deleteUser(userId);
        
        if (response.success) {
            showNotification('تم حذف المستخدم بنجاح', 'success');
            loadUsers();
        } else {
            showNotification('حدث خطأ في حذف المستخدم: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error deleting user:', error);
        showNotification('حدث خطأ في حذف المستخدم', 'error');
    }
}

function applyFilters() {
    loadUsers();
}

function clearFilters() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) searchInput.value = '';
    if (roleFilter) roleFilter.value = '';
    if (statusFilter) statusFilter.value = '';
    
    loadUsers();
}

function changePage(page) {
    // This would be implemented to load the specific page
    console.log('Change to page:', page);
    loadUsers();
}
