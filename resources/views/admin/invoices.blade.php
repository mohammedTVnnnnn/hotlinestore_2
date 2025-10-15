@extends('layouts.app')

@section('title', 'إدارة الفواتير - HotLine')

@section('content')
<!-- Page Header -->
<div class="page-header">
  <h1>إدارة الفواتير</h1>
  <div class="header-actions">
    <button class="btn btn-secondary" id="exportBtn">تصدير</button>
    <button class="btn btn-primary" id="filterBtn">تصفية</button>
  </div>
</div>

<!-- Filters -->
<div class="filters-section" id="filtersSection" style="display: none;">
  <div class="filters-grid">
    <div class="filter-group">
      <label>البحث:</label>
      <input type="text" id="searchInput" placeholder="ابحث في الفواتير...">
    </div>
    
    <div class="filter-group">
      <label>الحالة:</label>
      <select id="statusFilter">
        <option value="">جميع الحالات</option>
        <option value="pending">معلق</option>
        <option value="processing">قيد المعالجة</option>
        <option value="shipped">تم الشحن</option>
        <option value="delivered">تم التسليم</option>
        <option value="cancelled">ملغي</option>
      </select>
    </div>
    
    <div class="filter-group">
      <label>من تاريخ:</label>
      <input type="date" id="dateFrom">
    </div>
    
    <div class="filter-group">
      <label>إلى تاريخ:</label>
      <input type="date" id="dateTo">
    </div>
    
    <div class="filter-group">
      <button class="btn btn-primary" id="applyFilters">تطبيق</button>
      <button class="btn btn-secondary" id="clearFilters">مسح</button>
    </div>
  </div>
</div>

<!-- Invoices Table -->
<div class="table-section">
  <div class="table-container">
    <table class="admin-table">
      <thead>
        <tr>
          <th>رقم الفاتورة</th>
          <th>العميل</th>
          <th>المبلغ</th>
          <th>الحالة</th>
          <th>تاريخ الإنشاء</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody id="invoicesTable">
        <!-- Invoices will be loaded here -->
      </tbody>
    </table>
  </div>
  
  <!-- Pagination -->
  <div class="pagination" id="pagination">
    <!-- Pagination will be loaded here -->
  </div>
</div>

<!-- Invoice Details Modal -->
<div class="modal" id="invoiceModal">
  <div class="modal-content large">
    <div class="modal-header">
      <h2>تفاصيل الفاتورة</h2>
      <button class="modal-close" id="closeModal">&times;</button>
    </div>
    
    <div class="invoice-details" id="invoiceDetails">
      <!-- Invoice details will be loaded here -->
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/invoices.js') }}"></script>
@endpush

