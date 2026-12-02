<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'K-Tech | Cửa hàng công nghệ')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/k-tech-logo.png') }}">
    @vite('resources/js/app.js')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body>
    @php($headerCart = app(\App\Services\CartService::class)->currentCart(false))
    @php($headerCartItems = $headerCart?->items ?? collect())
    @php($headerCartCount = $headerCartItems->sum('quantity'))
    @php($headerCartSubtotal = $headerCartItems->sum(fn ($item) => (float) $item->product->price * $item->quantity))
    @php($categoryRoute = request()->route('category'))
    @php($selectedCategory = $categories->firstWhere('slug', $categoryRoute instanceof \App\Models\Category ? $categoryRoute->slug : $categoryRoute))
    @php($selectedCategorySlug = $selectedCategory?->slug ?? 'popular')
    @php($selectedCategoryName = $selectedCategory?->category_name ?? 'Tất cả sản phẩm')
    <div class="announcement-bar">
        <div class="container">
            <span>Đặt hàng trực tuyến gọi cho chúng tôi <strong>0313728397</strong></span>
            <span class="announcement-sep">•</span>
            <span>Miễn phí giao hàng cho đơn hàng trên 1.000.000 đ</span>
        </div>
    </div>
    <header class="main-header">
        <div class="container">
            <a href="{{ route('home') }}" class="logo"><img class="logo-icon" src="{{ asset('img/k-tech-logo.png') }}" alt=""><span>K-Tech</span></a>
            <form class="header-search" action="{{ route('categories.show', ['category' => $selectedCategorySlug]) }}" method="get" data-category-base="{{ url('/danh-muc') }}">
                <div class="header-category-picker" data-category-picker>
                    <input type="hidden" name="category" value="{{ $selectedCategorySlug }}">
                    <details class="header-category-dropdown">
                        <summary class="header-category-trigger">
                            <span>{{ $selectedCategoryName }}</span>
                            <svg aria-hidden="true" viewBox="0 0 12 8"><path d="m1 1.5 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>
                        </summary>
                        <nav class="header-category-options" aria-label="Danh mục tìm kiếm">
                            <a href="{{ route('categories.show', ['category' => 'popular']) }}" data-category-link @if ($selectedCategorySlug === 'popular') aria-current="page" @endif>Tất cả sản phẩm</a>
                    @foreach ($categories as $navCategory)
                        @if ($navCategory->slug !== 'popular')
                                <a href="{{ route('categories.show', ['category' => $navCategory->slug]) }}" data-category-link @if ($selectedCategorySlug === $navCategory->slug) aria-current="page" @endif>{{ $navCategory->category_name }}</a>
                        @endif
                    @endforeach
                        </nav>
                    </details>
                </div>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm sản phẩm công nghệ..." aria-label="Tìm kiếm">
                <button type="submit" aria-label="Tìm kiếm">⌕</button>
            </form>
            <div class="header-actions">
                @auth
                    <span class="action-btn"><span class="action-title">Xin chào, {{ Auth::user()->name }}</span></span>
                    @if (Auth::user()->role === 'admin')<a href="{{ route('admin.dashboard') }}" class="action-btn">Quản trị</a>@endif
                    <form action="{{ route('logout') }}" method="post" class="header-logout-form">
                        @csrf
                        <button type="submit" class="action-btn header-logout">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="action-btn"><span class="action-title">Tài khoản</span></a>
                @endauth
                <a href="{{ route('cart.index') }}" class="action-btn header-cart-link" data-cart-drawer-open aria-haspopup="dialog" aria-controls="cartDrawer" aria-expanded="false"><span class="action-title">Giỏ hàng</span><span class="badge" data-cart-count aria-live="polite" aria-atomic="true">{{ $headerCartCount }}</span></a>
                <button class="mobile-toggle" id="mobileToggle" aria-label="Mở menu">☰</button>
            </div>
        </div>
    </header>
    <div class="cart-drawer" id="cartDrawer" aria-hidden="true" hidden>
        <button class="cart-drawer-backdrop" type="button" data-cart-drawer-close aria-label="Đóng giỏ hàng"></button>
        <aside class="cart-drawer-panel" role="dialog" aria-modal="true" aria-labelledby="cartDrawerTitle" tabindex="-1">
            <header class="cart-drawer-header">
                <div>
                    <h2 id="cartDrawerTitle">Giỏ hàng của bạn</h2>
                    <p><span data-cart-drawer-count>{{ $headerCartCount }}</span> sản phẩm</p>
                </div>
                <button class="cart-drawer-close" type="button" data-cart-drawer-close aria-label="Đóng giỏ hàng">×</button>
            </header>
            <div id="cartDrawerFeedback" class="store-notice store-notice-error cart-drawer-feedback" role="alert" hidden></div>
            <div id="cartDrawerContent">
                @include('store.cart.drawer-content', ['items' => $headerCartItems, 'subtotal' => $headerCartSubtotal])
            </div>
        </aside>
    </div>
    <nav class="nav-bar">
        <div class="container">
            <div class="nav-links" id="navLinks">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Giới thiệu</a>
                <a href="{{ route('categories.show', ['category' => 'popular']) }}" class="{{ request()->routeIs('categories.show', 'products.show') ? 'active' : '' }}">Sản phẩm</a>
                <a href="{{ route('hot-deals') }}" class="{{ request()->routeIs('hot-deals') ? 'active' : '' }}">Hot Deals</a>
                <a href="{{ route('news.index') }}" class="{{ request()->routeIs('news.*') ? 'active' : '' }}">Tin tức</a>
                <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Liên hệ</a>
            </div>
            <div class="nav-promo">Ưu đãi chính hãng mỗi ngày</div>
        </div>
    </nav>
    <nav class="category-strip" aria-label="Danh mục sản phẩm">
        <div class="container category-strip-links">
            @foreach ($categories as $navCategory)
                <a href="{{ route('categories.show', ['category' => $navCategory->slug]) }}" class="category-strip-item">
                    <span>{{ $navCategory->category_name }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    @yield('content')

    <footer class="footer-section">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col-about">
                    <a href="{{ route('home') }}" class="logo"><img class="logo-icon" src="{{ asset('img/k-tech-logo.png') }}" alt=""><span>K-Tech</span></a>
                    <p class="footer-about-text">Thiết bị công nghệ chính hãng, tư vấn tận tâm và giao hàng toàn quốc.</p>
                </div>
                <div><h3 class="footer-col-title">Danh mục</h3><ul class="footer-menu">
                    @foreach ($categories->take(5) as $footerCategory)
                        <li><a href="{{ route('categories.show', ['category' => $footerCategory->slug]) }}">{{ $footerCategory->category_name }}</a></li>
                    @endforeach
                </ul></div>
                <div><h3 class="footer-col-title">Hỗ trợ khách hàng</h3><p>Hotline: 0313728397</p><p>Email: info@themona.global</p><p><a href="{{ route('orders.track') }}">Tra cứu đơn hàng</a></p></div>
                <div><h3 class="footer-col-title">Thông tin</h3><ul class="footer-menu"><li><a href="{{ route('about') }}">Giới thiệu</a></li><li><a href="{{ route('news.index') }}">Tin tức</a></li><li><a href="{{ route('contact.create') }}">Liên hệ</a></li></ul></div>
            </div>
            <div class="footer-bottom"><span>© {{ date('Y') }} K-Tech Store</span><span>Chính sách bảo mật | Điều khoản dịch vụ</span></div>
        </div>
    </footer>
</body>
</html>