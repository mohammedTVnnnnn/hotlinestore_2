@extends('layouts.app')

@section('title', 'التسجيل - Hot Line')

@section('content')
<style>
.auth-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  background:#f7f7fa;
}
.auth-card {
  background:rgb(247, 231, 189);
  border-radius: 16px;
  box-shadow: 0 2px 24px 0 #0001;
  padding: 36px 32px 28px 32px;
  max-width: 420px;
  width: 100%;
  margin: 32px 0;
}
.auth-header {
  text-align: center;
  margin-bottom: 24px;
}
.auth-logo {
  width: 64px;
  margin-bottom: 8px;
}
.auth-header h1 {
  font-size: 2rem;
  margin: 0 0 6px 0;
  font-weight: 800;
  color: #222;
}
.auth-header p {
  color: #888;
  font-size: 1rem;
  margin-bottom: 0;
}
.auth-form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}
.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.form-group label {
  font-weight: 600;
  color: #333;
  margin-bottom: 2px;
}
.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="password"],
.form-group input[type="tel"] {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 10px 12px;
  font-size: 1rem;
  background: #fafbfc;
  transition: border 0.2s;
}
.form-group input:focus {
  border-color: #ff9800;
  outline: none;
  background: #fff;
}
.checkbox-label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.98rem;
  color: #555;
  cursor: pointer;
}
.checkbox-label input[type="checkbox"] {
  accent-color: #ff9800;
  width: 18px;
  height: 18px;
}
.terms-link {
  color: #ff9800;
  text-decoration: underline;
  font-weight: 600;
}
.auth-divider {
  display: flex;
  align-items: center;
  text-align: center;
  margin: 18px 0 0 0;
  color: #bbb;
  font-size: 1rem;
}
.auth-divider span {
  background: #fff;
  padding: 0 12px;
  position: relative;
  z-index: 1;
}
.auth-divider:before,
.auth-divider:after {
  content: "";
  flex: 1;
  height: 1px;
  background: #eee;
  margin: 0 4px;
}
.alert {
  padding: 10px 14px;
  border-radius: 8px;
  margin-bottom: 10px;
  font-size: 1rem;
}
.alert-danger {
  background: #ffeaea;
  color: #c00;
  border: 1px solid #ffbdbd;
}
@media (max-width: 600px) {
  .auth-card {
    padding: 18px 8px 16px 8px;
    max-width: 98vw;
  }
}
</style>



<div class="auth-container">
  <div class="auth-card">
    <div class="auth-header">
      <img src="{{ asset('logo_header.svg') }}" alt="Hot Line Logo" class="auth-logo">
      <h1>إنشاء حساب جديد</h1>
      <p>انضم إلى مجتمع HotLine</p>
    </div>
    
    <form class="auth-form" id="registerForm" method="POST" action="{{ route('register.post') }}">
        @csrf
        
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        
        <div class="form-group">
          <label for="name">الاسم الكامل</label>
          <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" 
            placeholder="أدخل اسمك الكامل"
            required
            autocomplete="name"
          >
        </div>
        
        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            placeholder="أدخل بريدك الإلكتروني"
            required
            autocomplete="email"
          >
        </div>
        
        <div class="form-group">
          <label for="phone">رقم الهاتف</label>
          <input 
            type="tel" 
            id="phone" 
            name="phone" 
            value="{{ old('phone') }}" 
            placeholder="أدخل رقم هاتفك"
            required
            autocomplete="tel"
          >
        </div>
        
        <div class="form-group">
          <label for="company">اسم الشركة (اختياري)</label>
          <input 
            type="text" 
            id="company" 
            name="company" 
            value="{{ old('company') }}"
            placeholder="أدخل اسم شركتك"
            autocomplete="organization"
          >
        </div>
        
        <div class="form-group">
          <label for="password">كلمة المرور</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder="أدخل كلمة المرور"
            required
            autocomplete="new-password"
            minlength="8"
          >
        </div>
        
        <div class="form-group">
          <label for="password_confirmation">تأكيد كلمة المرور</label>
          <input 
            type="password" 
            id="password_confirmation" 
            name="password_confirmation" 
            placeholder="أعد إدخال كلمة المرور"
            required
            autocomplete="new-password"
            minlength="8"
          >
        </div>
        
        <div class="form-group">
          <label class="checkbox-label">
            <input type="checkbox" id="agreeTerms" name="agreeTerms" required>
            <span>أوافق على <a href="#" target="_blank" class="terms-link">الشروط والأحكام</a></span>
          </label>
        </div>
        
        <button type="submit" class="btn btn-primary btn-large">
          <span>إنشاء الحساب</span>
        </button>
        
        <div class="auth-divider">
          <span>أو</span>
        </div>
        <a href="{{ route('login') }}" class="btn btn-secondary btn-large">
          <span>لديك حساب بالفعل؟ سجل الدخول</span>
        </a>
      </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Refresh CSRF token every 5 minutes
    setInterval(function() {
        fetch('/csrf-token')
            .then(response => response.json())
            .then(data => {
                const csrfInput = document.querySelector('input[name="_token"]');
                if (csrfInput) {
                    csrfInput.value = data.csrf_token;
                }
            })
            .catch(error => {
                console.log('CSRF token refresh failed:', error);
            });
    }, 5 * 60 * 1000); // 5 minutes
});
</script>
@endsection

