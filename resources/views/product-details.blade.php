@extends('layouts.app')

@section('title', 'تفاصيل المنتج - Hot Line')

@section('content')
<section class="section">
  <div class="crumbs" id="breadcrumbs">
    <a href="{{ route('home') }}">الرئيسية</a> › 
    <a href="{{ route('products') }}">المنتجات</a> › 
    <span id="productName">تفاصيل المنتج</span>
  </div>

  <div class="product-details-layout">
    <!-- Product Image -->
    <div class="product-image-section">
      <div class="product-image-container">
        <img id="productImage" src="{{ asset('images/placeholder-category.svg') }}" alt="صورة المنتج" class="product-main-image">
      </div>
    </div>

    <!-- Product Info -->
    <div class="product-info-section">
      <h1 id="productTitle">اسم المنتج</h1>
      <div class="product-price" id="productPrice">0.00 ريال</div>
      <div class="product-stock" id="productStock">متوفر</div>
      
      <div class="product-description">
        <h3>وصف المنتج</h3>
        <p id="productDescription">وصف المنتج هنا...</p>
      </div>

      <div class="product-actions">
        <div class="quantity-selector">
          <label for="quantity">الكمية:</label>
          <div class="quantity-controls">
            <button class="quantity-btn" id="decreaseQty">-</button>
            <input type="number" id="quantity" value="1" min="1" class="quantity-input">
            <button class="quantity-btn" id="increaseQty">+</button>
          </div>
        </div>

        <div class="action-buttons">
          <button class="btn btn-primary btn-large" id="addToCartBtn">
            إضافة للسلة
          </button>
          <button class="btn btn-secondary" id="requestQuoteBtn">
            طلب عرض سعر
          </button>
        </div>
      </div>

      <div class="product-specs">
        <h3>مواصفات المنتج</h3>
        <div class="specs-grid" id="productSpecs">
          <!-- المواصفات ستُضاف عبر JavaScript -->
        </div>
      </div>
    </div>
  </div>

  <!-- Related Products -->
  <div class="related-products">
    <h2>منتجات مشابهة</h2>
    <div class="products-grid" id="relatedProducts">
      <!-- المنتجات المشابهة ستُضاف عبر JavaScript -->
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
    const signatures = ['🛍️', '📦', '🎁', '💎', '🎆', '✨', '💫'];
    const randomSignature = signatures[Math.floor(Math.random() * signatures.length)];
    this.textContent = randomSignature;
    this.style.animation = 'magic-burst 0.6s ease-in-out';
    
    setTimeout(() => {
      this.style.animation = 'signature-pulse 4s ease-in-out infinite';
    }, 600);
  });
</script>
@endpush

