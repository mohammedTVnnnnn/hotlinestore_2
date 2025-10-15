@extends('layouts.app')

@section('title', 'إتمام الشراء - HotLine')

@section('content')
<div class="checkout-container">
  <div class="checkout-header">
    <h1>إتمام الشراء</h1>
    <div class="checkout-steps">
      <div class="step active">
        <span class="step-number">1</span>
        <span class="step-title">مراجعة الطلب</span>
      </div>
      <div class="step">
        <span class="step-number">2</span>
        <span class="step-title">معلومات الدفع</span>
      </div>
      <div class="step">
        <span class="step-number">3</span>
        <span class="step-title">تأكيد الطلب</span>
      </div>
    </div>
  </div>

  <div class="checkout-content">
    <div class="checkout-form">
      <div class="form-section">
        <h3>معلومات الاتصال</h3>
        <div class="form-group">
          <label for="fullName">الاسم الكامل</label>
          <input type="text" id="fullName" name="fullName" required>
        </div>
        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
          <label for="phone">رقم الهاتف</label>
          <input type="tel" id="phone" name="phone" required>
        </div>
      </div>

      <div class="form-section">
        <h3>عنوان التوصيل</h3>
        <div class="form-group">
          <label for="address">العنوان</label>
          <textarea id="address" name="address" rows="3" required></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="city">المدينة</label>
            <input type="text" id="city" name="city" required>
          </div>
          <div class="form-group">
            <label for="postalCode">الرمز البريدي</label>
            <input type="text" id="postalCode" name="postalCode">
          </div>
        </div>
      </div>

      <div class="form-section">
        <h3>طريقة الدفع</h3>
        <div class="payment-methods">
          <div class="payment-option">
            <input type="radio" id="cashOnDelivery" name="paymentMethod" value="cash" checked>
            <label for="cashOnDelivery">
              <span class="payment-icon">💵</span>
              <span>الدفع عند الاستلام</span>
            </label>
          </div>
          <div class="payment-option">
            <input type="radio" id="bankTransfer" name="paymentMethod" value="bank">
            <label for="bankTransfer">
              <span class="payment-icon">🏦</span>
              <span>تحويل بنكي</span>
            </label>
          </div>
        </div>
      </div>

      <div class="form-section">
        <h3>ملاحظات إضافية</h3>
        <div class="form-group">
          <label for="notes">ملاحظات (اختياري)</label>
          <textarea id="notes" name="notes" rows="3" placeholder="أي ملاحظات خاصة بالطلب..."></textarea>
        </div>
      </div>

      <div class="checkout-actions">
        <a href="{{ Auth::check() ? route('user.cart') : route('login') }}" class="btn btn-outline">العودة للسلة</a>
        <button class="btn btn-primary" id="placeOrderBtn">تأكيد الطلب</button>
      </div>
    </div>

    <div class="order-summary">
      <h3>ملخص الطلب</h3>
      <div class="order-items" id="orderItems">
        <!-- سيتم تحميل عناصر الطلب هنا -->
      </div>
      
      <div class="order-totals">
        <div class="total-row">
          <span>المجموع الفرعي:</span>
          <span id="subtotal">0.00 ر.س</span>
        </div>
        <div class="total-row">
          <span>رسوم التوصيل:</span>
          <span id="shipping">0.00 ر.س</span>
        </div>
        <div class="total-row total">
          <span>المجموع الكلي:</span>
          <span id="total">0.00 ر.س</span>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  loadOrderSummary();
  setupFormValidation();
});

function loadOrderSummary() {
  // تحميل ملخص الطلب من السلة
  fetch('/api/cart')
    .then(response => response.json())
    .then(data => {
      if (data && data.items) {
        displayOrderItems(data.items);
        updateOrderTotals(data);
      }
    })
    .catch(error => console.error('Error loading order summary:', error));
}

function displayOrderItems(items) {
  const orderItemsContainer = document.getElementById('orderItems');
  orderItemsContainer.innerHTML = '';

  items.forEach(item => {
    const itemElement = document.createElement('div');
    itemElement.className = 'order-item';
    itemElement.innerHTML = `
      <div class="item-info">
        <h4>${item.product.name}</h4>
        <p>الكمية: ${item.quantity}</p>
      </div>
      <div class="item-price">
        ${(item.product.price * item.quantity).toFixed(2)} ر.س
      </div>
    `;
    orderItemsContainer.appendChild(itemElement);
  });
}

function updateOrderTotals(cartData) {
  const subtotal = cartData.total || 0;
  const shipping = 0; // مجاني
  const total = subtotal + shipping;

  document.getElementById('subtotal').textContent = `${subtotal.toFixed(2)} ر.س`;
  document.getElementById('shipping').textContent = `${shipping.toFixed(2)} ر.س`;
  document.getElementById('total').textContent = `${total.toFixed(2)} ر.س`;
}

function setupFormValidation() {
  const form = document.querySelector('.checkout-form');
  const placeOrderBtn = document.getElementById('placeOrderBtn');

  placeOrderBtn.addEventListener('click', function() {
    if (validateForm()) {
      placeOrder();
    }
  });
}

function validateForm() {
  const requiredFields = ['fullName', 'email', 'phone', 'address', 'city'];
  let isValid = true;

  requiredFields.forEach(fieldName => {
    const field = document.getElementById(fieldName);
    if (!field.value.trim()) {
      field.classList.add('error');
      isValid = false;
    } else {
      field.classList.remove('error');
    }
  });

  return isValid;
}

function placeOrder() {
  const formData = {
    fullName: document.getElementById('fullName').value,
    email: document.getElementById('email').value,
    phone: document.getElementById('phone').value,
    address: document.getElementById('address').value,
    city: document.getElementById('city').value,
    postalCode: document.getElementById('postalCode').value,
    paymentMethod: document.querySelector('input[name="paymentMethod"]:checked').value,
    notes: document.getElementById('notes').value
  };

  fetch('/api/checkout', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify(formData)
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('تم تأكيد طلبك بنجاح!');
      window.location.href = '/';
    } else {
      alert('حدث خطأ في تأكيد الطلب. يرجى المحاولة مرة أخرى.');
    }
  })
  .catch(error => {
    console.error('Error placing order:', error);
    alert('حدث خطأ في تأكيد الطلب. يرجى المحاولة مرة أخرى.');
  });
}
</script>
@endpush
@endsection


