@extends('layouts.app')

@section('title', 'السلة - Hot Line')

@section('content')
<style>
.cart-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.page-header {
  background: linear-gradient(135deg, #ff9800, #f57c00);
  color: white;
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 30px;
  text-align: center;
}

.page-header h1 {
  margin: 0 0 10px 0;
  font-size: 2.5rem;
  font-weight: 800;
}

.page-header p {
  margin: 0;
  font-size: 1.1rem;
  opacity: 0.9;
}

.cart-content {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 30px;
  margin-bottom: 30px;
}

.cart-items {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.cart-item {
  display: grid;
  grid-template-columns: 100px 1fr auto auto;
  gap: 20px;
  padding: 20px 0;
  border-bottom: 1px solid #eee;
  align-items: center;
}

.cart-item:last-child {
  border-bottom: none;
}

.item-image {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 8px;
  background: #f8f9fa;
}

.item-details h4 {
  margin: 0 0 10px 0;
  color: #333;
  font-size: 1.1rem;
  font-weight: 600;
}

.item-details p {
  margin: 5px 0;
  color: #666;
  font-size: 0.9rem;
}

.item-price {
  font-size: 1.2rem;
  font-weight: 800;
  color: #ff9800;
  text-align: center;
}

.quantity-controls {
  display: flex;
  align-items: center;
  gap: 10px;
}

.quantity-btn {
  width: 35px;
  height: 35px;
  border: 2px solid #e9ecef;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 600;
  color: #666;
}

.quantity-btn:hover {
  border-color: #ff9800;
  color: #ff9800;
}

.quantity-input {
  width: 60px;
  text-align: center;
  padding: 8px;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  font-weight: 600;
}

.quantity-input:focus {
  outline: none;
  border-color: #ff9800;
}

.remove-btn {
  background: #dc3545;
  color: white;
  border: none;
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.8rem;
  transition: all 0.3s ease;
}

.remove-btn:hover {
  background: #c82333;
  transform: translateY(-1px);
}

.cart-summary {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  height: fit-content;
  position: sticky;
  top: 20px;
}

.summary-title {
  font-size: 1.3rem;
  font-weight: 800;
  color: #333;
  margin-bottom: 20px;
  padding-bottom: 15px;
  border-bottom: 2px solid #e9ecef;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #eee;
}

.summary-row:last-child {
  border-bottom: none;
  font-weight: 800;
  font-size: 1.2rem;
  color: #333;
  border-top: 2px solid #ff9800;
  padding-top: 15px;
  margin-top: 10px;
}

.summary-label {
  color: #666;
}

.summary-value {
  font-weight: 600;
  color: #333;
}

.checkout-btn {
  width: 100%;
  padding: 15px;
  background: #ff9800;
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 20px;
}

.checkout-btn:hover {
  background: #e68900;
  transform: translateY(-2px);
}

.checkout-btn:disabled {
  background: #ccc;
  cursor: not-allowed;
  transform: none;
}

.cart-actions {
  display: flex;
  gap: 15px;
  margin-top: 20px;
  flex-wrap: wrap;
}

.action-btn {
  padding: 10px 20px;
  border: 2px solid #ff9800;
  background: white;
  color: #ff9800;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
  cursor: pointer;
  font-size: 14px;
}

.action-btn:hover {
  background: #ff9800;
  color: white;
  transform: translateY(-1px);
}

.empty-cart {
  text-align: center;
  padding: 60px 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.empty-cart i {
  font-size: 4rem;
  color: #ddd;
  margin-bottom: 20px;
}

.empty-cart h3 {
  color: #666;
  margin-bottom: 10px;
}

.empty-cart p {
  color: #999;
  margin-bottom: 30px;
}

@media (max-width: 768px) {
  .cart-content {
    grid-template-columns: 1fr;
  }
  
  .cart-item {
    grid-template-columns: 80px 1fr;
    gap: 15px;
  }
  
  .item-image {
    width: 80px;
    height: 80px;
  }
  
  .quantity-controls {
    grid-column: 1 / -1;
    justify-content: center;
    margin-top: 10px;
  }
  
  .cart-actions {
    flex-direction: column;
  }
  
  .action-btn {
    text-align: center;
  }
}
</style>

<div class="cart-container">
  <div class="page-header">
    <h1>سلة التسوق 🛒</h1>
    <p>راجع مشترياتك قبل الدفع</p>
  </div>

  @if($cart_items->count() > 0)
    <div class="cart-content">
      <!-- عناصر السلة -->
      <div class="cart-items">
        @foreach($cart_items as $item)
          <div class="cart-item" data-item-id="{{ $item->id }}">
            <img src="{{ $item->product->image ? asset('storage/' . $item->product->image) : asset('images/placeholder-category.svg') }}" 
                 alt="{{ $item->product->name }}" class="item-image">
            
            <div class="item-details">
              <h4>{{ $item->product->name }}</h4>
              <p>{{ $item->product->description ?? 'لا يوجد وصف' }}</p>
              <p style="color: #ff9800; font-weight: 600;">{{ number_format($item->price, 2) }} د.أ للوحدة</p>
            </div>
            
            <div class="item-price" id="item-total-{{ $item->id }}">
              {{ number_format($item->price * $item->quantity, 2) }} د.أ
            </div>
            
            <div class="quantity-controls">
              <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})">-</button>
              <input type="number" class="quantity-input" value="{{ $item->quantity }}" 
                     min="1" max="99" onchange="updateQuantity({{ $item->id }}, this.value)">
              <button class="quantity-btn" onclick="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})">+</button>
              <button class="remove-btn" onclick="removeItem({{ $item->id }})">حذف</button>
            </div>
          </div>
        @endforeach
      </div>

      <!-- ملخص السلة -->
      <div class="cart-summary">
        <h3 class="summary-title">ملخص الطلب</h3>
        
        <div class="summary-row">
          <span class="summary-label">عدد المنتجات:</span>
          <span class="summary-value" id="items-count">{{ $cart_items->count() }}</span>
        </div>
        
        <div class="summary-row">
          <span class="summary-label">إجمالي الكمية:</span>
          <span class="summary-value" id="total-quantity">{{ $cart_items->sum('quantity') }}</span>
        </div>
        
        <div class="summary-row">
          <span class="summary-label">المجموع الفرعي:</span>
          <span class="summary-value" id="subtotal">{{ number_format($total, 2) }} د.أ</span>
        </div>
        
        <div class="summary-row">
          <span class="summary-label">تكلفة التوصيل:</span>
          <span class="summary-value">مجاناً</span>
        </div>
        
        <div class="summary-row">
          <span class="summary-label">المجموع الكلي:</span>
          <span class="summary-value" id="grand-total">{{ number_format($total, 2) }} د.أ</span>
        </div>
        
        <button class="checkout-btn" onclick="proceedToCheckout()">
          المتابعة للدفع
        </button>
        
        <div class="cart-actions">
          <button class="action-btn" onclick="clearCart()">مسح السلة</button>
          <a href="{{ route('products') }}" class="action-btn">متابعة التسوق</a>
        </div>
      </div>
    </div>
  @else
    <div class="empty-cart">
      <i class="fas fa-shopping-cart"></i>
      <h3>سلة التسوق فارغة</h3>
      <p>لم تقم بإضافة أي منتجات للسلة بعد. ابدأ التسوق الآن!</p>
      <a href="{{ route('products') }}" class="btn btn-primary">تسوق الآن</a>
    </div>
  @endif
</div>

<script>
function updateQuantity(itemId, newQuantity) {
  if (newQuantity < 1) {
    removeItem(itemId);
    return;
  }
  
  fetch(`/user/cart/update/${itemId}`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({
      quantity: parseInt(newQuantity)
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // تحديث الكمية في الواجهة
      const quantityInput = document.querySelector(`input[onchange*="${itemId}"]`);
      quantityInput.value = newQuantity;
      
      // تحديث السعر الإجمالي للعنصر
      const itemTotal = document.getElementById(`item-total-${itemId}`);
      const unitPrice = parseFloat(itemTotal.textContent.replace(/[^\d.]/g, '')) / parseInt(quantityInput.value);
      itemTotal.textContent = (unitPrice * newQuantity).toFixed(2) + ' د.أ';
      
      // تحديث الإحصائيات
      updateCartSummary();
    } else {
      alert('حدث خطأ في تحديث الكمية: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('حدث خطأ في تحديث الكمية');
  });
}

function removeItem(itemId) {
  if (confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟')) {
    fetch(`/user/cart/remove/${itemId}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // إزالة العنصر من الواجهة
        const cartItem = document.querySelector(`[data-item-id="${itemId}"]`);
        cartItem.remove();
        
        // تحديث الإحصائيات
        updateCartSummary();
        
        // التحقق من وجود عناصر في السلة
        const remainingItems = document.querySelectorAll('.cart-item');
        if (remainingItems.length === 0) {
          location.reload();
        }
      } else {
        alert('حدث خطأ في حذف المنتج: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('حدث خطأ في حذف المنتج');
    });
  }
}

function clearCart() {
  if (confirm('هل أنت متأكد من مسح السلة بالكامل؟')) {
    fetch('/user/cart/clear', {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('حدث خطأ في مسح السلة: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('حدث خطأ في مسح السلة');
    });
  }
}

function updateCartSummary() {
  // حساب الإحصائيات الجديدة
  const items = document.querySelectorAll('.cart-item');
  let totalQuantity = 0;
  let subtotal = 0;
  
  items.forEach(item => {
    const quantity = parseInt(item.querySelector('.quantity-input').value);
    const price = parseFloat(item.querySelector('.item-price').textContent.replace(/[^\d.]/g, ''));
    
    totalQuantity += quantity;
    subtotal += price;
  });
  
  // تحديث الإحصائيات في الواجهة
  document.getElementById('items-count').textContent = items.length;
  document.getElementById('total-quantity').textContent = totalQuantity;
  document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' د.أ';
  document.getElementById('grand-total').textContent = subtotal.toFixed(2) + ' د.أ';
  
  // تحديث عداد السلة في الهيدر
  const cartCountElement = document.querySelector('.cart-count');
  if (cartCountElement) {
    cartCountElement.textContent = totalQuantity;
  }
}

function proceedToCheckout() {
  window.location.href = '/checkout';
}

// تحديث عداد السلة عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
  const totalQuantity = {{ $cart_items->sum('quantity') }};
  const cartCountElement = document.querySelector('.cart-count');
  if (cartCountElement) {
    cartCountElement.textContent = totalQuantity;
  }
});
</script>
@endsection

