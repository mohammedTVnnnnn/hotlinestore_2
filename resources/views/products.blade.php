@extends('layouts.app')

@section('title', 'منتجاتنا - Hot Line')

@section('content')
<section class="section">
  <div class="crumbs"><a href="{{ route('home') }}">الرئيسية</a> › <span>منتجاتنا</span></div>
  <h3>منتجاتنا</h3>
  <p class="kicker">أقسام مصممة لتسهيل التسوق بالجملة</p>

  <div class="grid categories" style="margin-top:18px">
    @foreach($categories as $category)
    <div class="cat">
      <div class="thumb">
        <img src="{{ $category->image ? asset('storage/' . $category->image) : asset('images/placeholder-category.svg') }}" alt="{{ $category->name }}">
      </div>
      <a href="{{ route('category', $category->slug) }}">{{ $category->name }} <span>›</span></a>
    </div>
    @endforeach
  </div>
</section>
@endsection

