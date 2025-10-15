@extends('layouts.app')

@section('title', 'السلة - Hot Line')

@section('content')
<section class="section">
  <div class="crumbs">
    <a href="{{ route('home') }}">الرئيسية</a> › 
    <span>السلة</span>
  </div>
  
  <h3>سلة التسوق</h3>
  <p class="kicker">راجع منتجاتك قبل الشراء</p>

  <div class="cart-container">
    <div class="cart-items" id="cartItems">
      <!-- Cart items will be loaded here via JavaScript -->
      <div class="empty-cart">
        <p>سلة التسوق فارغة</p>
        <a href="{{ route('products') }}" class="btn">تسوق الآن</a>
      </div>
    </div>
    
    <div class="cart-summary" id="cartSummary">
      <h4>ملخص الطلب</h4>
      <div class="summary-row">
        <span>عدد المنتجات:</span>
        <span id="itemsCount">0</span>
      </div>
      <div class="summary-row">
        <span>المجموع الفرعي:</span>
        <span id="subtotal">0.00 د.أ</span>
      </div>
      <div class="summary-row total">
        <span>المجموع الكلي:</span>
        <span id="total">0.00 د.أ</span>
      </div>
      
      <button class="btn btn-primary btn-large" id="checkoutBtn" disabled>
        إتمام الشراء
      </button>
    </div>
  </div>
</section>
@endsection