@extends('layouts.app')

@section('title', 'Hot Line - جملة الجملة في الأردن')

@section('content')
<!-- الصفحة الرئيسية - هيرو محسن -->
<section class="hero-new">
  <div class="hero-background">
    <div class="hero-pattern"></div>
    <div class="hero-glow"></div>
  </div>
  
  <div class="hero-content">
    <div class="hero-main">
      <div class="hero-text">
        <div class="hero-badge-floating">العرض الأقوى</div>
        <h1 class="hero-title">
          <span class="title-highlight">Hot Line</span>
          <span class="title-main">جملة الجملة الأولى في الأردن</span>
        </h1>
        
        <p class="hero-description">
          أكبر تشكيلة منتجات بأسعار تنافسية لا تُقاوم<br>
          خدمة تجار محترفة مع ضمان الجودة والسرعة
        </p>

        <div class="hero-stats">
          <div class="stat-item">
            <div class="stat-number">500+</div>
            <div class="stat-label">منتج متنوع</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">خدمة مستمرة</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">1000+</div>
            <div class="stat-label">عميل راضي</div>
          </div>
        </div>

        <div class="hero-actions">
          <a href="{{ route('products') }}" class="btn-hero primary interactive" data-async>
            <span>استكشف المنتجات</span>
          </a>
          <a href="#" class="btn-hero secondary interactive pulse">
            <span>طلب عرض خاص</span>
          </a>
        </div>

        <div class="hero-trust">
          <div class="trust-badges">
            <span class="trust-badge">أسعار الجملة</span>
            <span class="trust-badge">توصيل مجاني</span>
            <span class="trust-badge">خصومات حصرية</span>
          </div>
        </div>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-card-modern">
        <div class="card-header">
          <div class="card-badge">⭐ الأكثر مبيعاً</div>
        </div>
        <div class="card-content">
          <h3>باقة التاجر المميز</h3>
          <div class="price-display">
            <span class="old-price">100 دينار</span>
            <span class="new-price">75 دينار</span>
            <span class="discount">خصم 25%</span>
          </div>
          <ul class="package-features">
            <li>تشكيلة مختارة من 50+ منتج</li>
            <li>توصيل مجاني لكامل الأردن</li>
            <li>ضمان الجودة والطزاجة</li>
            <li>إمكانية الاستبدال</li>
          </ul>
          <div class="card-action">
            <button class="btn-modern interactive" onclick="window.location.href='#'" data-async>
              اطلب الآن
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- قسم المنتجات -->
<section class="section">
  <h3 class="kicker">أقسامنا</h3>
  <h2 style="margin:8px 0 18px">تصفح منتجاتنا بسهولة</h2>
  
  <div class="grid categories" style="margin-top:24px">
    @foreach($categories as $category)
    <div class="cat">
      <div class="thumb">
        <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('images/placeholder-category.svg') }}" alt="{{ $category->name }}">
      </div>
      <a href="{{ route('category', $category->slug) }}">{{ $category->name }} <span>›</span></a>
    </div>
    @endforeach
  </div>

  <div style="text-align:center;margin-top:32px">
    <a href="{{ route('products') }}" class="btn outline interactive">عرض جميع الأقسام</a>
  </div>
</section>

<!-- قسم العروض المميزة -->
<section class="section">
  <h3 class="kicker">عروض حصرية</h3>
  <h2 style="margin:8px 0 18px">أفضل العروض للتجار</h2>
  
  <div class="grid offers" style="margin-top:24px">
    <div class="card">
      <div class="off">-30%</div>
      <img src="{{ asset('images/placeholder-category.svg') }}" alt="خصومات على أشباس" style="border-radius:12px; width:100%; height:200px; object-fit:cover;">
      <h4 style="margin-top:12px">خصومات على أشباس بيع 5 قروش</h4>
      <p class="muted">اشتري كميات كبيرة واستفد بالأسعار الخاصة</p>
      <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
        <a href="#" class="btn interactive" data-async>اطلب عرض</a>
        <a href="{{ route('category', 'asbas-5') }}" class="btn outline interactive">عرض المنتجات</a>
      </div>
    </div>

    <div class="card">
      <div class="off">أوفر</div>
      <img src="{{ asset('images/placeholder-category.svg') }}" alt="عروض الشوكولاته" style="border-radius:12px; width:100%; height:200px; object-fit:cover;">
      <h4 style="margin-top:12px">عروض الشوكولاته</h4>
      <p class="muted">تخفيضات على المشتريات بالجملة</p>
      <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
        <a href="#" class="btn interactive" data-async>اطلب عرض</a>
        <a href="{{ route('category', 'chocolate') }}" class="btn outline interactive">عرض المنتجات</a>
      </div>
    </div>

    <div class="card">
      <div class="off">موسمي</div>
      <img src="{{ asset('images/placeholder-category.svg') }}" alt="تخفيضات على العصائر" style="border-radius:12px; width:100%; height:200px; object-fit:cover;">
      <h4 style="margin-top:12px">تخفيضات على العصائر</h4>
      <p class="muted">عروض لفترة الصيف - الكميات محدودة</p>
      <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap">
        <a href="#" class="btn interactive" data-async>اطلب عرض</a>
        <a href="{{ route('category', 'juice-10') }}" class="btn outline interactive">عرض المنتجات</a>
      </div>
    </div>
  </div>

  <div style="text-align:center;margin-top:32px">
    <a href="#" class="btn interactive" data-async>عرض جميع العروض</a>
  </div>
</section>
@endsection

