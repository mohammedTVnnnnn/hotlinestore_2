@extends('layouts.app')

@section('title', $category->name . ' - Hot Line')

@section('content')
<section class="section">
  <div class="crumbs">
    <a href="{{ route('home') }}">الرئيسية</a> › 
    <a href="{{ route('products') }}">منتجاتنا</a> › 
    <span>{{ $category->name }}</span>
  </div>
  
  <h3>{{ $category->name }}</h3>
  <p class="kicker">{{ $category->description ?? 'تصفح منتجات هذه الفئة' }}</p>

  @if($category->image)
    <div class="category-image" style="margin: 20px 0;">
      <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" style="max-width: 100%; height: auto; border-radius: 8px;">
    </div>
  @endif

  <div class="grid categories" style="margin-top:18px">
    @if($category->children && $category->children->count() > 0)
      @foreach($category->children as $subCategory)
      <div class="cat">
        <div class="thumb">
          <img src="{{ $subCategory->image ? asset('storage/' . $subCategory->image) : asset('images/placeholder-category.svg') }}" alt="{{ $subCategory->name }}">
        </div>
        <a href="{{ route('category', $subCategory->slug) }}">{{ $subCategory->name }} <span>›</span></a>
      </div>
      @endforeach
    @else
      <div class="no-categories">
        <p>لا توجد فئات فرعية في هذه الفئة حالياً.</p>
        <a href="{{ route('products') }}" class="btn">عرض جميع المنتجات</a>
      </div>
    @endif
  </div>
</section>
@endsection

