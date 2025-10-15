@extends('layouts.app')

@section('title', 'تفاصيل الفاتورة #' . $invoice->id . ' - Hot Line')

@section('content')
<style>
.invoice-details-container {
  max-width: 800px;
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
  font-size: 2.2rem;
  font-weight: 800;
}

.page-header p {
  margin: 0;
  font-size: 1.1rem;
  opacity: 0.9;
}

.invoice-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  margin-bottom: 30px;
}

.invoice-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 2px solid #e9ecef;
  flex-wrap: wrap;
  gap: 15px;
}

.invoice-info h2 {
  margin: 0 0 10px 0;
  color: #333;
  font-size: 1.5rem;
}

.invoice-info p {
  margin: 5px 0;
  color: #666;
}

.invoice-status {
  padding: 10px 20px;
  border-radius: 25px;
  font-size: 0.9rem;
  font-weight: 600;
  text-transform: uppercase;
}

.invoice-status.pending {
  background: #fff3cd;
  color: #856404;
}

.invoice-status.completed {
  background: #d4edda;
  color: #155724;
}

.invoice-status.cancelled {
  background: #f8d7da;
  color: #721c24;
}

.invoice-items {
  margin-bottom: 30px;
}

.items-header {
  background: #f8f9fa;
  padding: 15px;
  border-radius: 8px;
  margin-bottom: 15px;
  font-weight: 600;
  color: #333;
}

.item-row {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 15px;
  padding: 15px 0;
  border-bottom: 1px solid #eee;
  align-items: center;
}

.item-row:last-child {
  border-bottom: none;
}

.item-name {
  font-weight: 600;
  color: #333;
}

.item-quantity {
  color: #666;
  text-align: center;
}

.item-price {
  color: #666;
  text-align: center;
}

.item-total {
  font-weight: 600;
  color: #ff9800;
  text-align: center;
}

.invoice-summary {
  background: #f8f9fa;
  padding: 25px;
  border-radius: 8px;
  margin-bottom: 30px;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  border-bottom: 1px solid #dee2e6;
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

.invoice-actions {
  display: flex;
  gap: 15px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn {
  padding: 12px 25px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
  text-align: center;
}

.btn-primary {
  background: #ff9800;
  color: white;
}

.btn-primary:hover {
  background: #e68900;
  transform: translateY(-2px);
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
  transform: translateY(-2px);
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn-danger:hover {
  background: #c82333;
  transform: translateY(-2px);
}

.back-link {
  display: inline-flex;
  align-items: center;
  color: #ff9800;
  text-decoration: none;
  font-weight: 600;
  margin-bottom: 20px;
  transition: color 0.3s ease;
}

.back-link:hover {
  color: #e68900;
}

.back-link i {
  margin-right: 8px;
}

@media (max-width: 768px) {
  .item-row {
    grid-template-columns: 1fr;
    gap: 10px;
    text-align: center;
  }
  
  .invoice-header {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .invoice-actions {
    flex-direction: column;
  }
  
  .btn {
    width: 100%;
  }
}
</style>

<div class="invoice-details-container">
  <a href="{{ route('user.invoices') }}" class="back-link">
    <i class="fas fa-arrow-right"></i>
    العودة للفواتير
  </a>

  <div class="page-header">
    <h1>فاتورة #{{ $invoice->id }}</h1>
    <p>تفاصيل كاملة لطلبك</p>
  </div>

  <div class="invoice-card">
    <div class="invoice-header">
      <div class="invoice-info">
        <h2>طلب #{{ $invoice->id }}</h2>
        <p><strong>تاريخ الطلب:</strong> {{ $invoice->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>آخر تحديث:</strong> {{ $invoice->updated_at->format('Y-m-d H:i') }}</p>
        @if($invoice->shipping_address)
          <p><strong>عنوان التوصيل:</strong> {{ $invoice->shipping_address }}</p>
        @endif
      </div>
      <div class="invoice-status {{ $invoice->status }}">
        {{ $invoice->status === 'pending' ? 'معلق' : ($invoice->status === 'completed' ? 'مكتمل' : 'ملغي') }}
      </div>
    </div>

    <div class="invoice-items">
      <div class="items-header">
        <div class="item-row">
          <div>المنتج</div>
          <div style="text-align: center;">الكمية</div>
          <div style="text-align: center;">السعر</div>
          <div style="text-align: center;">المجموع</div>
        </div>
      </div>
      
      @foreach($invoice->items as $item)
        <div class="item-row">
          <div class="item-name">{{ $item->product->name }}</div>
          <div class="item-quantity">{{ $item->quantity }}</div>
          <div class="item-price">{{ number_format($item->price, 2) }} د.أ</div>
          <div class="item-total">{{ number_format($item->price * $item->quantity, 2) }} د.أ</div>
        </div>
      @endforeach
    </div>

    <div class="invoice-summary">
      <div class="summary-row">
        <span class="summary-label">عدد المنتجات:</span>
        <span class="summary-value">{{ $invoice->items->count() }}</span>
      </div>
      <div class="summary-row">
        <span class="summary-label">إجمالي الكمية:</span>
        <span class="summary-value">{{ $invoice->items->sum('quantity') }}</span>
      </div>
      @if($invoice->discount_amount > 0)
        <div class="summary-row">
          <span class="summary-label">الخصم:</span>
          <span class="summary-value" style="color: #28a745;">-{{ number_format($invoice->discount_amount, 2) }} د.أ</span>
        </div>
      @endif
      @if($invoice->shipping_cost > 0)
        <div class="summary-row">
          <span class="summary-label">تكلفة التوصيل:</span>
          <span class="summary-value">{{ number_format($invoice->shipping_cost, 2) }} د.أ</span>
        </div>
      @endif
      <div class="summary-row">
        <span class="summary-label">المجموع الكلي:</span>
        <span class="summary-value">{{ number_format($invoice->total, 2) }} د.أ</span>
      </div>
    </div>

    <div class="invoice-actions">
      @if($invoice->status === 'pending')
        <button class="btn btn-danger" onclick="cancelOrder({{ $invoice->id }})">إلغاء الطلب</button>
      @endif
      
      @if($invoice->status === 'completed')
        <button class="btn btn-secondary" onclick="downloadInvoice({{ $invoice->id }})">تحميل الفاتورة</button>
        <button class="btn btn-primary" onclick="reorder({{ $invoice->id }})">إعادة الطلب</button>
      @endif
      
      <a href="{{ route('user.invoices') }}" class="btn btn-secondary">العودة للفواتير</a>
    </div>
  </div>
</div>

<script>
function cancelOrder(invoiceId) {
  if (confirm('هل أنت متأكد من إلغاء هذا الطلب؟')) {
    // يمكن إضافة API call لإلغاء الطلب هنا
    alert('سيتم إضافة وظيفة إلغاء الطلب قريباً');
  }
}

function downloadInvoice(invoiceId) {
  // يمكن إضافة وظيفة تحميل الفاتورة هنا
  alert('سيتم إضافة وظيفة تحميل الفاتورة قريباً');
}

function reorder(invoiceId) {
  if (confirm('هل تريد إضافة جميع منتجات هذا الطلب إلى السلة؟')) {
    // يمكن إضافة API call لإعادة الطلب هنا
    alert('سيتم إضافة وظيفة إعادة الطلب قريباً');
  }
}

// تحديث عداد السلة
document.addEventListener('DOMContentLoaded', function() {
  // يمكن إضافة كود لتحديث عداد السلة هنا
});
</script>
@endsection
