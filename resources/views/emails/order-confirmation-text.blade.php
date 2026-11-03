Thank you for your order, {!! \Illuminate\Support\Str::before($order->customer_name, ' ') !!}!

We have received your order and will confirm it shortly.

ORDER {!! $order->order_number !!}
Placed on: {!! $order->created_at->format('d M Y, h:i A') !!}
Status: {!! $order->status_label !!}
Payment: Cash on Delivery

ITEMS
@foreach ($order->items as $item)
- {!! $item->product_name !!} x {!! $item->quantity !!} = {!! $item->formatted_subtotal !!}
@endforeach

Subtotal: {!! $order->formatted_subtotal !!}
Delivery charges: {!! $order->formatted_delivery_charge !!}
GRAND TOTAL: {!! $order->formatted_total !!}

DELIVERY DETAILS
{!! $order->customer_name !!}
{!! $order->phone !!}
{!! $order->address !!}, {!! $order->area !!}, {!! $order->city !!}
@if ($order->notes)
Note: {!! $order->notes !!}
@endif

View your order: {!! route('orders.show', $order->order_number) !!}

Please keep {!! $order->formatted_total !!} ready, you pay in cash when your order arrives.

{!! config('store.name') !!}
{!! config('store.address') !!}