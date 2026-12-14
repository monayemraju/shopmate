@php
$texts = [
    'pending' => 'Your order is waiting to be processed.',
    'processing' => 'We are getting your order ready.',
    'shipped' => 'Your order is on its way to you.',
    'delivered' => 'Your order has been delivered. We hope you like it! You can now write a review for the products you bought.',
    'cancelled' => 'Your order has been cancelled.',
];
@endphp
<x-mail::message>
# Order update

Hi {{ $order->name }}, the status of your order **{{ $order->order_number }}** is now **{{ ucfirst($order->status) }}**.

{{ $texts[$order->status] ?? '' }}

<x-mail::button :url="url('/orders/' . $order->order_number)">
View your order
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
