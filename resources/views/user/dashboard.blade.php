@extends('layouts.app')

@section('title', 'لوحة التحكم - Hot Line')

@section('content')
<style>
.dashboard-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.dashboard-header {
  background: linear-gradient(135deg, #ff9800, #f57c00);
  color: white;
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 30px;
  text-align: center;
}

.dashboard-header h1 {
  margin: 0 0 10px 0;
  font-size: 2.5rem;
  font-weight: 800;
}

.dashboard-header p {
  margin: 0;
  font-size: 1.1rem;
  opacity: 0.9;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-card {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  text-align: center;
  transition: transform 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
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

.stat-icon.orders { background: #4caf50; }
.stat-icon.pending { background: #ff9800; }
.stat-icon.completed { background: #2196f3; }
.stat-icon.spent { background: #9c27b0; }
.stat-icon.cart { background: #f44336; }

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
  border-bottom: 2px solid #ff9800;
  padding-bottom: 10px;
}

.order-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 0;
  border-bottom: 1px solid #eee;
}

.order-item:last-child {
  border-bottom: none;
}

.order-info h4 {
  margin: 0 0 5px 0;
  color: #333;
  font-size: 1rem;
}

.order-info p {
  margin: 0;
  color: #666;
  font-size: 0.9rem;
}

.order-status {
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
}

.order-status.pending { background: #fff3cd; color: #856404; }
.order-status.completed { background: #d4edda; color: #155724; }
.order-status.cancelled { background: #f8d7da; color: #721c24; }

.cart-item {
  display: flex;
  align-items: center;
  padding: 10px 0;
  border-bottom: 1px solid #eee;
}

.cart-item:last-child {
  border-bottom: none;
}

.cart-item img {
  width: 50px;
  height: 50px;
  object-fit: cover;
  border-radius: 8px;
  margin-left: 15px;
}

.cart-item-info h4 {
  margin: 0 0 5px 0;
  color: #333;
  font-size: 0.9rem;
}

.cart-item-info p {
  margin: 0;
  color: #666;
  font-size: 0.8rem;
}

.quick-actions {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  margin-top: 30px;
}

.action-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 15px 20px;
  background: white;
  border: 2px solid #ff9800;
  border-radius: 10px;
  color: #ff9800;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
}

.action-btn:hover {
  background: #ff9800;
  color: white;
  transform: translateY(-2px);
}

.action-btn i {
  margin-left: 8px;
  font-size: 1.2rem;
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

<div class="dashboard-container">
  <div class="dashboard-header">
    <h1>مرحباً، {{ $user->name }}! 👋</h1>
    <p>إليك نظرة عامة على حسابك ونشاطك</p>
  </div>

  <!-- إحصائيات سريعة -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon orders">
        <i class="fas fa-shopping-bag"></i>
      </div>
      <div class="stat-number">{{ $stats['total_orders'] }}</div>
      <div class="stat-label">إجمالي الطلبات</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon pending">
        <i class="fas fa-clock"></i>
      </div>
      <div class="stat-number">{{ $stats['pending_orders'] }}</div>
      <div class="stat-label">طلبات معلقة</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon completed">
        <i class="fas fa-check-circle"></i>
      </div>
      <div class="stat-number">{{ $stats['completed_orders'] }}</div>
      <div class="stat-label">طلبات مكتملة</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon spent">
        <i class="fas fa-dollar-sign"></i>
      </div>
      <div class="stat-number">{{ number_format($stats['total_spent'], 2) }} د.أ</div>
      <div class="stat-label">إجمالي المشتريات</div>
    </div>
    
    <div class="stat-card">
      <div class="stat-icon cart">
        <i class="fas fa-shopping-cart"></i>
      </div>
      <div class="stat-number">{{ $stats['cart_items'] }}</div>
      <div class="stat-label">عناصر في السلة</div>
    </div>
  </div>

  <!-- المحتوى الرئيسي -->
  <div class="dashboard-grid">
    <!-- آخر الطلبات -->
    <div class="dashboard-card">
      <h3>آخر الطلبات</h3>
      @if($recent_orders->count() > 0)
        @foreach($recent_orders as $order)
          <div class="order-item">
            <div class="order-info">
              <h4>طلب #{{ $order->id }}</h4>
              <p>{{ $order->created_at->format('Y-m-d H:i') }} - {{ $order->items->count() }} منتج</p>
            </div>
            <div class="order-status {{ $order->status }}">
              {{ $order->status === 'pending' ? 'معلق' : ($order->status === 'completed' ? 'مكتمل' : 'ملغي') }}
            </div>
          </div>
        @endforeach
        <div style="text-align: center; margin-top: 15px;">
          <a href="{{ route('user.invoices') }}" class="action-btn">عرض جميع الطلبات</a>
        </div>
      @else
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد طلبات بعد</p>
        <div style="text-align: center;">
          <a href="{{ route('products') }}" class="action-btn">تسوق الآن</a>
        </div>
      @endif
    </div>

    <!-- السلة -->
    <div class="dashboard-card">
      <h3>السلة</h3>
      @if($cart_items->count() > 0)
        @foreach($cart_items as $item)
          <div class="cart-item">
            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : asset('images/placeholder-category.svg') }}" alt="{{ $item->product->name }}">
            <div class="cart-item-info">
              <h4>{{ $item->product->name }}</h4>
              <p>{{ $item->quantity }} × {{ number_format($item->price, 2) }} د.أ</p>
            </div>
          </div>
        @endforeach
        <div style="text-align: center; margin-top: 15px;">
          <a href="{{ route('user.cart') }}" class="action-btn">عرض السلة</a>
        </div>
      @else
        <p style="text-align: center; color: #666; padding: 20px;">السلة فارغة</p>
        <div style="text-align: center;">
          <a href="{{ route('products') }}" class="action-btn">تسوق الآن</a>
        </div>
      @endif
    </div>
  </div>

  <!-- إجراءات سريعة -->
  <div class="quick-actions">
    <a href="{{ route('user.profile') }}" class="action-btn">
      <i class="fas fa-user"></i>
      الملف الشخصي
    </a>
    <a href="{{ route('user.invoices') }}" class="action-btn">
      <i class="fas fa-file-invoice"></i>
      فواتيري
    </a>
    <a href="{{ route('user.cart') }}" class="action-btn">
      <i class="fas fa-shopping-cart"></i>
      السلة
    </a>
    <a href="{{ route('products') }}" class="action-btn">
      <i class="fas fa-shopping-bag"></i>
      تسوق الآن
    </a>
    <a href="{{ route('user.settings') }}" class="action-btn">
      <i class="fas fa-cog"></i>
      الإعدادات
    </a>
  </div>
</div>

<script>
// تحديث عداد السلة في الهيدر
document.addEventListener('DOMContentLoaded', function() {
  const cartCount = {{ $stats['cart_items'] }};
  const cartCountElement = document.querySelector('.cart-count');
  if (cartCountElement) {
    cartCountElement.textContent = cartCount;
  }
});
</script>
@endsection

