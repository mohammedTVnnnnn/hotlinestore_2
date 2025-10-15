@extends('layouts.app')

@section('title', 'إدارة الأقسام - HotLine')

@section('content')
<!-- Page Header -->
<div class="page-header">
  <h1>إدارة الأقسام</h1>
  <div class="header-actions">
    <button class="btn btn-primary" id="addCategoryBtn">إضافة قسم جديد</button>
  </div>
</div>

<!-- Filters -->
<div class="filters-section" id="filtersSection">
  <div class="filters-grid">
    <div class="filter-group">
      <label>البحث:</label>
      <input type="text" id="searchInput" placeholder="ابحث في الأقسام...">
    </div>
    
    <div class="filter-group">
      <label>الحالة:</label>
      <select id="statusFilter">
        <option value="">جميع الحالات</option>
        <option value="active">نشط</option>
        <option value="inactive">غير نشط</option>
      </select>
    </div>
    
    <div class="filter-group">
      <button class="btn btn-primary" id="applyFilters">تطبيق</button>
      <button class="btn btn-secondary" id="clearFilters">مسح</button>
    </div>
  </div>
</div>

<!-- Categories Table -->
<div class="table-container">
  <table class="data-table" id="categoriesTable">
    <thead>
      <tr>
        <th>الاسم</th>
        <th>الوصف</th>
        <th>القسم الأب</th>
        <th>عدد المنتجات</th>
        <th>الحالة</th>
        <th>الإجراءات</th>
      </tr>
    </thead>
    <tbody id="categoriesTableBody">
      <!-- Categories will be loaded here -->
    </tbody>
  </table>
</div>

<!-- Pagination -->
<div class="pagination-container" id="paginationContainer">
  <!-- Pagination will be loaded here -->
</div>

<!-- Add/Edit Category Modal -->
<div class="modal" id="categoryModal">
  <div class="modal-content">
    <div class="modal-header">
      <h2 id="modalTitle">إضافة قسم جديد</h2>
      <button class="close-btn" id="closeModal">&times;</button>
    </div>
    <div class="modal-body">
      <form id="categoryForm">
      <div class="form-group">
          <label for="categoryName">اسم القسم *</label>
        <input type="text" id="categoryName" name="name" required>
      </div>
      
      <div class="form-group">
          <label for="categoryDescription">الوصف</label>
        <textarea id="categoryDescription" name="description" rows="3"></textarea>
      </div>
      
      <div class="form-group">
          <label for="categorySlug">الرابط (Slug)</label>
          <input type="text" id="categorySlug" name="slug" placeholder="سيتم إنشاؤه تلقائياً إذا تركت فارغاً">
        </div>
        
        <div class="form-group">
          <label for="parentCategory">القسم الأب</label>
          <select id="parentCategory" name="parent_id">
            <option value="">لا يوجد قسم أب</option>
            <!-- Parent categories will be loaded here -->
          </select>
        </div>
        
        <div class="form-group">
          <label for="categoryStatus">الحالة</label>
          <select id="categoryStatus" name="is_active">
            <option value="1">نشط</option>
            <option value="0">غير نشط</option>
          </select>
      </div>
      
        <div class="form-group">
          <label for="sortOrder">ترتيب العرض</label>
          <input type="number" id="sortOrder" name="sort_order" min="0" value="0">
      </div>
    </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" id="cancelBtn">إلغاء</button>
      <button class="btn btn-primary" id="saveBtn">حفظ</button>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteModal">
  <div class="modal-content">
    <div class="modal-header">
      <h2>تأكيد الحذف</h2>
      <button class="close-btn" id="closeDeleteModal">&times;</button>
    </div>
    <div class="modal-body">
      <p>هل أنت متأكد من حذف هذا القسم؟</p>
      <p class="text-danger">هذا الإجراء لا يمكن التراجع عنه.</p>
      <p class="text-warning">سيتم نقل المنتجات الموجودة في هذا القسم إلى "غير محدد".</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" id="cancelDeleteBtn">إلغاء</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">حذف</button>
    </div>
  </div>
</div>

<style>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #f0f0f0;
}

.page-header h1 {
  color: #333;
  margin: 0;
}

.header-actions {
  display: flex;
  gap: 1rem;
}

.filters-section {
  background: #f8f9fa;
  padding: 1.5rem;
  border-radius: 8px;
  margin-bottom: 2rem;
}

.filters-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  align-items: end;
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.filter-group label {
  font-weight: 600;
  color: #555;
}

.filter-group input,
.filter-group select {
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 0.9rem;
}

.table-container {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table th,
.data-table td {
  padding: 1rem;
  text-align: right;
  border-bottom: 1px solid #eee;
}

.data-table th {
  background: #f8f9fa;
  font-weight: 600;
  color: #555;
}

.status-badge {
  padding: 0.25rem 0.5rem;
  border-radius: 12px;
  font-size: 0.8rem;
  font-weight: 600;
}

.status-active {
  background: #d4edda;
  color: #155724;
}

.status-inactive {
  background: #f8d7da;
  color: #721c24;
}

.action-buttons {
  display: flex;
  gap: 0.5rem;
}

.btn {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.9rem;
  text-decoration: none;
  display: inline-block;
  text-align: center;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn:hover {
  opacity: 0.9;
}

.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
}

.modal-content {
  background-color: white;
  margin: 5% auto;
  padding: 0;
  border-radius: 8px;
  width: 90%;
  max-width: 600px;
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #eee;
}

.modal-body {
  padding: 1.5rem;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  padding: 1.5rem;
  border-top: 1px solid #eee;
}

.form-group {
  margin-bottom: 1rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
  color: #555;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 0.9rem;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #999;
}

.pagination-container {
  display: flex;
  justify-content: center;
  margin-top: 2rem;
}

.pagination {
  display: flex;
  gap: 0.5rem;
}

.pagination a,
.pagination span {
  padding: 0.5rem 1rem;
  border: 1px solid #ddd;
  text-decoration: none;
  color: #333;
  border-radius: 4px;
}

.pagination .active {
  background: #007bff;
  color: white;
  border-color: #007bff;
}

.text-danger {
  color: #dc3545;
}

.text-warning {
  color: #856404;
}

@media (max-width: 768px) {
  .filters-grid {
    grid-template-columns: 1fr;
  }
  
  .data-table {
    font-size: 0.8rem;
  }
  
  .data-table th,
  .data-table td {
    padding: 0.5rem;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
    loadParentCategories();
    setupEventListeners();
});

function setupEventListeners() {
    // Add category button
    document.getElementById('addCategoryBtn').addEventListener('click', function() {
        showCategoryModal();
    });
    
    // Close modal buttons
    document.getElementById('closeModal').addEventListener('click', hideCategoryModal);
    document.getElementById('cancelBtn').addEventListener('click', hideCategoryModal);
    document.getElementById('closeDeleteModal').addEventListener('click', hideDeleteModal);
    document.getElementById('cancelDeleteBtn').addEventListener('click', hideDeleteModal);
    
    // Save category
    document.getElementById('saveBtn').addEventListener('click', saveCategory);
    
    // Confirm delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', confirmDelete);
    
    // Apply filters
    document.getElementById('applyFilters').addEventListener('click', loadCategories);
    document.getElementById('clearFilters').addEventListener('click', clearFilters);
    
    // Auto-generate slug
    document.getElementById('categoryName').addEventListener('input', function() {
        const slug = document.getElementById('categorySlug');
        if (!slug.value) {
            slug.value = this.value.toLowerCase().replace(/\s+/g, '-').replace(/[^\w\-]+/g, '');
        }
    });
}

async function loadCategories() {
    try {
        const search = document.getElementById('searchInput').value;
        const status = document.getElementById('statusFilter').value;
        
        let url = '/api/categories';
        const params = new URLSearchParams();
        
        if (search) {
            params.append('query', search);
        }
        params.append('per_page', '10');
        
        if (params.toString()) {
            url += '?' + params.toString();
        }
        
        const response = await fetch('/admin/api/categories' + (params.toString() ? '?' + params.toString() : ''));
        const data = await response.json();
        
        if (data.success) {
            displayCategories(data.data.data);
            displayPagination(data.data);
        } else {
            showError('فشل في تحميل الأقسام');
        }
    } catch (error) {
        console.error('Error loading categories:', error);
        showError('حدث خطأ في تحميل الأقسام');
    }
}

async function loadParentCategories() {
    try {
        const response = await fetch('/admin/api/categories');
        const data = await response.json();
        
        if (data.success) {
            const parentSelect = document.getElementById('parentCategory');
            parentSelect.innerHTML = '<option value="">لا يوجد قسم أب</option>';
            
            data.data.data.forEach(category => {
                const option = new Option(category.name, category.id);
                parentSelect.add(option);
            });
        }
    } catch (error) {
        console.error('Error loading parent categories:', error);
    }
}

function displayCategories(categories) {
    const tbody = document.getElementById('categoriesTableBody');
    tbody.innerHTML = '';
    
    if (categories.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">لا توجد أقسام</td></tr>';
        return;
    }
    
    categories.forEach(category => {
        const row = document.createElement('tr');
        const status = category.is_active ? 'active' : 'inactive';
        
        row.innerHTML = `
            <td>${category.name}</td>
            <td>${category.description || '-'}</td>
            <td>${category.parent ? category.parent.name : '-'}</td>
            <td>${category.products_count || 0}</td>
            <td>
                <span class="status-badge status-${status}">
                    ${status === 'active' ? 'نشط' : 'غير نشط'}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="editCategory(${category.id})">تعديل</button>
                    <button class="btn btn-danger" onclick="deleteCategory(${category.id})">حذف</button>
                </div>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function displayPagination(pagination) {
    const container = document.getElementById('paginationContainer');
    if (!pagination || pagination.last_page <= 1) {
        container.innerHTML = '';
        return;
    }
    
    let html = '<div class="pagination">';
    
    // Previous button
    if (pagination.current_page > 1) {
        html += `<a href="#" onclick="loadPage(${pagination.current_page - 1}); return false;">السابق</a>`;
    }
    
    // Page numbers
    const startPage = Math.max(1, pagination.current_page - 2);
    const endPage = Math.min(pagination.last_page, pagination.current_page + 2);
    
    for (let i = startPage; i <= endPage; i++) {
        if (i === pagination.current_page) {
            html += `<span class="active">${i}</span>`;
        } else {
            html += `<a href="#" onclick="loadPage(${i}); return false;">${i}</a>`;
        }
    }
    
    // Next button
    if (pagination.current_page < pagination.last_page) {
        html += `<a href="#" onclick="loadPage(${pagination.current_page + 1}); return false;">التالي</a>`;
    }
    
    html += '</div>';
    container.innerHTML = html;
}

function loadPage(page) {
    // Store current filters
    const search = document.getElementById('searchInput').value;
    const status = document.getElementById('statusFilter').value;
    
    // Create URL with filters and page
    const params = new URLSearchParams();
    if (search) params.append('query', search);
    params.append('per_page', '10');
    params.append('page', page);
    
    const url = `/admin/api/categories?${params.toString()}`;
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCategories(data.data.data);
                displayPagination(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading page:', error);
            showError('حدث خطأ في تحميل الصفحة');
        });
}

function showCategoryModal(category = null) {
    const modal = document.getElementById('categoryModal');
    const form = document.getElementById('categoryForm');
    const title = document.getElementById('modalTitle');
    
    if (category) {
        title.textContent = 'تعديل القسم';
        form.dataset.categoryId = category.id;
        document.getElementById('categoryName').value = category.name || '';
        document.getElementById('categoryDescription').value = category.description || '';
        document.getElementById('categorySlug').value = category.slug || '';
        document.getElementById('parentCategory').value = category.parent_id || '';
        document.getElementById('categoryStatus').value = category.is_active ? '1' : '0';
        document.getElementById('sortOrder').value = category.sort_order || 0;
    } else {
        title.textContent = 'إضافة قسم جديد';
        form.reset();
        delete form.dataset.categoryId;
    }
    
    modal.style.display = 'block';
}

function hideCategoryModal() {
    document.getElementById('categoryModal').style.display = 'none';
}

function hideDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

async function saveCategory() {
    try {
        const form = document.getElementById('categoryForm');
        const formData = new FormData(form);
        const categoryId = form.dataset.categoryId;
        
        // Convert FormData to JSON
        const data = {};
        for (let [key, value] of formData.entries()) {
            if (key === 'parent_id' && value === '') {
                data[key] = null;
            } else if (key === 'is_active') {
                data[key] = value === '1';
            } else {
                data[key] = value;
            }
        }
        
        const url = categoryId ? `/admin/api/categories/${categoryId}` : '/admin/api/categories';
        const method = categoryId ? 'PUT' : 'POST';
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            hideCategoryModal();
            loadCategories();
            loadParentCategories(); // Refresh parent categories list
            showSuccess(categoryId ? 'تم تحديث القسم بنجاح' : 'تم إضافة القسم بنجاح');
        } else {
            showError(result.message || 'فشل في حفظ القسم');
        }
    } catch (error) {
        console.error('Error saving category:', error);
        showError('حدث خطأ في حفظ القسم');
    }
}

async function editCategory(id) {
    try {
        const response = await fetch(`/admin/api/categories/${id}`);
        const data = await response.json();
        
        if (data.success) {
            showCategoryModal(data.data);
        } else {
            showError('فشل في تحميل بيانات القسم');
        }
    } catch (error) {
        console.error('Error loading category:', error);
        showError('حدث خطأ في تحميل بيانات القسم');
    }
}

function deleteCategory(id) {
    document.getElementById('confirmDeleteBtn').dataset.categoryId = id;
    document.getElementById('deleteModal').style.display = 'block';
}

async function confirmDelete() {
    try {
        const categoryId = document.getElementById('confirmDeleteBtn').dataset.categoryId;
        
        const response = await fetch(`/admin/api/categories/${categoryId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            hideDeleteModal();
            loadCategories();
            loadParentCategories(); // Refresh parent categories list
            showSuccess('تم حذف القسم بنجاح');
        } else {
            showError(data.message || 'فشل في حذف القسم');
        }
    } catch (error) {
        console.error('Error deleting category:', error);
        showError('حدث خطأ في حذف القسم');
    }
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    loadCategories();
}

function showSuccess(message) {
    // Create a simple success notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #28a745;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        z-index: 10000;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function showError(message) {
    // Create a simple error notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #dc3545;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        z-index: 10000;
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}
</script>
@endsection