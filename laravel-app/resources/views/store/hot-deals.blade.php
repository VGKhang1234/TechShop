@extends('layouts.store')

@section('title', 'Hot Deals | K-Tech')

@section('content')
<main class="container store-category-page">
    <nav class="catalog-breadcrumb" aria-label="Đường dẫn"><a href="{{ route('home') }}">Trang chủ</a><span class="crumb-sep">/</span><span class="crumb-current">Hot Deals</span></nav>
    <section class="category-hero">
        <div class="category-hero-info">
            <span class="category-hero-badge">Ưu đãi đang áp dụng</span>
            <h1 class="category-hero-title">Hot Deals</h1>
            <p class="category-hero-desc">Khám phá sản phẩm đang giảm giá tại K-Tech.</p>
        </div>
        <div class="category-hero-icon" aria-hidden="true">%</div>
    </section>

    <div class="catalog-toolbar">
        <div class="catalog-results-count">{{ $products->total() }} sản phẩm giảm giá</div>
    </div>

    @if ($products->isNotEmpty())
        <div class="products-catalog-grid store-product-grid">
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
        <div class="store-pagination">{{ $products->links() }}</div>
    @else
        <section class="store-empty"><h2>Chưa có Hot Deals</h2><p>Các sản phẩm giảm giá sẽ xuất hiện tại đây.</p><a href="{{ route('categories.show', ['category' => 'popular']) }}" class="btn-primary"><span>Khám phá sản phẩm</span><span aria-hidden="true">→</span></a></section>
    @endif
</main>
@endsection
