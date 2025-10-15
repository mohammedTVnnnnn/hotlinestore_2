@extends('layouts.app')

@section('title', 'الإعدادات - Hot Line')

@section('content')
<style>
.settings-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.page-header {
  background: linear-gradient(135deg, #ff9800, #f57c00);
  color: white;
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 30px;
  text-align: center;
}

.page-header h1 {
  margin: 0 0 10px 0;
  font-size: 2.5rem;
  font-weight: 800;
}

.page-header p {
  margin: 0;
  font-size: 1.1rem;
  opacity: 0.9;
}

.settings-tabs {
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

.settings-content {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  display: none;
}

.settings-content.active {
  display: block;
}

.settings-section {
  margin-bottom: 40px;
}

.settings-section h3 {
  margin: 0 0 20px 0;
  color: #333;
  font-size: 1.3rem;
  font-weight: 600;
  border-bottom: 2px solid #e9ecef;
  padding-bottom: 10px;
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
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 15px;
  border: 2px solid #e9ecef;
  border-radius: 10px;
  font-size: 16px;
  transition: all 0.3s ease;
  background: #f8f9fa;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #ff9800;
  background: white;
  box-shadow: 0 0 0 3px rgba(255, 152, 0, 0.1);
}

.checkbox-group {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 15px;
}

.checkbox-group input[type="checkbox"] {
  width: auto;
  margin: 0;
}

.checkbox-group label {
  margin: 0;
  font-weight: 500;
  color: #333;
  cursor: pointer;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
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

.alert-warning {
  background: #fff3cd;
  color: #856404;
  border: 1px solid #ffeaa7;
}

.danger-zone {
  background: #fff5f5;
  border: 2px solid #fed7d7;
  border-radius: 12px;
  padding: 25px;
  margin-top: 40px;
}

.danger-zone h3 {
  color: #dc3545;
  margin-bottom: 15px;
}

.danger-zone p {
  color: #666;
  margin-bottom: 20px;
}

@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
  }
  
  .settings-tabs {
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
</style>

<div class="settings-container">
  <div class="page-header">
    <h1>الإعدادات ⚙️</h1>
    <p>إدارة إعدادات حسابك وتفضيلاتك</p>
  </div>

  <!-- تبويبات الإعدادات -->
  <div class="settings-tabs">
    <button class="tab-button active" onclick="showSettingsTab('notifications')">الإشعارات</button>
    <button class="tab-button" onclick="showSettingsTab('privacy')">الخصوصية</button>
    <button class="tab-button" onclick="showSettingsTab('account')">الحساب</button>
    <button class="tab-button" onclick="showSettingsTab('preferences')">التفضيلات</button>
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

  <!-- إعدادات الإشعارات -->
  <div id="notifications" class="settings-content active">
    <form method="POST" action="{{ route('user.settings.update') }}">
      @csrf
      
      <div class="settings-section">
        <h3>إعدادات الإشعارات</h3>
        
        <div class="checkbox-group">
          <input type="checkbox" id="notifications_email" name="notifications_email" value="1" 
                 {{ $user->settings['notifications_email'] ?? true ? 'checked' : '' }}>
          <label for="notifications_email">تلقي الإشعارات عبر البريد الإلكتروني</label>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="notifications_sms" name="notifications_sms" value="1" 
                 {{ $user->settings['notifications_sms'] ?? false ? 'checked' : '' }}>
          <label for="notifications_sms">تلقي الإشعارات عبر الرسائل النصية</label>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="newsletter" name="newsletter" value="1" 
                 {{ $user->settings['newsletter'] ?? true ? 'checked' : '' }}>
          <label for="newsletter">الاشتراك في النشرة الإخبارية</label>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="promotions" name="promotions" value="1" 
                 {{ $user->settings['promotions'] ?? true ? 'checked' : '' }}>
          <label for="promotions">تلقي عروض خاصة وتخفيضات</label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">حفظ إعدادات الإشعارات</button>
    </form>
  </div>

  <!-- إعدادات الخصوصية -->
  <div id="privacy" class="settings-content">
    <form method="POST" action="{{ route('user.settings.update') }}">
      @csrf
      
      <div class="settings-section">
        <h3>إعدادات الخصوصية</h3>
        
        <div class="checkbox-group">
          <input type="checkbox" id="profile_public" name="profile_public" value="1" 
                 {{ $user->settings['profile_public'] ?? false ? 'checked' : '' }}>
          <label for="profile_public">جعل الملف الشخصي مرئياً للآخرين</label>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="show_activity" name="show_activity" value="1" 
                 {{ $user->settings['show_activity'] ?? true ? 'checked' : '' }}>
          <label for="show_activity">إظهار نشاطي في الموقع</label>
        </div>
        
        <div class="checkbox-group">
          <input type="checkbox" id="data_collection" name="data_collection" value="1" 
                 {{ $user->settings['data_collection'] ?? true ? 'checked' : '' }}>
          <label for="data_collection">السماح بجمع البيانات لتحسين الخدمة</label>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">حفظ إعدادات الخصوصية</button>
    </form>
  </div>

  <!-- إعدادات الحساب -->
  <div id="account" class="settings-content">
    <div class="settings-section">
      <h3>معلومات الحساب</h3>
      
      <div class="form-row">
        <div class="form-group">
          <label>اسم المستخدم</label>
          <input type="text" value="{{ $user->name }}" readonly>
        </div>
        
        <div class="form-group">
          <label>البريد الإلكتروني</label>
          <input type="email" value="{{ $user->email }}" readonly>
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label>نوع الحساب</label>
          <input type="text" value="{{ $user->role === 'admin' ? 'مدير النظام' : ($user->role === 'manager' ? 'مدير' : 'عميل') }}" readonly>
        </div>
        
        <div class="form-group">
          <label>تاريخ الإنشاء</label>
          <input type="text" value="{{ $user->created_at->format('Y-m-d') }}" readonly>
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label>آخر دخول</label>
          <input type="text" value="{{ $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : 'أول مرة' }}" readonly>
        </div>
        
        <div class="form-group">
          <label>حالة الحساب</label>
          <input type="text" value="{{ $user->is_active ? 'نشط' : 'معطل' }}" readonly>
        </div>
      </div>
    </div>

    <div class="settings-section">
      <h3>تغيير كلمة المرور</h3>
      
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
  </div>

  <!-- التفضيلات -->
  <div id="preferences" class="settings-content">
    <form method="POST" action="{{ route('user.settings.update') }}">
      @csrf
      
      <div class="settings-section">
        <h3>التفضيلات العامة</h3>
        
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
              <option value="Asia/Kuwait" {{ ($user->settings['timezone'] ?? 'Asia/Amman') === 'Asia/Kuwait' ? 'selected' : '' }}>الكويت (GMT+3)</option>
            </select>
          </div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="currency">العملة المفضلة</label>
            <select id="currency" name="currency">
              <option value="JOD" {{ ($user->settings['currency'] ?? 'JOD') === 'JOD' ? 'selected' : '' }}>دينار أردني (JOD)</option>
              <option value="USD" {{ ($user->settings['currency'] ?? 'JOD') === 'USD' ? 'selected' : '' }}>دولار أمريكي (USD)</option>
              <option value="EUR" {{ ($user->settings['currency'] ?? 'JOD') === 'EUR' ? 'selected' : '' }}>يورو (EUR)</option>
            </select>
          </div>

          <div class="form-group">
            <label for="theme">المظهر</label>
            <select id="theme" name="theme">
              <option value="light" {{ ($user->settings['theme'] ?? 'light') === 'light' ? 'selected' : '' }}>فاتح</option>
              <option value="dark" {{ ($user->settings['theme'] ?? 'light') === 'dark' ? 'selected' : '' }}>داكن</option>
              <option value="auto" {{ ($user->settings['theme'] ?? 'light') === 'auto' ? 'selected' : '' }}>تلقائي</option>
            </select>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">حفظ التفضيلات</button>
    </form>
  </div>

  <!-- منطقة الخطر -->
  <div class="danger-zone">
    <h3>⚠️ منطقة الخطر</h3>
    <p>هذه الإجراءات لا يمكن التراجع عنها. كن حذراً.</p>
    
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
      <button class="btn btn-danger" onclick="deleteAccount()">حذف الحساب نهائياً</button>
      <button class="btn btn-secondary" onclick="exportData()">تصدير بياناتي</button>
    </div>
  </div>

  <!-- إجراءات إضافية -->
  <div style="margin-top: 30px; text-align: center;">
    <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">العودة للوحة التحكم</a>
    <a href="{{ route('user.profile') }}" class="btn btn-secondary">الملف الشخصي</a>
  </div>
</div>

<script>
function showSettingsTab(tabName) {
  // إخفاء جميع المحتويات
  const contents = document.querySelectorAll('.settings-content');
  contents.forEach(content => content.classList.remove('active'));
  
  // إزالة التفعيل من جميع الأزرار
  const buttons = document.querySelectorAll('.tab-button');
  buttons.forEach(button => button.classList.remove('active'));
  
  // إظهار المحتوى المحدد
  document.getElementById(tabName).classList.add('active');
  
  // تفعيل الزر المحدد
  event.target.classList.add('active');
}

function deleteAccount() {
  if (confirm('هل أنت متأكد من حذف حسابك نهائياً؟ هذا الإجراء لا يمكن التراجع عنه.')) {
    if (confirm('تأكيد نهائي: هل أنت متأكد 100% من حذف حسابك؟')) {
      // يمكن إضافة API call لحذف الحساب هنا
      alert('سيتم إضافة وظيفة حذف الحساب قريباً');
    }
  }
}

function exportData() {
  // يمكن إضافة وظيفة تصدير البيانات هنا
  alert('سيتم إضافة وظيفة تصدير البيانات قريباً');
}

// تحديث عداد السلة
document.addEventListener('DOMContentLoaded', function() {
  // يمكن إضافة كود لتحديث عداد السلة هنا
});
</script>
@endsection

