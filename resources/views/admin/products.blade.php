@extends('layouts.app')

@section('title', 'إدارة المنتجات - HotLine')

@section('content')
<!-- Page Header -->
<div class="page-header">
  <h1>إدارة المنتجات</h1>
  <div class="header-actions">
    <button class="btn btn-secondary" id="exportBtn">تصدير</button>
    <button class="btn btn-primary" id="addProductBtn">إضافة منتج جديد</button>
  </div>
</div>

<!-- Filters -->
<div class="filters-section" id="filtersSection">
  <div class="filters-grid">
    <div class="filter-group">
      <label>البحث:</label>
      <input type="text" id="searchInput" placeholder="ابحث في المنتجات...">
    </div>
    
    <div class="filter-group">
      <label>الفئة:</label>
      <select id="categoryFilter">
        <option value="">جميع الفئات</option>
        <!-- Categories will be loaded here -->
      </select>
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

<!-- Products Table -->
<div class="table-container">
  <table class="data-table" id="productsTable">
    <thead>
      <tr>
        <th>الصورة</th>
        <th>الاسم</th>
        <th>الفئة</th>
        <th>السعر</th>
        <th>المخزون</th>
        <th>الحالة</th>
        <th>الإجراءات</th>
      </tr>
    </thead>
    <tbody id="productsTableBody">
      <!-- Products will be loaded here -->
    </tbody>
  </table>
</div>

<!-- Pagination -->
<div class="pagination-container" id="paginationContainer">
  <!-- Pagination will be loaded here -->
</div>

<!-- Add/Edit Product Modal -->
<div class="modal" id="productModal">
  <div class="modal-content">
    <div class="modal-header">
      <h2 id="modalTitle">إضافة منتج جديد</h2>
      <button class="close-btn" id="closeModal">&times;</button>
    </div>
    <div class="modal-body">
      <form id="productForm">
        <div class="form-group">
          <label for="productName">اسم المنتج *</label>
          <input type="text" id="productName" name="name" required>
        </div>
        
        <div class="form-group">
          <label for="productDescription">الوصف</label>
          <textarea id="productDescription" name="description" rows="3"></textarea>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="productPrice">السعر *</label>
            <input type="number" id="productPrice" name="price" step="0.01" required>
          </div>
          
          <div class="form-group">
            <label for="productStock">المخزون *</label>
            <input type="number" id="productStock" name="stock" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="productCategory">الفئة *</label>
          <select id="productCategory" name="category_id" required>
            <option value="">اختر الفئة</option>
            <!-- Categories will be loaded here -->
          </select>
        </div>
        
        <div class="form-group">
          <label for="productImage">صورة المنتج</label>
          <input type="file" id="productImage" name="image" accept="image/*">
        </div>
        
        <div class="form-group">
          <label for="productStatus">الحالة</label>
          <select id="productStatus" name="status">
            <option value="active">نشط</option>
            <option value="inactive">غير نشط</option>
          </select>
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
      <p>هل أنت متأكد من حذف هذا المنتج؟</p>
      <p class="text-danger">هذا الإجراء لا يمكن التراجع عنه.</p>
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

.data-table img {
  width: 50px;
  height: 50px;
  object-fit: cover;
  border-radius: 4px;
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

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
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

@media (max-width: 768px) {
  .filters-grid {
    grid-template-columns: 1fr;
  }
  
  .form-row {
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
    loadProducts();
    loadCategories();
    setupEventListeners();
});

function setupEventListeners() {
    // Add product button
    document.getElementById('addProductBtn').addEventListener('click', function() {
        showProductModal();
    });
    
    // Close modal buttons
    document.getElementById('closeModal').addEventListener('click', hideProductModal);
    document.getElementById('cancelBtn').addEventListener('click', hideProductModal);
    document.getElementById('closeDeleteModal').addEventListener('click', hideDeleteModal);
    document.getElementById('cancelDeleteBtn').addEventListener('click', hideDeleteModal);
    
    // Save product
    document.getElementById('saveBtn').addEventListener('click', saveProduct);
    
    // Confirm delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', confirmDelete);
    
    // Apply filters
    document.getElementById('applyFilters').addEventListener('click', loadProducts);
    document.getElementById('clearFilters').addEventListener('click', clearFilters);
}

async function loadProducts() {
    try {
        const search = document.getElementById('searchInput').value;
        const category = document.getElementById('categoryFilter').value;
        const status = document.getElementById('statusFilter').value;
        
        let url = '/api/products';
        const params = new URLSearchParams();
        
        if (search) {
            params.append('search', search);
        }
        if (category) {
            params.append('category_id', category);
        }
        if (status) {
            params.append('status', status);
        }
        params.append('per_page', '10');
        
        if (params.toString()) {
            url += '?' + params.toString();
        }
        
        const response = await fetch('/admin/api/products' + (params.toString() ? '?' + params.toString() : ''));
        const data = await response.json();
        
        if (data.success) {
            displayProducts(data.data.data);
            displayPagination(data.data);
        } else {
            showError(data.message || 'فشل في تحميل المنتجات');
        }
    } catch (error) {
        console.error('Error loading products:', error);
        showError('حدث خطأ في تحميل المنتجات');
    }
}

async function loadCategories() {
    try {
        const response = await fetch('/admin/api/categories');
        const data = await response.json();
        
        if (data.success) {
            const categoryFilter = document.getElementById('categoryFilter');
            const productCategory = document.getElementById('productCategory');
            
            data.data.forEach(category => {
                const option1 = new Option(category.name, category.id);
                const option2 = new Option(category.name, category.id);
                categoryFilter.add(option1);
                productCategory.add(option2);
            });
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

function displayProducts(products) {
    const tbody = document.getElementById('productsTableBody');
    tbody.innerHTML = '';
    
    if (products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center;">لا توجد منتجات</td></tr>';
        return;
    }
    
    products.forEach(product => {
        const row = document.createElement('tr');
        const imageUrl = product.image_url || '/images/placeholder-category.svg';
        const status = product.status ? 'active' : 'inactive';
        
        row.innerHTML = `
            <td>
                <img src="${imageUrl}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
            </td>
            <td>${product.name}</td>
            <td>${product.category ? product.category.name : 'غير محدد'}</td>
            <td>${product.price} جنيه</td>
            <td>${product.stock}</td>
            <td>
                <span class="status-badge status-${status}">
                    ${status === 'active' ? 'نشط' : 'غير نشط'}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-primary" onclick="editProduct(${product.id})">تعديل</button>
                    <button class="btn btn-danger" onclick="deleteProduct(${product.id})">حذف</button>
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
    const category = document.getElementById('categoryFilter').value;
    const status = document.getElementById('statusFilter').value;
    
    // Create URL with filters and page
    const params = new URLSearchParams();
    if (search) params.append('search', search);
    if (category) params.append('category_id', category);
    if (status) params.append('status', status);
    params.append('per_page', '10');
    params.append('page', page);
    
    const url = `/admin/api/products?${params.toString()}`;
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayProducts(data.data.data);
                displayPagination(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading page:', error);
            showError('حدث خطأ في تحميل الصفحة');
        });
}

function showProductModal(product = null) {
    const modal = document.getElementById('productModal');
    const form = document.getElementById('productForm');
    const title = document.getElementById('modalTitle');
    
    if (product) {
        title.textContent = 'تعديل المنتج';
        form.dataset.productId = product.id;
        document.getElementById('productName').value = product.name || '';
        document.getElementById('productDescription').value = product.description || '';
        document.getElementById('productPrice').value = product.price || '';
        document.getElementById('productStock').value = product.stock || '';
        document.getElementById('productCategory').value = product.category_id || '';
        document.getElementById('productStatus').value = product.status ? 'active' : 'inactive';
    } else {
        title.textContent = 'إضافة منتج جديد';
        form.reset();
        delete form.dataset.productId;
    }
    
    modal.style.display = 'block';
}

function hideProductModal() {
    document.getElementById('productModal').style.display = 'none';
}

function hideDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

async function saveProduct() {
    try {
        const form = document.getElementById('productForm');
        const productId = form.dataset.productId;
        
        // Get form data
        const name = document.getElementById('productName').value.trim();
        const description = document.getElementById('productDescription').value.trim();
        const price = parseFloat(document.getElementById('productPrice').value);
        const stock = parseInt(document.getElementById('productStock').value);
        const categoryId = document.getElementById('productCategory').value;
        const status = document.getElementById('productStatus').value;
        const imageFile = document.getElementById('productImage').files[0];
        
        // Validation
        if (!name) {
            showError('يرجى إدخال اسم المنتج');
            return;
        }
        if (!price || price <= 0) {
            showError('يرجى إدخال سعر صحيح');
            return;
        }
        if (!stock || stock < 0) {
            showError('يرجى إدخال كمية صحيحة');
            return;
        }
        if (!categoryId) {
            showError('يرجى اختيار فئة للمنتج');
            return;
        }
        
        // Prepare form data
        const formData = new FormData();
        formData.append('name', name);
        formData.append('description', description);
        formData.append('price', price);
        formData.append('stock', stock);
        formData.append('category_id', categoryId);
        formData.append('status', status === 'active' ? '1' : '0');
        
        if (imageFile) {
            formData.append('image', imageFile);
        }
        
        // Add method spoofing for PUT requests
        if (productId) {
            formData.append('_method', 'PUT');
        }
        
        const url = productId ? `/admin/api/products/${productId}` : '/admin/api/products';
        const method = productId ? 'POST' : 'POST'; // Always use POST with method spoofing
        
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                         document.querySelector('input[name="_token"]')?.value;
        
        if (!csrfToken) {
            showError('خطأ في الأمان، يرجى إعادة تحميل الصفحة');
            return;
        }
        
        const response = await fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        const data = await response.json();  
        if (data.success) {
            hideProductModal();
            loadProducts();
            showSuccess(productId ? 'تم تحديث المنتج بنجاح' : 'تم إضافة المنتج بنجاح');
        } else {
            showError(data.message || 'فشل في حفظ المنتج');
            if (data.errors) {
                console.error('Validation errors:', data.errors);
            }
        }
    } catch (error) {
        console.error('Error saving product:', error);
        showError('حدث خطأ في حفظ المنتج: ' + error.message);
    }
}
async function editProduct(id) {
    try {
        const response = await fetch(`/admin/api/products/${id}`);
        const data = await response.json();
        
        if (data.success) {
            showProductModal(data.data);
        } else {
            showError('فشل في تحميل بيانات المنتج');
        }
    } catch (error) {
        console.error('Error loading product:', error);
        showError('حدث خطأ في تحميل بيانات المنتج');
    }
}

function deleteProduct(id) {
    document.getElementById('confirmDeleteBtn').dataset.productId = id;
    document.getElementById('deleteModal').style.display = 'block';
}

async function confirmDelete() {
    try {
        const productId = document.getElementById('confirmDeleteBtn').dataset.productId;
        
        const response = await fetch(`/admin/api/products/${productId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            hideDeleteModal();
            loadProducts();
            showSuccess('تم حذف المنتج بنجاح');
        } else {
            showError(data.message || 'فشل في حذف المنتج');
        }
    } catch (error) {
        console.error('Error deleting product:', error);
        showError('حدث خطأ في حذف المنتج');
    }
}
function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('statusFilter').value = '';
    loadProducts();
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


