@extends('layouts.app')

@section('title', 'الملف الشخصي - Hot Line')

@section('content')
<style>
.profile-container {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
}

.profile-header {
  background: linear-gradient(135deg, #ff9800, #f57c00);
  border-radius: 15px;
  padding: 40px;
  margin-bottom: 30px;
  text-align: center;
  color: white;
}

.profile-avatar {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: rgba(255,255,255,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 3rem;
  color: white;
  border: 4px solid rgba(255,255,255,0.3);
}

.profile-info h2 {
  margin: 0 0 10px 0;
  font-size: 2.2rem;
  font-weight: 800;
}

.profile-info p {
  margin: 5px 0;
  font-size: 1.1rem;
  opacity: 0.9;
}

.profile-tabs {
  display: flex;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  margin-bottom: 30px;
  overflow: hidden;
}

.tab-button {
  flex: 1;
  padding: 20px;
  background: none;
  border: none;
  font-size: 1rem;
  font-weight: 600;
  color: #666;
  cursor: pointer;
  transition: all 0.3s ease;
  border-bottom: 3px solid transparent;
}

.tab-button.active {
  color: #ff9800;
  border-bottom-color: #ff9800;
  background: #fff8f0;
}

.tab-content {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  display: none;
}

.tab-content.active {
  display: block;
}

.form-group {
  margin-bottom: 25px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
  font-size: 1rem;
}

.form-group input,
.form-group textarea,
.form-group select {
  width: 100%;
  padding: 15px;
  border: 2px solid #e9ecef;
  border-radius: 10px;
  font-size: 16px;
  transition: all 0.3s ease;
  background: #f8f9fa;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
  outline: none;
  border-color: #ff9800;
  background: white;
  box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.1);
}

.form-group textarea {
  resize: vertical;
  min-height: 100px;
}

.btn {
  padding: 15px 30px;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
  text-align: center;
}

.btn-primary {
  background: #ff9800;
  color: white;
}

.btn-primary:hover {
  background: #e68900;
  transform: translateY(-2px);
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
  transform: translateY(-2px);
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn-danger:hover {
  background: #c82333;
  transform: translateY(-2px);
}

.alert {
  padding: 15px 20px;
  border-radius: 10px;
  margin-bottom: 25px;
  font-weight: 500;
}

.alert-success {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.alert-danger {
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}

.password-section {
  border-top: 2px solid #e9ecef;
  padding-top: 30px;
  margin-top: 30px;
}

.password-section h3 {
  margin-bottom: 20px;
  color: #333;
  font-size: 1.3rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
}

@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
  }
  
  .profile-tabs {
    flex-direction: column;
  }
  
  .tab-button {
    border-bottom: none;
    border-right: 3px solid transparent;
  }
  
  .tab-button.active {
    border-right-color: #ff9800;
    border-bottom: none;
  }
}

.user-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

.stat-item {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 10px;
  text-align: center;
  border: 2px solid #e9ecef;
}

.stat-number {
  font-size: 2rem;
  font-weight: 800;
  color: #ff9800;
  margin-bottom: 5px;
}

.stat-label {
  color: #666;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 1px;
}
</style>

<div class="profile-container">
  <div class="profile-header">
    <div class="profile-avatar">
      <i class="fas fa-user"></i>
    </div>
    <div class="profile-info">
      <h2>{{ $user->name }}</h2>
      <p>{{ $user->email }}</p>
      <p>{{ $user->role === 'admin' ? 'مدير النظام' : ($user->role === 'manager' ? 'مدير' : 'عميل') }}</p>
      <p>عضو منذ {{ $user->created_at->format('Y/m/d') }}</p>
    </div>
  </div>

  <!-- إحصائيات المستخدم -->
  <div class="user-stats">
    <div class="stat-item">
      <div class="stat-number">{{ $user->invoices()->count() }}</div>
      <div class="stat-label">إجمالي الطلبات</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">{{ $user->invoices()->where('status', 'completed')->sum('total') }} د.أ</div>
      <div class="stat-label">إجمالي المشتريات</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">{{ $user->activeCart ? $user->activeCart->cartItems()->count() : 0 }}</div>
      <div class="stat-label">عناصر في السلة</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'أول مرة' }}</div>
      <div class="stat-label">آخر دخول</div>
    </div>
  </div>

  <!-- تبويبات -->
  <div class="profile-tabs">
    <button class="tab-button active" onclick="showTab('personal')">البيانات الشخصية</button>
    <button class="tab-button" onclick="showTab('password')">كلمة المرور</button>
    <button class="tab-button" onclick="showTab('settings')">الإعدادات</button>
  </div>

  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul style="margin: 0; padding: 0; list-style: none;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- البيانات الشخصية -->
  <div id="personal" class="tab-content active">
    <h3 style="margin-bottom: 25px; color: #333;">تعديل البيانات الشخصية</h3>
    
    <form method="POST" action="{{ route('user.profile.update') }}">
      @csrf
      
      <div class="form-row">
        <div class="form-group">
          <label for="name">الاسم الكامل *</label>
          <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
          <label for="email">البريد الإلكتروني *</label>
          <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="phone">رقم الهاتف</label>
          <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
        </div>

        <div class="form-group">
          <label for="city">المدينة</label>
          <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}">
        </div>
      </div>

      <div class="form-group">
        <label for="address">العنوان</label>
        <textarea id="address" name="address" placeholder="أدخل عنوانك الكامل">{{ old('address', $user->address) }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="postal_code">الرمز البريدي</label>
          <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </form>
  </div>

  <!-- كلمة المرور -->
  <div id="password" class="tab-content">
    <h3 style="margin-bottom: 25px; color: #333;">تغيير كلمة المرور</h3>
    
    <form method="POST" action="{{ route('user.password.change') }}">
      @csrf
      
      <div class="form-group">
        <label for="current_password">كلمة المرور الحالية *</label>
        <input type="password" id="current_password" name="current_password" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="password">كلمة المرور الجديدة *</label>
          <input type="password" id="password" name="password" minlength="8" required>
        </div>

        <div class="form-group">
          <label for="password_confirmation">تأكيد كلمة المرور الجديدة *</label>
          <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">تغيير كلمة المرور</button>
    </form>
  </div>

  <!-- الإعدادات -->
  <div id="settings" class="tab-content">
    <h3 style="margin-bottom: 25px; color: #333;">إعدادات الحساب</h3>
    
    <form method="POST" action="{{ route('user.settings.update') }}">
      @csrf
      
      <div class="form-group">
        <label>
          <input type="checkbox" name="notifications_email" value="1" {{ $user->settings['notifications_email'] ?? true ? 'checked' : '' }}>
          تلقي الإشعارات عبر البريد الإلكتروني
        </label>
      </div>

      <div class="form-group">
        <label>
          <input type="checkbox" name="notifications_sms" value="1" {{ $user->settings['notifications_sms'] ?? false ? 'checked' : '' }}>
          تلقي الإشعارات عبر الرسائل النصية
        </label>
      </div>

      <div class="form-group">
        <label>
          <input type="checkbox" name="newsletter" value="1" {{ $user->settings['newsletter'] ?? true ? 'checked' : '' }}>
          الاشتراك في النشرة الإخبارية
        </label>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="language">اللغة المفضلة</label>
          <select id="language" name="language">
            <option value="ar" {{ ($user->settings['language'] ?? 'ar') === 'ar' ? 'selected' : '' }}>العربية</option>
            <option value="en" {{ ($user->settings['language'] ?? 'ar') === 'en' ? 'selected' : '' }}>English</option>
          </select>
        </div>

        <div class="form-group">
          <label for="timezone">المنطقة الزمنية</label>
          <select id="timezone" name="timezone">
            <option value="Asia/Amman" {{ ($user->settings['timezone'] ?? 'Asia/Amman') === 'Asia/Amman' ? 'selected' : '' }}>الأردن (GMT+3)</option>
            <option value="Asia/Dubai" {{ ($user->settings['timezone'] ?? 'Asia/Amman') === 'Asia/Dubai' ? 'selected' : '' }}>دبي (GMT+4)</option>
            <option value="Asia/Riyadh" {{ ($user->settings['timezone'] ?? 'Asia/Amman') === 'Asia/Riyadh' ? 'selected' : '' }}>الرياض (GMT+3)</option>
          </select>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
    </form>
  </div>

  <!-- إجراءات إضافية -->
  <div style="margin-top: 30px; text-align: center;">
    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">العودة للوحة التحكم</a>
    <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-right: 10px;">
      @csrf
      <button type="submit" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من تسجيل الخروج؟')">تسجيل الخروج</button>
    </form>
  </div>
</div>

<script>
function showTab(tabName) {
  // إخفاء جميع المحتويات
  const contents = document.querySelectorAll('.tab-content');
  contents.forEach(content => content.classList.remove('active'));
  
  // إزالة التفعيل من جميع الأزرار
  const buttons = document.querySelectorAll('.tab-button');
  buttons.forEach(button => button.classList.remove('active'));
  
  // إظهار المحتوى المحدد
  document.getElementById(tabName).classList.add('active');
  
  // تفعيل الزر المحدد
  event.target.classList.add('active');
}

// تحديث عداد السلة
document.addEventListener('DOMContentLoaded', function() {
  const cartCount = {{ $user->activeCart ? $user->activeCart->cartItems()->count() : 0 }};
  const cartCountElement = document.querySelector('.cart-count');
  if (cartCountElement) {
    cartCountElement.textContent = cartCount;
  }
});
</script>
@endsection
