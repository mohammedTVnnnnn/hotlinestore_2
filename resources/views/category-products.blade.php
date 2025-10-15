@extends('layouts.app')

@section('title', $category->name . ' - HotLine Store')

@section('content')
<div class="page-header">
    <h1>{{ $category->name }}</h1>
    <p>{{ $category->description ?? 'اكتشف منتجات ' . $category->name }}</p>
</div>

@if($products->count() > 0)
    <div class="products-grid">
        @foreach($products as $product)
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder-category.svg') }}" alt="{{ $product->name }}">
                </div>
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p class="product-description">{{ Str::limit($product->description, 100) }}</p>
                    <div class="product-price">
                        <span class="price">{{ number_format($product->price, 2) }} ر.س</span>
                    </div>
                    <div class="product-actions">
                        <a href="{{ route('product-details', $product->id) }}" class="btn primary">عرض التفاصيل</a>
                        <button class="btn secondary add-to-cart" data-product-id="{{ $product->id }}">إضافة للسلة</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination">
        {{ $products->links() }}
    </div>
@else
    <div class="empty-state">
        <h3>لا توجد منتجات في هذه الفئة</h3>
        <p>لم يتم العثور على أي منتجات في فئة "{{ $category->name }}" حالياً.</p>
        <a href="{{ route('products') }}" class="btn primary">تصفح جميع المنتجات</a>
    </div>
@endif
@endsection
