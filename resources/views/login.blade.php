@extends('layouts.app')

@section('title', 'تسجيل الدخول - Hot Line')

@section('content')
<style>
.auth-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 80vh;
  background: #f7f7fa;
}
.auth-card {
  background: rgb(247, 231, 189);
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
.form-group input[type="email"],
.form-group input[type="password"] {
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
.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 8px;
  font-size: 0.98rem;
}
.checkbox-label {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #555;
  cursor: pointer;
}
.checkbox-label input[type="checkbox"] {
  accent-color: #ff9800;
  width: 18px;
  height: 18px;
}
.forgot-link {
  color: #ff9800;
  text-decoration: underline;
  font-weight: 600;
  font-size: 0.97rem;
}
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  padding: 1rem 1.5rem;
  border-radius: 16px;
  background: linear-gradient(135deg, #E6A000 0%, #F39C12 50%, #F1C40F 100%);
  color: #fff;
  font-weight: 700;
  font-size: 0.95rem;
  border: none;
  cursor: pointer;
  transition: background 0.2s, box-shadow 0.2s;
  margin-top: 8px;
}
.btn-primary {
  background: linear-gradient(135deg, #E6A000 0%, #F39C12 50%, #F1C40F 100%);
  color: #fff;
}
.btn-secondary {
  background: #fff;
  color: #E6A000;
  border: 2px solid #E6A000;
}
.btn-large {
  width: 100%;
  font-size: 1.1rem;
  padding: 1rem 0;
}
.btn:hover, .btn:focus {
  box-shadow: 0 4px 16px 0 #e6a00022;
  opacity: 0.95;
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
      <h1>تسجيل الدخول</h1>
      <p>مرحباً بك في نظام HotLine</p>
    </div>
    
    <form class="auth-form" id="loginForm" method="POST" action="{{ route('login.post') }}">
      @csrf
      
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul style="margin: 0; padding: 0; list-style: none;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      
      <div class="form-group">
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
      </div>
      
      <div class="form-group">
        <label for="password">كلمة المرور</label>
        <input type="password" id="password" name="password" required>
      </div>
      
      <div class="form-options">
        <label class="checkbox-label">
          <input type="checkbox" id="remember" name="remember">
          <span>تذكرني</span>
        </label>
        <a href="#" class="forgot-link">نسيت كلمة المرور؟</a>
      </div>
      
      <button type="submit" class="btn btn-primary btn-large">
        تسجيل الدخول
      </button>
      
      <div class="auth-divider">
        <span>أو</span>
      </div>
      
      <a href="{{ route('register') }}" class="btn btn-secondary btn-large">
        إنشاء حساب جديد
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

