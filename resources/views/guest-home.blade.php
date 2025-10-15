@extends('layouts.app')

@section('title', 'Hot Line - جملة الجملة في الأردن')

@section('content')
<style>
.hero-section {
  background: linear-gradient(135deg, #ff9800, #f57c00);
  color: white;
  padding: 80px 0;
  text-align: center;
  border-radius: 20px;
  margin-bottom: 50px;
}

.hero-section h1 {
  font-size: 3.5rem;
  font-weight: 900;
  margin-bottom: 20px;
  text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-section p {
  font-size: 1.3rem;
  margin-bottom: 30px;
  opacity: 0.9;
}

.hero-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn-hero {
  padding: 15px 30px;
  border: none;
  border-radius: 50px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
}

.btn-hero-primary {
  background: white;
  color: #ff9800;
}

.btn-hero-primary:hover {
  background: #f8f9fa;
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.btn-hero-secondary {
  background: transparent;
  color: white;
  border: 2px solid white;
}

.btn-hero-secondary:hover {
  background: white;
  color: #ff9800;
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 30px;
  margin: 50px 0;
}

.feature-card {
  background: white;
  padding: 40px 30px;
  border-radius: 15px;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.feature-card:hover {
  transform: translateY(-10px);
}

.feature-icon {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, #ff9800, #f57c00);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 2rem;
  color: white;
}

.feature-card h3 {
  color: #333;
  margin-bottom: 15px;
  font-size: 1.5rem;
  font-weight: 700;
}

.feature-card p {
  color: #666;
  line-height: 1.6;
}

.categories-preview {
  margin: 50px 0;
}

.section-title {
  text-align: center;
  margin-bottom: 40px;
}

.section-title h2 {
  font-size: 2.5rem;
  font-weight: 800;
  color: #333;
  margin-bottom: 10px;
}

.section-title p {
  font-size: 1.1rem;
  color: #666;
}

.categories-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
  margin-bottom: 40px;
}

.category-card {
  background: white;
  border-radius: 15px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  cursor: pointer;
}

.category-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.category-image {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: #f8f9fa;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 2.5rem;
  color: #ff9800;
}

.category-card h3 {
  color: #333;
  margin-bottom: 10px;
  font-size: 1.3rem;
  font-weight: 600;
}

.category-card p {
  color: #666;
  font-size: 0.9rem;
}

.cta-section {
  background: linear-gradient(135deg, #333, #555);
  color: white;
  padding: 60px 40px;
  border-radius: 20px;
  text-align: center;
  margin: 50px 0;
}

.cta-section h2 {
  font-size: 2.5rem;
  font-weight: 800;
  margin-bottom: 20px;
}

.cta-section p {
  font-size: 1.2rem;
  margin-bottom: 30px;
  opacity: 0.9;
}

.stats-section {
  background: #f8f9fa;
  padding: 50px 0;
  border-radius: 20px;
  margin: 50px 0;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 30px;
  text-align: center;
}

.stat-item {
  padding: 20px;
}

.stat-number {
  font-size: 3rem;
  font-weight: 900;
  color: #ff9800;
  margin-bottom: 10px;
}

.stat-label {
  font-size: 1.1rem;
  color: #666;
  font-weight: 600;
}

@media (max-width: 768px) {
  .hero-section h1 {
    font-size: 2.5rem;
  }
  
  .hero-buttons {
    flex-direction: column;
    align-items: center;
  }
  
  .btn-hero {
    width: 100%;
    max-width: 300px;
  }
  
  .section-title h2 {
    font-size: 2rem;
  }
}
</style>

<div class="hero-section">
  <h1>مرحباً بك في Hot Line 🔥</h1>
  <p>أفضل عروض الجملة في الأردن - جودة عالية وأسعار منافسة</p>
  <div class="hero-buttons">
    <a href="{{ route('products') }}" class="btn-hero btn-hero-primary">تسوق الآن</a>
    <a href="{{ route('register') }}" class="btn-hero btn-hero-secondary">انضم إلينا</a>
  </div>
</div>

<!-- المميزات -->
<div class="features-grid">
  <div class="feature-card">
    <div class="feature-icon">
      <i class="fas fa-truck"></i>
    </div>
    <h3>توصيل سريع</h3>
    <p>نوصل طلباتك في جميع أنحاء الأردن بأسرع وقت ممكن</p>
  </div>
  
  <div class="feature-card">
    <div class="feature-icon">
      <i class="fas fa-shield-alt"></i>
    </div>
    <h3>جودة مضمونة</h3>
    <p>جميع منتجاتنا مختارة بعناية لضمان أعلى مستويات الجودة</p>
  </div>
  
  <div class="feature-card">
    <div class="feature-icon">
      <i class="fas fa-percentage"></i>
    </div>
    <h3>أسعار منافسة</h3>
    <p>أفضل الأسعار في السوق مع عروض وخصومات حصرية</p>
  </div>
  
  <div class="feature-card">
    <div class="feature-icon">
      <i class="fas fa-headset"></i>
    </div>
    <h3>دعم فني 24/7</h3>
    <p>فريق دعم متاح على مدار الساعة لمساعدتك في أي وقت</p>
  </div>
</div>

<!-- إحصائيات -->
<div class="stats-section">
  <div class="stats-grid">
    <div class="stat-item">
      <div class="stat-number">500+</div>
      <div class="stat-label">منتج متاح</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">1000+</div>
      <div class="stat-label">عميل راضي</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">50+</div>
      <div class="stat-label">فئة منتج</div>
    </div>
    <div class="stat-item">
      <div class="stat-number">24/7</div>
      <div class="stat-label">دعم فني</div>
    </div>
  </div>
</div>

<!-- معاينة الفئات -->
@if($categories->count() > 0)
<div class="categories-preview">
  <div class="section-title">
    <h2>فئات المنتجات</h2>
    <p>اكتشف مجموعتنا المتنوعة من المنتجات</p>
  </div>
  
  <div class="categories-grid">
    @foreach($categories as $category)
      <div class="category-card" onclick="window.location.href='{{ route('category', $category->slug) }}'">
        <div class="category-image">
          <i class="fas fa-box"></i>
        </div>
        <h3>{{ $category->name }}</h3>
        <p>{{ $category->description ?? 'اكتشف منتجات هذه الفئة' }}</p>
      </div>
    @endforeach
  </div>
  
  <div style="text-align: center;">
    <a href="{{ route('categories') }}" class="btn-hero btn-hero-primary">عرض جميع الفئات</a>
  </div>
</div>
@endif

@auth
<!-- قسم المستخدمين المسجلين -->
<div class="user-welcome-section" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 60px 40px; border-radius: 20px; text-align: center; margin: 50px 0;">
  <h2 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">مرحباً، {{ Auth::user()->name }}! 👋</h2>
  <p style="font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9;">نحن سعداء لرؤيتك مرة أخرى. إليك روابط سريعة لحسابك</p>
  <div class="hero-buttons">
    <a href="{{ route('user.dashboard') }}" class="btn-hero btn-hero-primary">لوحة التحكم</a>
    <a href="{{ route('user.profile') }}" class="btn-hero btn-hero-secondary">الملف الشخصي</a>
    <a href="{{ route('user.cart') }}" class="btn-hero btn-hero-secondary">السلة</a>
    <a href="{{ route('user.invoices') }}" class="btn-hero btn-hero-secondary">فواتيري</a>
  </div>
  
  <!-- زر تسجيل الخروج -->
  <div style="margin-top: 20px;">
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
      @csrf
      <button type="submit" class="btn-hero" style="background: #dc3545; color: white; border: 2px solid #dc3545;" onclick="return confirm('هل أنت متأكد من تسجيل الخروج؟')">
        تسجيل الخروج
      </button>
    </form>
  </div>
  
</div>
@else
<!-- دعوة للعمل - للزوار فقط -->
<div class="cta-section">
  <h2>ابدأ رحلتك معنا اليوم</h2>
  <p>انضم إلى آلاف العملاء الراضين واحصل على أفضل عروض الجملة</p>
  <div class="hero-buttons">
    <a href="{{ route('register') }}" class="btn-hero btn-hero-primary">إنشاء حساب مجاني</a>
    <a href="{{ route('login') }}" class="btn-hero btn-hero-secondary">تسجيل الدخول</a>
  </div>
</div>
@endauth

<script>
// تأثيرات تفاعلية
document.addEventListener('DOMContentLoaded', function() {
  // تأثير الظهور التدريجي للبطاقات
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);
  
  // تطبيق التأثير على البطاقات
  document.querySelectorAll('.feature-card, .category-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(card);
  });
  
  // تأثير العداد المتحرك
  const statNumbers = document.querySelectorAll('.stat-number');
  statNumbers.forEach(stat => {
    const target = parseInt(stat.textContent.replace(/\D/g, ''));
    const suffix = stat.textContent.replace(/\d/g, '');
    let current = 0;
    const increment = target / 50;
    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      stat.textContent = Math.floor(current) + suffix;
    }, 30);
  });
});
</script>
@endsection
