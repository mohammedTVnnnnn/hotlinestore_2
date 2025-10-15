// Categories admin functionality
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAdmin()) return;
    
    loadCategories();
    setupEventListeners();
});

function setupEventListeners() {
    // Add category button
    const addCategoryBtn = document.getElementById('addCategoryBtn');
    if (addCategoryBtn) {
        addCategoryBtn.addEventListener('click', openCategoryModal);
    }
    
    // Modal close buttons
    const closeModal = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    
    if (closeModal) {
        closeModal.addEventListener('click', closeCategoryModal);
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeCategoryModal);
    }
    
    // Category form
    const categoryForm = document.getElementById('categoryForm');
    if (categoryForm) {
        categoryForm.addEventListener('submit', handleCategorySubmit);
    }
    
    // Image preview
    const categoryImage = document.getElementById('categoryImage');
    if (categoryImage) {
        categoryImage.addEventListener('change', handleImagePreview);
    }
}

async function loadCategories() {
    try {
        const response = await API.getCategories();
        
        if (response.success) {
            displayCategories(response.data);
        } else {
            showNotification('حدث خطأ في تحميل التصنيفات: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading categories:', error);
        showNotification('حدث خطأ في تحميل التصنيفات', 'error');
    }
}

function displayCategories(categories) {
    const container = document.getElementById('categoriesContainer');
    
    if (!container) return;
    
    if (!categories || categories.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 3rem; color: #7f8c8d;">
                <h3>لا توجد تصنيفات</h3>
                <p>ابدأ بإضافة تصنيف جديد</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = categories.map(category => `
        <div class="category-card" data-category-id="${category.id}">
            <div class="category-image">
                <img src="${category.image_url || 'images/placeholder.png'}" 
                     alt="${category.name}" 
                     onerror="this.src='images/placeholder.png'">
            </div>
            <div class="category-content">
                <h3 class="category-name">${category.name}</h3>
                <p class="category-description">${category.description || 'لا يوجد وصف'}</p>
                <div class="category-actions">
                    <button class="btn btn-primary btn-sm" onclick="editCategory(${category.id})">
                        تعديل
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteCategory(${category.id})">
                        حذف
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function openCategoryModal(categoryId = null) {
    const modal = document.getElementById('categoryModal');
    const modalTitle = document.getElementById('modalTitle');
    const form = document.getElementById('categoryForm');
    
    if (categoryId) {
        modalTitle.textContent = 'تعديل التصنيف';
        form.dataset.categoryId = categoryId;
        loadCategoryData(categoryId);
    } else {
        modalTitle.textContent = 'إضافة تصنيف جديد';
        form.reset();
        form.removeAttribute('data-category-id');
    }
    
    modal.style.display = 'block';
}

function closeCategoryModal() {
    const modal = document.getElementById('categoryModal');
    modal.style.display = 'none';
    
    // Reset form
    const form = document.getElementById('categoryForm');
    form.reset();
    form.removeAttribute('data-category-id');
    
    // Hide image preview
    const imagePreview = document.getElementById('imagePreview');
    if (imagePreview) {
        imagePreview.style.display = 'none';
    }
}

async function loadCategoryData(categoryId) {
    try {
        const response = await API.getCategory(categoryId);
        
        if (response.success) {
            const category = response.data;
            document.getElementById('categoryName').value = category.name || '';
            document.getElementById('categoryDescription').value = category.description || '';
            
            if (category.image_url) {
                const previewImg = document.getElementById('previewImg');
                const imagePreview = document.getElementById('imagePreview');
                previewImg.src = category.image_url;
                imagePreview.style.display = 'block';
            }
        } else {
            showNotification('حدث خطأ في تحميل بيانات التصنيف: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading category data:', error);
        showNotification('حدث خطأ في تحميل بيانات التصنيف', 'error');
    }
}

async function handleCategorySubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const categoryId = e.target.dataset.categoryId;
    
    const categoryData = {
        name: formData.get('name'),
        description: formData.get('description')
    };
    
    const submitBtn = e.target.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'جاري الحفظ...';
    
    try {
        let response;
        
        if (categoryId) {
            response = await API.updateCategory(categoryId, categoryData);
        } else {
            response = await API.createCategory(categoryData);
        }
        
        if (response.success) {
            showNotification(categoryId ? 'تم تحديث التصنيف بنجاح' : 'تم إضافة التصنيف بنجاح', 'success');
            closeCategoryModal();
            loadCategories();
        } else {
            showNotification('حدث خطأ في حفظ التصنيف: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error saving category:', error);
        showNotification('حدث خطأ في حفظ التصنيف', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'حفظ';
    }
}

function editCategory(categoryId) {
    openCategoryModal(categoryId);
}

async function deleteCategory(categoryId) {
    if (!confirm('هل أنت متأكد من حذف هذا التصنيف؟')) {
        return;
    }
    
    try {
        const response = await API.deleteCategory(categoryId);
        
        if (response.success) {
            showNotification('تم حذف التصنيف بنجاح', 'success');
            loadCategories();
        } else {
            showNotification('حدث خطأ في حذف التصنيف: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error deleting category:', error);
        showNotification('حدث خطأ في حذف التصنيف', 'error');
    }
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
