@extends('layouts.app')

@section('title', 'الملف الشخصي - Hot Line')

@section('content')
<style>
.profile-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.profile-header {
  background: #f8f9fa;
  border-radius: 12px;
  padding: 30px;
  margin-bottom: 30px;
  text-align: center;
}

.profile-avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: #e9ecef;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 2rem;
  color: #6c757d;
}

.profile-info h2 {
  margin: 0 0 10px 0;
  color: #333;
}

.profile-info p {
  margin: 5px 0;
  color: #666;
}

.profile-form {
  background: #fff;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
}

.form-group input {
  width: 100%;
  padding: 12px;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 16px;
}

.form-group input:focus {
  outline: none;
  border-color: #ff9800;
  box-shadow: 0 0 0 2px rgba(255, 152, 0, 0.2);
}

.btn {
  padding: 12px 24px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-primary {
  background: #ff9800;
  color: white;
}

.btn-primary:hover {
  background: #e68900;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
}

.alert {
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 20px;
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
  border-top: 1px solid #eee;
  padding-top: 30px;
  margin-top: 30px;
}

.password-section h3 {
  margin-bottom: 20px;
  color: #333;
}
</style>

<div class="profile-container">
  <div class="profile-header">
    <div class="profile-avatar">
      <i class="fas fa-user"></i>
    </div>
    <div class="profile-info">
      <h2>{{ Auth::user()->name }}</h2>
      <p>{{ Auth::user()->email }}</p>
      <p>{{ Auth::user()->role === 'admin' ? 'مدير' : 'عميل' }}</p>
    </div>
  </div>

  <div class="profile-form">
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

    <form method="POST" action="{{ route('profile.update') }}">
      @csrf
      
      <div class="form-group">
        <label for="name">الاسم الكامل</label>
        <input type="text" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
      </div>

      <div class="form-group">
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
      </div>

      <div class="form-group">
        <label for="phone">رقم الهاتف</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}">
      </div>

      <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
    </form>

    <div class="password-section">
      <h3>تغيير كلمة المرور</h3>
      
      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        
        <div class="form-group">
          <label for="current_password">كلمة المرور الحالية</label>
          <input type="password" id="current_password" name="current_password">
        </div>

        <div class="form-group">
          <label for="password">كلمة المرور الجديدة</label>
          <input type="password" id="password" name="password" minlength="8">
        </div>

        <div class="form-group">
          <label for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
          <input type="password" id="password_confirmation" name="password_confirmation" minlength="8">
        </div>

        <button type="submit" class="btn btn-secondary">تغيير كلمة المرور</button>
      </form>
    </div>

    <div style="margin-top: 30px; text-align: center;">
      <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-secondary">تسجيل الخروج</button>
      </form>
    </div>
  </div>
</div>
@endsection