@extends('layouts.app')

@section('title', 'فواتيري - Hot Line')

@section('content')
<section class="section">
  <div class="crumbs">
    <a href="{{ route('home') }}">الرئيسية</a> › 
    <span>فواتيري</span>
  </div>
  
  <h3>فواتيري</h3>
  <p class="kicker">تتبع طلباتك وفواتيرك</p>

  <div class="invoices-container">
    <div class="invoices-filters">
      <select id="statusFilter">
        <option value="">جميع الفواتير</option>
        <option value="pending">في الانتظار</option>
        <option value="processing">قيد المعالجة</option>
        <option value="shipped">تم الشحن</option>
        <option value="delivered">تم التسليم</option>
        <option value="cancelled">ملغاة</option>
      </select>
    </div>
    
    <div class="invoices-list" id="invoicesList">
      <!-- Invoices will be loaded here via JavaScript -->
      <div class="empty-invoices">
        <p>لا توجد فواتير</p>
        <a href="{{ route('products') }}" class="btn">تسوق الآن</a>
      </div>
    </div>
  </div>
</section>
@endsection

