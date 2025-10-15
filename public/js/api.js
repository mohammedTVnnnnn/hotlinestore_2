// API functions for HotLine
const API_BASE_URL = '/api';

class API {
    static async request(endpoint, options = {}) {
        const url = `${API_BASE_URL}${endpoint}`;
        const token = localStorage.getItem('auth_token');
        
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(token && { 'Authorization': `Bearer ${token}` })
            }
        };
        
        const config = {
            ...defaultOptions,
            ...options,
            headers: {
                ...defaultOptions.headers,
                ...options.headers
            }
        };
        
        try {
            const response = await fetch(url, config);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || 'حدث خطأ في الطلب');
            }
            
            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }
    
    // Authentication
    static async login(email, password) {
        return this.request('/login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });
    }
    
    static async register(userData) {
        return this.request('/register', {
            method: 'POST',
            body: JSON.stringify(userData)
        });
    }
    
    static async logout() {
        return this.request('/logout', {
            method: 'POST'
        });
    }
    
    // Products
    static async getProducts(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        return this.request(`/products${queryString ? `?${queryString}` : ''}`);
    }
    
    static async getProduct(id) {
        return this.request(`/products/${id}`);
    }
    
    static async createProduct(productData) {
        return this.request('/products', {
            method: 'POST',
            body: JSON.stringify(productData)
        });
    }
    
    static async updateProduct(id, productData) {
        return this.request(`/products/${id}`, {
            method: 'PUT',
            body: JSON.stringify(productData)
        });
    }
    
    static async deleteProduct(id) {
        return this.request(`/products/${id}`, {
            method: 'DELETE'
        });
    }
    
    // Categories
    static async getCategories() {
        return this.request('/categories');
    }
    
    static async getCategory(id) {
        return this.request(`/categories/${id}`);
    }
    
    static async createCategory(categoryData) {
        return this.request('/categories', {
            method: 'POST',
            body: JSON.stringify(categoryData)
        });
    }
    
    static async updateCategory(id, categoryData) {
        return this.request(`/categories/${id}`, {
            method: 'PUT',
            body: JSON.stringify(categoryData)
        });
    }
    
    static async deleteCategory(id) {
        return this.request(`/categories/${id}`, {
            method: 'DELETE'
        });
    }
    
    // Cart
    static async getCart() {
        return this.request('/user/cart');
    }
    
    static async addToCart(productId, quantity = 1) {
        return this.request('/user/cart/add', {
            method: 'POST',
            body: JSON.stringify({ product_id: productId, quantity })
        });
    }
    
    static async updateCartItem(itemId, quantity) {
        return this.request(`/user/cart/update/${itemId}`, {
            method: 'POST',
            body: JSON.stringify({ quantity })
        });
    }
    
    static async removeFromCart(itemId) {
        return this.request(`/user/cart/remove/${itemId}`, {
            method: 'DELETE'
        });
    }
    
    static async clearCart() {
        return this.request('/user/cart/clear', {
            method: 'DELETE'
        });
    }
    
    // Checkout
    static async checkout(checkoutData) {
        return this.request('/checkout', {
            method: 'POST',
            body: JSON.stringify(checkoutData)
        });
    }
    
    // Invoices
    static async getInvoices(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        return this.request(`/invoices/my-invoices${queryString ? `?${queryString}` : ''}`);
    }
    
    static async getInvoice(id) {
        return this.request(`/invoices/my-invoices/${id}`);
    }
    
    static async updateInvoiceStatus(id, status) {
        return this.request(`/invoices/${id}/status`, {
            method: 'PUT',
            body: JSON.stringify({ status })
        });
    }
    
    // Users
    static async getUsers(params = {}) {
        const queryString = new URLSearchParams(params).toString();
        return this.request(`/users${queryString ? `?${queryString}` : ''}`);
    }
    
    static async getUser(id) {
        return this.request(`/users/${id}`);
    }
    
    static async createUser(userData) {
        return this.request('/users', {
            method: 'POST',
            body: JSON.stringify(userData)
        });
    }
    
    static async updateUser(id, userData) {
        return this.request(`/users/${id}`, {
            method: 'PUT',
            body: JSON.stringify(userData)
        });
    }
    
    static async deleteUser(id) {
        return this.request(`/users/${id}`, {
            method: 'DELETE'
        });
    }
    
    // Admin Dashboard
    static async getDashboardStats() {
        return this.request('/admin/dashboard/stats');
    }
    
    static async getRecentInvoices() {
        return this.request('/admin/dashboard/invoices');
    }
    
    static async getLowStockProducts() {
        return this.request('/admin/dashboard/low-stock');
    }
    
    static async getSalesChart() {
        return this.request('/admin/dashboard/sales-chart');
    }
    
    static async getProductsChart() {
        return this.request('/admin/dashboard/products-chart');
    }
}

// Export for use in other files
window.API = API;
