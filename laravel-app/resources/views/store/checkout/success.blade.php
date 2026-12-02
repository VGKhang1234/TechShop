@extends('layouts.store')

@section('title', 'Đặt hàng thành công | K-Tech')

@section('content')
<main class="container checkout-success-page">
    <section class="checkout-success-panel" role="status">
        <span class="checkout-success-mark" aria-hidden="true">✓</span>
        <span class="store-eyebrow">K-TECH ĐÃ NHẬN ĐƠN</span>
        <h1>Cảm ơn bạn đã đặt hàng</h1>
        <p>Mã đơn hàng <strong>{{ $order->order_code }}</strong></p>
        <div class="checkout-success-totals"><span>Tổng thanh toán</span><strong>{{ number_format((float) $order->total_amount, 0, ',', '.') }} đ</strong><span>Phương thức: {{ $order->payment_method === 'cod' ? 'Thanh toán khi nhận hàng' : 'Chuyển khoản ngân hàng' }}</span></div>
        <div class="checkout-success-actions">
            <a href="{{ route('orders.track', ['order_code' => $order->order_code]) }}" class="shop-button shop-button-secondary">Tra cứu đơn hàng</a>
            <a href="{{ route('home') }}" class="shop-button">Tiếp tục mua sắm</a>
        </div>
    </section>
</main>
@endsection