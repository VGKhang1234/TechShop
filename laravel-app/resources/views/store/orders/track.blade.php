@extends('layouts.store')

@section('title', 'Tra cứu đơn hàng | K-Tech')

@section('content')
<main class="order-tracking-page">
    <section class="shop-page-header">
        <div class="container">
            <nav class="shop-breadcrumb" aria-label="Đường dẫn"><a href="{{ route('home') }}">Trang chủ</a> / Tra cứu đơn hàng</nav>
            <h1>Tra cứu đơn hàng</h1>
            <p>Nhập mã đơn hàng và số điện thoại đã dùng khi đặt hàng.</p>
        </div>
    </section>
    <section class="shop-content">
        <div class="container">
            <form class="order-tracking-form" action="{{ route('orders.track.lookup') }}" method="post">
                @csrf
                <div class="form-field">
                    <label for="order_code">Mã đơn hàng</label>
                    <input class="shop-input" id="order_code" name="order_code" value="{{ old('order_code', request('order_code')) }}" maxlength="32" autocomplete="off" required>
                </div>
                <div class="form-field">
                    <label for="receiver_phone">Số điện thoại đặt hàng</label>
                    <input class="shop-input" id="receiver_phone" name="receiver_phone" type="tel" value="{{ old('receiver_phone', request('receiver_phone')) }}" maxlength="20" autocomplete="tel" required>
                </div>
                <button class="shop-button" type="submit">Tra cứu</button>
            </form>

            @if ($errors->any())
                <div class="store-notice store-notice-error order-tracking-notice" role="alert">{{ $errors->first() }}</div>
            @elseif ($lookupAttempted && ! $order)
                <div class="store-notice store-notice-error order-tracking-notice" role="alert">Không tìm thấy đơn hàng phù hợp. Vui lòng kiểm tra lại mã đơn và số điện thoại.</div>
            @endif

            @if ($order)
                <section class="order-tracking-result" aria-live="polite">
                    <div class="order-tracking-result-header">
                        <div>
                            <span class="store-eyebrow">MÃ ĐƠN HÀNG</span>
                            <h2>{{ $order->order_code }}</h2>
                            <p>{{ $order->ordered_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="order-tracking-status {{ $order->order_status }}">{{ $currentStatusLabel }}</span>
                    </div>

                    @if ($order->order_status === 'cancelled')
                        <p class="order-tracking-cancelled">{{ $currentStatusDescription }}</p>
                    @else
                        <p class="order-tracking-description">{{ $currentStatusDescription }}</p>
                        <ol class="order-tracking-steps">
                            @foreach ($trackingSteps as $status => $step)
                                <li class="{{ $currentStatusIndex !== false && $currentStatusIndex >= $loop->index ? 'is-complete' : '' }} {{ $status === $order->order_status ? 'is-current' : '' }}">
                                    <span class="order-tracking-step-icon">{{ $currentStatusIndex !== false && $currentStatusIndex > $loop->index ? '✓' : $loop->iteration }}</span>
                                    <div><strong>{{ $step['label'] }}</strong><small>{{ $step['description'] }}</small></div>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    <div class="order-tracking-summary">
                        <div><span>Tổng thanh toán</span><strong>{{ number_format((float) $order->total_amount, 0, ',', '.') }} đ</strong></div>
                        <div><span>Thanh toán</span><strong>{{ $order->payment_method === 'cod' ? 'Khi nhận hàng' : 'Chuyển khoản ngân hàng' }}</strong></div>
                    </div>
                    <h3 class="order-tracking-items-title">Sản phẩm trong đơn</h3>
                    <ul class="order-tracking-items">
                        @foreach ($order->items as $item)
                            <li><span>{{ $item->product_name }} × {{ $item->quantity }}</span><strong>{{ number_format((float) $item->line_total, 0, ',', '.') }} đ</strong></li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </section>
</main>
@endsection
