<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Hot Line - جملة الجملة في الأردن')</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;800;900&display=swap" rel="stylesheet">
  <link href="{{ asset('all-styles.css') }}" rel="stylesheet">
  @stack('styles')
</head>
<body>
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
        <a href="#">العروض</a>
        <a href="#">تواصل</a>
        @auth
          @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}">لوحة الأدمن</a>
            <a href="{{ route('admin.users') }}">إدارة المستخدمين</a>
            <a href="{{ route('admin.products') }}">إدارة المنتجات</a>
            <a href="{{ route('admin.categories') }}">إدارة الفئات</a>
            <a href="{{ route('admin.invoices') }}">إدارة الطلبات</a>
          @endif
          <a href="{{ route('user.profile') }}">البروفايل</a>
        @endauth
      </nav>

      <div class="nav-cta">
        <a href="{{ route('products') }}" class="btn">تسوق الآن</a>
        <a href="{{ Auth::check() ? route('user.cart') : route('login') }}" class="btn outline">السلة <span class="cart-count">0</span></a>
        <div class="user-actions">
          @guest
            <button class="btn btn-primary" id="loginBtn" onclick="window.location.href='{{ route('login') }}'">تسجيل الدخول</button>
            <button class="btn btn-secondary" id="registerBtn" onclick="window.location.href='{{ route('register') }}'">التسجيل</button>
          @else
            <div class="user-menu" id="userMenu">
              <span class="user-name" id="userName">{{ Auth::user()->name }}</span>
              @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="user-link">لوحة الأدمن</a>
                <a href="{{ route('admin.users') }}" class="user-link">إدارة المستخدمين</a>
                <a href="{{ route('admin.products') }}" class="user-link">إدارة المنتجات</a>
                <a href="{{ route('admin.categories') }}" class="user-link">إدارة الفئات</a>
                <a href="{{ route('admin.invoices') }}" class="user-link">إدارة الطلبات</a>
                <hr style="margin: 10px 0; border: 1px solid #eee;">
              @endif
              <a href="{{ route('user.dashboard') }}" class="user-link">لوحة التحكم</a>
              <a href="{{ route('user.profile') }}" class="user-link">الملف الشخصي</a>
              <a href="{{ route('user.invoices') }}" class="user-link">فواتيري</a>
              <a href="{{ route('user.cart') }}" class="user-link">السلة</a>
              <a href="{{ route('user.settings') }}" class="user-link">الإعدادات</a>
            </div>
          @endguest
        </div>
        <button class="btn outline" id="cta-call">اتصل بنا</button>
      </div>
    </div>
  </header>

  <main class="container">
    @yield('content')
  </main>

  <footer>
    <div class="container">
      <div class="foot">
        <div>
          <div style="display:flex;gap:12px;align-items:center">
            <div class="logo"><img src="{{ asset('logo_footer.svg') }}" alt="logo"></div>
            <div>
              <h4>Hot Line</h4>
              <small>جملة الجملة - الأردن</small>
            </div>
          </div>

          <p style="margin-top:12px;color:#ccc">نقدم أفضل عروض الجملة للتجار والأعمال. لبناء علاقة طويلة الأمد وخدمة ممتازة.</p>
        </div>

        <div>
          <h4>تابعنا</h4>
          <div class="social" style="margin-top:8px">
            <a href="#">فيسبوك</a>
            <a href="#">انستجرام</a>
            <a href="#">واتساب</a>
          </div>
        </div>
      </div>

      <div style="text-align:center;color:#999;margin-top:18px">© جميع الحقوق محفوظة 2025 Hot Line</div>
      
      <!-- بصمة المصمم في الفوتر -->
      <div class="footer-designer-credit">
        <a href="https://wa.me/201093108623" target="_blank" title="تواصل مع المصمم عبر الواتساب">
          Created by Mohamed Aborajab
        </a>
      </div>
    </div>
  </footer>

  <!-- البصمة الخاصة والعناصر الإبداعية -->
  <div class="creative-signature">🔥</div>
  <div class="floating-elements"></div>

  <script src="{{ asset('js/main.js') }}"></script>
  <script src="{{ asset('js/user-dashboard.js') }}"></script>
  <!-- <script src="{{ asset('js/api.js') }}"></script>
  <script src="{{ asset('js/auth.js') }}"></script> -->
  
  <script>
    // CTA
    document.getElementById('cta-call').addEventListener('click', ()=> alert('اتصال هاتفي: +995 591 03 51 12'));
    
    // البصمة الخاصة - تفاعل إبداعي
    document.querySelector('.creative-signature').addEventListener('click', function() {
      const signatures = ['🔥', '✨', '🚀', '💎', '🌟', '⭐', '💫'];
      const randomSignature = signatures[Math.floor(Math.random() * signatures.length)];
      this.textContent = randomSignature;
      
      // تأثير اهتزاز الشاشة
      document.body.style.animation = 'none';
      document.body.offsetHeight; // trigger reflow
      document.body.style.animation = 'shake 0.5s ease-in-out';
      
      setTimeout(() => {
        document.body.style.animation = '';
      }, 500);
    });

  </script>
  
  @stack('scripts')
</body>
</html>

