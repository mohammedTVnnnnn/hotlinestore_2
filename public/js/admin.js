// Admin functionality
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAdmin()) return;
    
    checkAdminAuth();
    setupEventListeners();
});

function checkAdminAuth() {
    const token = localStorage.getItem('auth_token');
    const userInfo = JSON.parse(localStorage.getItem('user_info') || '{}');
    
    if (!token || userInfo.role !== 'admin') {
        alert('ليس لديك صلاحية للوصول لهذه الصفحة');
        window.location.href = '../login.html';
        return;
    }
    
    const adminUserName = document.getElementById('adminUserName');
    if (adminUserName) {
        adminUserName.textContent = `مرحباً، ${userInfo.name}`;
    }
}

function setupEventListeners() {
    // Add any specific event listeners for admin pages
}

// Logout function for admin
function logout() {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user_info');
    window.location.href = '../login.html';
}

// Admin dashboard functionality
let salesChart, productsChart;

async function loadDashboardData() {
    try {
        await Promise.all([
            loadStatistics(),
            loadRecentInvoices(),
            loadLowStockProducts(),
            loadCharts()
        ]);
    } catch (error) {
        console.error('Error loading dashboard data:', error);
        showNotification('حدث خطأ في تحميل بيانات لوحة التحكم', 'error');
    }
}

async function loadStatistics() {
    try {
        const response = await API.getDashboardStats();
        
        if (response.success) {
            const stats = response.data;
            
            const totalInvoicesEl = document.getElementById('totalInvoices');
            const totalSalesEl = document.getElementById('totalSales');
            const totalUsersEl = document.getElementById('totalUsers');
            const totalProductsEl = document.getElementById('totalProducts');
            
            if (totalInvoicesEl) totalInvoicesEl.textContent = stats.total_invoices || 0;
            if (totalSalesEl) totalSalesEl.textContent = (stats.total_sales || 0).toFixed(2) + ' ريال';
            if (totalUsersEl) totalUsersEl.textContent = stats.total_users || 0;
            if (totalProductsEl) totalProductsEl.textContent = stats.total_products || 0;
        } else {
            showNotification('حدث خطأ في تحميل الإحصائيات: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading statistics:', error);
        showNotification('حدث خطأ في تحميل الإحصائيات', 'error');
    }
}

async function loadRecentInvoices() {
    try {
        const response = await API.getRecentInvoices();
        
        if (response.success) {
            displayRecentInvoices(response.data);
        } else {
            showNotification('حدث خطأ في تحميل الفواتير الحديثة: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading recent invoices:', error);
        showNotification('حدث خطأ في تحميل الفواتير الحديثة', 'error');
    }
}

function displayRecentInvoices(invoices) {
    const tbody = document.getElementById('recentInvoicesTable');
    
    if (!tbody) return;
    
    if (!invoices || invoices.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem;">
                    لا توجد فواتير حديثة
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = invoices.map(invoice => `
        <tr>
            <td>#${invoice.id}</td>
            <td>${invoice.user?.name || 'غير محدد'}</td>
            <td>${invoice.total} ريال</td>
            <td>
                <span class="status-badge status-${invoice.status}">
                    ${getStatusText(invoice.status)}
                </span>
            </td>
            <td>${formatDate(invoice.created_at)}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-primary btn-sm" onclick="viewInvoice(${invoice.id})">
                        عرض
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

async function loadLowStockProducts() {
    try {
        const response = await API.getLowStockProducts();
        
        if (response.success) {
            displayLowStockProducts(response.data);
        } else {
            showNotification('حدث خطأ في تحميل المنتجات قليلة المخزون: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading low stock products:', error);
        showNotification('حدث خطأ في تحميل المنتجات قليلة المخزون', 'error');
    }
}

function displayLowStockProducts(products) {
    const tbody = document.getElementById('lowStockTable');
    
    if (!tbody) return;
    
    if (!products || products.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align: center; padding: 2rem;">
                    لا توجد منتجات قليلة المخزون
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = products.map(product => `
        <tr>
            <td>${product.name}</td>
            <td>${product.stock}</td>
            <td>${product.min_stock || 10}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-warning btn-sm" onclick="updateStock(${product.id})">
                        تحديث المخزون
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

async function loadCharts() {
    try {
        const [salesResponse, productsResponse] = await Promise.all([
            API.getSalesChart(),
            API.getProductsChart()
        ]);
        
        if (salesResponse.success) {
            createSalesChart(salesResponse.data);
        } else {
            console.warn('Failed to load sales chart data:', salesResponse.message);
        }
        
        if (productsResponse.success) {
            createProductsChart(productsResponse.data);
        } else {
            console.warn('Failed to load products chart data:', productsResponse.message);
        }
    } catch (error) {
        console.error('Error loading charts:', error);
        showNotification('حدث خطأ في تحميل الرسوم البيانية', 'error');
    }
}

function createSalesChart(data) {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;
    
    // Destroy existing chart if it exists
    if (salesChart) {
        salesChart.destroy();
    }
    
    salesChart = new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
            labels: data.daily_sales?.map(item => item.date) || [],
            datasets: [{
                label: 'المبيعات اليومية',
                data: data.daily_sales?.map(item => item.total) || [],
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

function createProductsChart(data) {
    const ctx = document.getElementById('productsChart');
    if (!ctx) return;
    
    // Destroy existing chart if it exists
    if (productsChart) {
        productsChart.destroy();
    }
    
    productsChart = new Chart(ctx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: data.top_products?.map(item => item.product_name) || [],
            datasets: [{
                data: data.top_products?.map(item => item.total_quantity) || [],
                backgroundColor: [
                    '#3498db',
                    '#e74c3c',
                    '#f39c12',
                    '#27ae60',
                    '#9b59b6'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function getStatusText(status) {
    const statusMap = {
        'pending': 'معلق',
        'completed': 'مكتمل',
        'cancelled': 'ملغي'
    };
    return statusMap[status] || status;
}

function viewInvoice(invoiceId) {
    window.location.href = `invoices.html?id=${invoiceId}`;
}

function updateStock(productId) {
    const newStock = prompt('أدخل الكمية الجديدة للمخزون:');
    if (newStock && !isNaN(newStock) && parseInt(newStock) >= 0) {
        updateProductStock(productId, parseInt(newStock));
    } else if (newStock) {
        showNotification('يرجى إدخال رقم صحيح أكبر من أو يساوي صفر', 'error');
    }
}

async function updateProductStock(productId, stock) {
    try {
        const response = await API.updateProduct(productId, { stock });
        
        if (response.success) {
            showNotification('تم تحديث المخزون بنجاح', 'success');
            // Reload both low stock products and dashboard data
            loadLowStockProducts();
            loadDashboardData();
        } else {
            showNotification('حدث خطأ في تحديث المخزون: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error updating stock:', error);
        showNotification('حدث خطأ في تحديث المخزون', 'error');
    }
}
