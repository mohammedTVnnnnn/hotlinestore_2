// Invoices page functionality
document.addEventListener('DOMContentLoaded', function() {
    if (!requireAuth()) return;
    
    loadInvoices();
    setupEventListeners();
});

function setupEventListeners() {
    // Search input
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(loadInvoices, 500));
    }
    
    // Status filter
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', loadInvoices);
    }
    
    // Apply filters button
    const applyFiltersBtn = document.getElementById('applyFilters');
    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', loadInvoices);
    }
    
    // Clear filters button
    const clearFiltersBtn = document.getElementById('clearFilters');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', clearFilters);
    }
}

async function loadInvoices() {
    try {
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        
        const params = {
            search: searchInput?.value || '',
            status: statusFilter?.value || '',
            per_page: 10
        };
        
        const response = await API.getInvoices(params);
        
        if (response.success) {
            displayInvoices(response.data);
            displayPagination(response.pagination);
        } else {
            showNotification('حدث خطأ في تحميل الفواتير: ' + response.message, 'error');
        }
    } catch (error) {
        console.error('Error loading invoices:', error);
        showNotification('حدث خطأ في تحميل الفواتير', 'error');
    }
}

function displayInvoices(invoices) {
    const tbody = document.getElementById('invoicesTable');
    
    if (!invoices || invoices.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem;">
                    لا توجد فواتير
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = invoices.map(invoice => `
        <tr>
            <td>#${invoice.id}</td>
            <td>${formatDate(invoice.created_at)}</td>
            <td>${invoice.total} ريال</td>
            <td>
                <span class="status-badge status-${invoice.status}">
                    ${getStatusText(invoice.status)}
                </span>
            </td>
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

function getStatusText(status) {
    const statusMap = {
        'pending': 'معلق',
        'completed': 'مكتمل',
        'cancelled': 'ملغي'
    };
    return statusMap[status] || status;
}

function viewInvoice(invoiceId) {
    window.location.href = `invoice-details.html?id=${invoiceId}`;
}

function changePage(page) {
    // This would be implemented to load the specific page
    console.log('Change to page:', page);
}

function clearFilters() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    
    if (searchInput) searchInput.value = '';
    if (statusFilter) statusFilter.value = '';
    
    loadInvoices();
}

// Utility function for debouncing
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
