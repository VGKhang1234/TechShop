<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    private const TRACKING_STEPS = [
        'pending' => [
            'label' => 'Đã đặt hàng',
            'description' => 'Đơn hàng đã được ghi nhận và đang chờ xác nhận.',
        ],
        'confirmed' => [
            'label' => 'Đã xác nhận',
            'description' => 'Cửa hàng đã xác nhận đơn hàng của bạn.',
        ],
        'processing' => [
            'label' => 'Đang chuẩn bị hàng',
            'description' => 'Sản phẩm đang được chuẩn bị để giao.',
        ],
        'shipping' => [
            'label' => 'Đang giao hàng',
            'description' => 'Đơn hàng đang trên đường đến bạn.',
        ],
        'completed' => [
            'label' => 'Đã giao hàng',
            'description' => 'Đơn hàng đã được giao thành công.',
        ],
    ];

    public function show(): View
    {
        $categories = Category::query()->orderBy('category_name')->get();

        return view('store.orders.track', [
            'categories' => $categories,
            'order' => null,
            'trackingSteps' => self::TRACKING_STEPS,
            'currentStatusIndex' => null,
            'currentStatusLabel' => null,
            'currentStatusDescription' => null,
            'lookupAttempted' => false,
        ]);
    }

    public function lookup(Request $request): View
    {
        $validated = $request->validate([
            'order_code' => ['required', 'string', 'max:32'],
            'receiver_phone' => ['required', 'string', 'max:20'],
        ], [
            'order_code.required' => 'Vui lòng nhập mã đơn hàng.',
            'receiver_phone.required' => 'Vui lòng nhập số điện thoại đặt hàng.',
        ]);

        $order = Order::query()->with('items')
            ->where('order_code', strtoupper(trim($validated['order_code'])))
            ->where('receiver_phone', trim($validated['receiver_phone']))
            ->first();

        $categories = Category::query()->orderBy('category_name')->get();
        $currentStatusIndex = $order
            ? array_search($order->order_status, array_keys(self::TRACKING_STEPS), true)
            : null;
        $currentStatusLabel = match ($order?->order_status) {
            'cancelled' => 'Đã hủy',
            default => $currentStatusIndex === false
                ? 'Đang cập nhật'
                : ($order ? self::TRACKING_STEPS[$order->order_status]['label'] : null),
        };
        $currentStatusDescription = match ($order?->order_status) {
            'cancelled' => 'Đơn hàng này đã bị hủy.',
            default => $currentStatusIndex === false
                ? 'Trạng thái đơn hàng sẽ được cập nhật sớm.'
                : ($order ? self::TRACKING_STEPS[$order->order_status]['description'] : null),
        };

        return view('store.orders.track', [
            'categories' => $categories,
            'order' => $order,
            'trackingSteps' => self::TRACKING_STEPS,
            'currentStatusIndex' => $currentStatusIndex,
            'currentStatusLabel' => $currentStatusLabel,
            'currentStatusDescription' => $currentStatusDescription,
            'lookupAttempted' => true,
        ]);
    }
}
