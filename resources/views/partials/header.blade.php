<header>
  <div class="container nav">
    <div class="brand">
      <div class="logo">
        <img src="{{ asset('logo_header.svg') }}" alt="Hot Line">
      </div>
      <div>
        <h1>Hot Line</h1>
        <small>جملة الجملة - الأردن</small>
      </div>
    </div>

    <nav class="nav-menu" aria-label="قائمة">
      <a href="{{ route('home') }}">الرئيسية</a>
      <a href="{{ route('products') }}">منتجاتنا</a>
      <a href="{{ route('categories') }}">التصنيفات</a>
    </nav>

    <div class="nav-cta">
      <a href="{{ route('products') }}" class="btn">تسوق الآن</a>
      <a href="{{ Auth::check() ? route('user.cart') : route('login') }}" class="btn outline">السلة <span class="cart-count">0</span></a>
      <div class="user-actions">
        <button class="btn btn-primary" id="loginBtn" style="display: none;">تسجيل الدخول</button>
        <button class="btn btn-secondary" id="registerBtn" style="display: none;">التسجيل</button>
        <div class="user-menu" id="userMenu" style="display: none;">
          <span class="user-name" id="userName"></span>
          <a href="{{ route('profile') }}" class="user-link">الملف الشخصي</a>
          <a href="#" class="user-link">فواتيري</a>
          <button class="btn btn-danger" id="logoutBtn">تسجيل الخروج</button>
        </div>
      </div>
      <button class="btn outline" id="cta-call">اتصل بنا</button>
    </div>
  </div>
</header>

