// Products admin functionality
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAdmin()) return;
    
    loadProducts();
    loadCategories();
    setupEventListeners();
});

function setupEventListeners() {
    // Add product button
    const addProductBtn = document.getElementById('addProductBtn');
    if (addProductBtn) {
        addProductBtn.addEventListener('click', openProductModal);
    }
    
    // Modal close buttons
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    
    if (closeModal) {
        closeModal.addEventListener('click', closeProductModal);
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeProductModal);
    }
    
    // Product form
    const productForm = document.getElementById('productForm');
    if (productForm) {
        productForm.addEventListener('submit', handleProductSubmit);
    }
    
    // Image preview
    const productImage = document.getElementById('productImage');
    if (productImage) {
        productImage.addEventListener('change', handleImagePreview);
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

async function loadProducts() {
    try {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const stockFilter = document.getElementById('stockFilter');
        
        const params = {
            search: searchInput?.value || '',
            category_id: categoryFilter?.value || '',
            stock_filter: stockFilter?.value || '',
            per_page: 20
        };
        
        const response = await API.getProducts(params);
        
        if (response.success) {
            displayProducts(response.data);
            displayPagination(response.pagination);
        } else {
            showNotification('حدث خطأ في تحميل المنتجات: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading products:', error);
        showNotification('حدث خطأ في تحميل المنتجات', 'error');
    }
}

function displayProducts(products) {
    const tbody = document.getElementById('productsTable');
    
    if (!tbody) return;
    
    if (!products || products.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align: center; padding: 2rem;">
                    لا توجد منتجات
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = products.map(product => `
        <tr>
            <td>
                <img src="${product.image_url || 'images/placeholder.png'}" 
                     alt="${product.name}" 
                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"
                     onerror="this.src='images/placeholder.png'">
            </td>
            <td>${product.name}</td>
            <td>${product.category?.name || 'غير محدد'}</td>
            <td>${product.price} ريال</td>
            <td>
                <span class="stock-badge ${product.stock <= 10 ? 'low-stock' : ''}">
                    ${product.stock}
                </span>
            </td>
            <td>
                <span class="status-badge status-${product.status || 'active'}">
                    ${product.status === 'active' ? 'نشط' : 'غير نشط'}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="editProduct(${product.id})">
                        تعديل
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteProduct(${product.id})">
                        حذف
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

async function loadCategories() {
    try {
        const response = await API.getCategories();
        
        if (response.success) {
            const categoryFilter = document.getElementById('categoryFilter');
            const productCategory = document.getElementById('productCategory');
            
            const categoryOptions = response.data.map(category => 
                `<option value="${category.id}">${category.name}</option>`
            ).join('');
            
            if (categoryFilter) {
                categoryFilter.innerHTML = '<option value="">جميع التصنيفات</option>' + categoryOptions;
            }
            if (productCategory) {
                productCategory.innerHTML = '<option value="">اختر التصنيف</option>' + categoryOptions;
            }
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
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

function openProductModal(productId = null) {
    const modal = document.getElementById('productModal');
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('productForm');
    
    if (productId) {
        modalTitle.textContent = 'تعديل المنتج';
        form.dataset.productId = productId;
        loadProductData(productId);
    } else {
        modalTitle.textContent = 'إضافة منتج جديد';
        form.reset();
        form.removeAttribute('data-product-id');
    }
    
    modal.style.display = 'block';
}

function closeProductModal() {
    const modal = document.getElementById('productModal');
    modal.style.display = 'none';
    
    // Reset form
    const form = document.getElementById('productForm');
    form.reset();
    form.removeAttribute('data-product-id');
    
    // Hide image preview
    const imagePreview = document.getElementById('imagePreview');
    if (imagePreview) {
        imagePreview.style.display = 'none';
    }
}

async function loadProductData(productId) {
    try {
        const response = await API.getProduct(productId);
        
        if (response.success) {
            const product = response.data;
            document.getElementById('productName').value = product.name || '';
            document.getElementById('productDescription').value = product.description || '';
            document.getElementById('productPrice').value = product.price || '';
            document.getElementById('productStock').value = product.stock || '';
            document.getElementById('productCategory').value = product.category_id || '';
            
            if (product.image_url) {
                const previewImg = document.getElementById('previewImg');
                const imagePreview = document.getElementById('imagePreview');
                previewImg.src = product.image_url;
                imagePreview.style.display = 'block';
            }
        } else {
            showNotification('حدث خطأ في تحميل بيانات المنتج: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading product data:', error);
        showNotification('حدث خطأ في تحميل بيانات المنتج', 'error');
    }
}

async function handleProductSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const productId = e.target.dataset.productId;
    
    const productData = {
        name: formData.get('name'),
        description: formData.get('description'),
        price: parseFloat(formData.get('price')),
        stock: parseInt(formData.get('stock')),
        category_id: formData.get('category_id') || null
    };
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري الحفظ...';
    
    try {
        let response;
        
        if (productId) {
            response = await API.updateProduct(productId, productData);
        } else {
            response = await API.createProduct(productData);
        }
        
        if (response.success) {
            showNotification(productId ? 'تم تحديث المنتج بنجاح' : 'تم إضافة المنتج بنجاح', 'success');
            closeProductModal();
            loadProducts();
        } else {
            showNotification('حدث خطأ في حفظ المنتج: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error saving product:', error);
        showNotification('حدث خطأ في حفظ المنتج', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'حفظ';
    }
}

function editProduct(productId) {
    openProductModal(productId);
}

async function deleteProduct(productId) {
    if (!confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
        return;
    }
    
    try {
        const response = await API.deleteProduct(productId);
        
        if (response.success) {
            showNotification('تم حذف المنتج بنجاح', 'success');
            loadProducts();
        } else {
            showNotification('حدث خطأ في حذف المنتج: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error deleting product:', error);
        showNotification('حدث خطأ في حذف المنتج', 'error');
    }
}

function applyFilters() {
    loadProducts();
}

function clearFilters() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const stockFilter = document.getElementById('stockFilter');
    
    if (searchInput) searchInput.value = '';
    if (categoryFilter) categoryFilter.value = '';
    if (stockFilter) stockFilter.value = '';
    
    loadProducts();
}

function changePage(page) {
    // This would be implemented to load the specific page
    console.log('Change to page:', page);
    loadProducts();
}

function handleImagePreview(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('previewImg');
            const imagePreview = document.getElementById('imagePreview');
            previewImg.src = e.target.result;
            imagePreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}
