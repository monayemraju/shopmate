<x-mail::message>
# Thank you for your order!

Hi {{ $order->name }}, we have received your order **{{ $order->order_number }}**.

<x-mail::table>
| Product | Qty | Total |
| :------ | :-: | ----: |
@foreach ($order->items as $item)
| {{ $item->product_name }} | {{ $item->qty }} | ৳{{ number_format($item->total) }} |
@endforeach
</x-mail::table>

- Subtotal: ৳{{ number_format($order->subtotal) }}
@if ($order->discount > 0)
- Discount ({{ $order->coupon_code }}): -৳{{ number_format($order->discount) }}
@endif
- Delivery: {{ $order->shipping == 0 ? 'Free' : '৳' . number_format($order->shipping) }}
@if ($order->tax > 0)
- Tax: ৳{{ number_format($order->tax) }}
@endif
- **Total: ৳{{ number_format($order->total) }}**

**Payment:** {{ $order->paymentLabel() }}

**Delivery address:** {{ $order->address }}, {{ $order->city }}

**Phone:** {{ $order->phone }}

<x-mail::button :url="url('/orders/' . $order->order_number)">
View your order
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
