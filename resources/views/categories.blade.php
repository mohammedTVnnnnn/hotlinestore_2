@extends('layouts.app')

@section('title', 'التصنيفات - Hot Line')

@section('content')
<section class="section">
  <div class="crumbs"><a href="{{ route('home') }}">الرئيسية</a> › <span>التصنيفات</span></div>
  <h3>التصنيفات</h3>
  <p class="kicker">تصفح منتجاتنا حسب التصنيف</p>

  <div class="categories-layout">
    <!-- Categories Tree -->
    <div class="categories-tree" id="categoriesTree">
      <!-- شجرة التصنيفات ستُضاف عبر JavaScript -->
    </div>

    <!-- Category Products -->
    <div class="category-products" id="categoryProducts">
      <div class="category-header">
        <h2 id="selectedCategoryName">اختر تصنيفاً لعرض المنتجات</h2>
        <div class="category-filters" id="categoryFilters" style="display: none;">
          <select id="sortBy">
            <option value="name">ترتيب حسب الاسم</option>
            <option value="price_asc">السعر: من الأقل للأعلى</option>
            <option value="price_desc">السعر: من الأعلى للأقل</option>
            <option value="stock">المخزون</option>
          </select>
        </div>
      </div>
      
      <div class="products-grid" id="categoryProductsGrid">
        <!-- منتجات التصنيف ستُضاف عبر JavaScript -->
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
  // CTA
  document.getElementById('cta-call').addEventListener('click', ()=> alert('اتصال هاتفي: +995 591 03 51 12'));
  
  // البصمة الخاصة - تفاعل إبداعي
  document.querySelector('.creative-signature').addEventListener('click', function() {
    const signatures = ['📂', '📁', '🗂️', '📋', '🎯', '✨', '💫'];
    const randomSignature = signatures[Math.floor(Math.random() * signatures.length)];
    this.textContent = randomSignature;
    this.style.animation = 'magic-burst 0.6s ease-in-out';
    
    setTimeout(() => {
      this.style.animation = 'signature-pulse 4s ease-in-out infinite';
    }, 600);
  });
</script>
@endpush

