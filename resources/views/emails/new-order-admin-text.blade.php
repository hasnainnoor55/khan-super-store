NEW ORDER RECEIVED - KHAN SUPER STORE

Order Number: {{ $order->order_number }}
Customer: {{ $order->customer_name }}
Email: {{ $order->email }}
Phone: {{ $order->phone }}
Address: {{ $order->address }}

ORDER ITEMS
@foreach ($order->items as $item)
- {{ $item->product_name }} x {{ $item->quantity }}
  Total: Rs. {{ number_format((float) $item->total, 2) }}
@endforeach

Subtotal: Rs. {{ number_format((float) $order->subtotal, 2) }}
Delivery Charges: Rs. {{ number_format((float) $order->delivery_charge, 2) }}
Grand Total: Rs. {{ number_format((float) $order->total, 2) }}

Order Status: {{ ucfirst($order->status) }}

Please log in to the Khan Super Store admin panel to manage this order.