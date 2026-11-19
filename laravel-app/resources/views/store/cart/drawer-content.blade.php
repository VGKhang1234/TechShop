@if ($items->isNotEmpty())
    <ul class="cart-drawer-items">
        @foreach ($items as $item)
            <li class="cart-drawer-item">
                <a class="cart-drawer-image" href="{{ route('products.show', ['product' => $item->product->slug]) }}">
                    <img src="{{ asset($item->product->primary_image) }}" alt="{{ $item->product->product_name }}" loading="lazy">
                </a>
                <div class="cart-drawer-item-details">
                    <a class="cart-drawer-item-title" href="{{ route('products.show', ['product' => $item->product->slug]) }}">{{ $item->product->product_name }}</a>
                    <span>{{ number_format((float) $item->product->price, 0, ',', '.') }} đ / sản phẩm</span>
                    <form class="cart-drawer-quantity-form" action="{{ route('cart.update', ['cartItem' => $item->cart_item_id]) }}" method="post" data-cart-quantity-update>
                        @csrf
                        @method('PATCH')
                        <button class="cart-drawer-quantity-button" type="button" data-cart-quantity-change="-1" aria-label="Giảm số lượng {{ $item->product->product_name }}" @disabled($item->quantity <= 1)>−</button>
                        <input class="cart-drawer-quantity-input" type="number" name="quantity" min="1" max="{{ min(99, $item->product->stock_quantity) }}" value="{{ $item->quantity }}" data-cart-quantity-value aria-label="Số lượng {{ $item->product->product_name }}">
                        <button class="cart-drawer-quantity-button" type="button" data-cart-quantity-change="1" aria-label="Tăng số lượng {{ $item->product->product_name }}" @disabled($item->quantity >= min(99, $item->product->stock_quantity))>+</button>
                    </form>
                </div>
                <form action="{{ route('cart.destroy', ['cartItem' => $item->cart_item_id]) }}" method="post" data-cart-remove-async>
                    @csrf
                    @method('DELETE')
                    <button class="cart-drawer-remove" type="submit" aria-label="Xóa {{ $item->product->product_name }}">×</button>
                </form>
            </li>
        @endforeach
    </ul>
    <div class="cart-drawer-subtotal">
        <span>Tạm tính</span>
        <strong>{{ number_format($subtotal, 0, ',', '.') }} đ</strong>
    </div>
    <footer class="cart-drawer-footer">
        <a class="shop-button shop-button-secondary" href="{{ route('cart.index') }}">Xem giỏ hàng</a>
        <a class="shop-button" href="{{ route('checkout.show') }}">Tiến hành thanh toán</a>
    </footer>
@else
    <div class="cart-drawer-empty">
        <span aria-hidden="true">🛒</span>
        <p>Giỏ hàng đang trống</p>
        <a class="shop-button shop-button-secondary" href="{{ route('categories.show', ['category' => 'popular']) }}">Khám phá sản phẩm</a>
    </div>
@endif
