@extends('layouts.app')

@section('title', 'لوحة تحكم الأدمن - Hot Line')

@section('content')
<style>
.admin-dashboard {
  max-width: 1400px;
  margin: 0 auto;
  padding: 20px;
}

.admin-header {
  background: linear-gradient(135deg, #dc3545, #c82333, #b71c1c);
  color: white;
  border-radius: var(--radius-lg);
  padding: var(--spacing-xl);
  margin-bottom: var(--spacing-xl);
  text-align: center;
  position: relative;
  overflow: hidden;
  box-shadow: var(--shadow-xl);
}

.admin-header::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.1) 100%);
  animation: shimmer 3s ease-in-out infinite;
}

@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

.admin-header h1 {
  margin: 0 0 var(--spacing-sm) 0;
  font-size: var(--text-4xl);
  font-weight: 800;
  position: relative;
  z-index: 2;
  text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.admin-header p {
  margin: 0 0 var(--spacing-md) 0;
  font-size: var(--text-lg);
  opacity: 0.9;
  position: relative;
  z-index: 2;
}

.admin-nav-buttons {
  display: flex;
  justify-content: center;
  gap: 1rem;
  margin-top: 1rem;
  position: relative;
  z-index: 2;
}

.admin-nav-buttons .btn {
  padding: 0.75rem 1.5rem;
  border: 2px solid rgba(255, 255, 255, 0.3);
  background: rgba(255, 255, 255, 0.1);
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.3s ease;
  backdrop-filter: blur(10px);
}

.admin-nav-buttons .btn:hover {
  background: rgba(255, 255, 255, 0.2);
  border-color: rgba(255, 255, 255, 0.5);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: var(--spacing-md);
  margin-bottom: var(--spacing-xl);
}

.stat-card {
  background: white;
  border-radius: var(--radius);
  padding: var(--spacing-lg);
  box-shadow: var(--shadow);
  text-align: center;
  transition: var(--transition);
  border-left: 4px solid #dc3545;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #dc3545, #ff6b6b, #dc3545);
  transform: scaleX(0);
  transition: var(--transition);
}

.stat-card:hover::before {
  transform: scaleX(1);
}

.stat-card:hover {
  transform: translateY(-8px);
  box-shadow: var(--shadow-lg);
}

.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 15px;
  font-size: 1.5rem;
  color: white;
}

.stat-icon.users { background: #007bff; }
.stat-icon.products { background: #28a745; }
.stat-icon.orders { background: #ffc107; }
.stat-icon.revenue { background: #17a2b8; }
.stat-icon.categories { background: #6f42c1; }
.stat-icon.carts { background: #fd7e14; }

.stat-number {
  font-size: 2rem;
  font-weight: 800;
  color: #333;
  margin-bottom: 5px;
}

.stat-label {
  color: #666;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.dashboard-grid {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 30px;
  margin-bottom: 30px;
}

.dashboard-card {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.dashboard-card h3 {
  margin: 0 0 20px 0;
  color: #333;
  font-size: 1.3rem;
  font-weight: 600;
  border-bottom: 2px solid #dc3545;
  padding-bottom: 10px;
}

.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

.table th,
.table td {
  padding: 12px;
  text-align: right;
  border-bottom: 1px solid #eee;
}

.table th {
  background: #f8f9fa;
  font-weight: 600;
  color: #333;
}

.table tbody tr {
  transition: var(--transition);
}

.table tbody tr:hover {
  background: rgba(220, 53, 69, 0.05);
  transform: scale(1.01);
  box-shadow: var(--shadow-sm);
}

.badge {
  padding: var(--spacing-xs) var(--spacing-sm);
  border-radius: var(--radius-sm);
  font-size: var(--text-sm);
  font-weight: 600;
  text-transform: uppercase;
  transition: var(--transition);
  display: inline-block;
}

.badge:hover {
  transform: scale(1.05);
  box-shadow: var(--shadow-sm);
}

.badge-success {
  background: #d4edda;
  color: #155724;
}

.badge-warning {
  background: #fff3cd;
  color: #856404;
}

.badge-danger {
  background: #f8d7da;
  color: #721c24;
}

.badge-info {
  background: #d1ecf1;
  color: #0c5460;
}

.admin-actions {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  margin-top: 30px;
}

.action-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: var(--spacing-sm) var(--spacing-md);
  background: white;
  border: 2px solid #dc3545;
  border-radius: var(--radius);
  color: #dc3545;
  text-decoration: none;
  font-weight: 600;
  transition: var(--transition);
  position: relative;
  overflow: hidden;
}

.action-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(220, 53, 69, 0.1), transparent);
  transition: left 0.6s ease;
}

.action-btn:hover::before {
  left: 100%;
}

.action-btn:hover {
  background: #dc3545;
  color: white;
  transform: translateY(-3px);
  box-shadow: var(--shadow);
}

.action-btn i {
  margin-left: 8px;
  font-size: 1.2rem;
}

.chart-container {
  height: 300px;
  margin-top: 20px;
}

@media (max-width: 768px) {
  .dashboard-grid {
    grid-template-columns: 1fr;
  }
  
  .stats-grid {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  }
}
</style>

<div class="admin-dashboard">
  <div class="admin-header">
    <h1>لوحة تحكم الأدمن 🔧</h1>
    <p>مرحباً، {{ Auth::user()->name }}! إدارة شاملة للموقع</p>
    <div class="admin-nav-buttons">
      <a href="{{ route('admin.products') }}" class="btn btn-outline-light me-3">
        <i class="fas fa-box"></i> إدارة المنتجات
      </a>
      <a href="{{ route('admin.categories') }}" class="btn btn-outline-light me-3">
        <i class="fas fa-tags"></i> إدارة الأقسام
      </a>
      <a href="{{ route('admin.users') }}" class="btn btn-outline-light">
        <i class="fas fa-users"></i> إدارة المستخدمين
      </a>
    </div>
  </div>

  <!-- إحصائيات سريعة -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon users">
        <i class="fas fa-users"></i>
      </div>
      <div class="stat-number">{{ $stats['total_users'] }}</div>
      <div class="stat-label">إجمالي المستخدمين</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon products">
        <i class="fas fa-box"></i>
      </div>
      <div class="stat-number">{{ $stats['total_products'] }}</div>
      <div class="stat-label">إجمالي المنتجات</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon orders">
        <i class="fas fa-shopping-bag"></i>
      </div>
      <div class="stat-number">{{ $stats['total_orders'] }}</div>
      <div class="stat-label">إجمالي الطلبات</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon revenue">
        <i class="fas fa-dollar-sign"></i>
      </div>
      <div class="stat-number">{{ number_format($stats['total_revenue'], 2) }} د.أ</div>
      <div class="stat-label">إجمالي الإيرادات</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon categories">
        <i class="fas fa-tags"></i>
      </div>
      <div class="stat-number">{{ $stats['total_categories'] }}</div>
      <div class="stat-label">إجمالي الفئات</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon carts">
        <i class="fas fa-shopping-cart"></i>
      </div>
      <div class="stat-number">{{ $stats['active_carts'] }}</div>
      <div class="stat-label">السلات النشطة</div>
    </div>
  </div>

  <!-- المحتوى الرئيسي -->
  <div class="dashboard-grid">
    <!-- آخر الطلبات -->
    <div class="dashboard-card">
      <h3>آخر الطلبات</h3>
      @if($recent_orders->count() > 0)
        <table class="table">
          <thead>
            <tr>
              <th>رقم الطلب</th>
              <th>العميل</th>
              <th>المبلغ</th>
              <th>الحالة</th>
              <th>التاريخ</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recent_orders as $order)
              <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ number_format($order->total, 2) }} د.أ</td>
                <td>
                  <span class="badge badge-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'danger') }}">
                    {{ $order->status === 'pending' ? 'معلق' : ($order->status === 'completed' ? 'مكتمل' : 'ملغي') }}
                  </span>
                </td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد طلبات بعد</p>
      @endif
    </div>

    <!-- آخر المستخدمين -->
    <div class="dashboard-card">
      <h3>آخر المستخدمين</h3>
      @if($recent_users->count() > 0)
        <table class="table">
          <thead>
            <tr>
              <th>الاسم</th>
              <th>الدور</th>
              <th>التاريخ</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recent_users as $user)
              <tr>
                <td>{{ $user->name }}</td>
                <td>
                  <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'manager' ? 'warning' : 'info') }}">
                    {{ $user->role === 'admin' ? 'مدير' : ($user->role === 'manager' ? 'مشرف' : 'عميل') }}
                  </span>
                </td>
                <td>{{ $user->created_at->format('Y-m-d') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد مستخدمين بعد</p>
      @endif
    </div>
  </div>

  <!-- المنتجات الأكثر مبيعاً -->
  @if($top_products->count() > 0)
    <div class="dashboard-card">
      <h3>المنتجات الأكثر مبيعاً</h3>
      <table class="table">
        <thead>
          <tr>
            <th>المنتج</th>
            <th>الكمية المباعة</th>
          </tr>
        </thead>
        <tbody>
          @foreach($top_products as $product)
            <tr>
              <td>{{ $product->name }}</td>
              <td>{{ $product->total_sold }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <!-- إجراءات سريعة -->
  <div class="admin-actions">
    <a href="{{ route('admin.users') }}" class="action-btn">
      <i class="fas fa-users"></i>
      إدارة المستخدمين
    </a>
    <a href="{{ route('admin.products') }}" class="action-btn">
      <i class="fas fa-box"></i>
      إدارة المنتجات
    </a>
    <a href="{{ route('admin.categories') }}" class="action-btn">
      <i class="fas fa-tags"></i>
      إدارة الفئات
    </a>
    <a href="{{ route('admin.invoices') }}" class="action-btn">
      <i class="fas fa-file-invoice"></i>
      إدارة الطلبات
    </a>
    <a href="{{ route('user.dashboard') }}" class="action-btn">
      <i class="fas fa-user"></i>
      لوحة المستخدم
    </a>
  </div>
</div>

<script>
// تحديث عداد السلة
document.addEventListener('DOMContentLoaded', function() {
  // يمكن إضافة كود لتحديث عداد السلة هنا
});
</script>
@endsection