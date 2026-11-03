@extends('emails.layout')

@section('title', 'New order received')
@section('preheader', $order->customer_name . ' placed order ' . $order->order_number . ' (' . $order->formatted_total . ')')

@section('content')
    <h1 style="margin:0 0 8px;font-size:24px;line-height:1.3;color:#1c2822;">New order received 🛒</h1>
    <p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#4b5a52;">
        <strong>{{ $order->customer_name }}</strong> has placed an order worth <strong>{{ $order->formatted_total }}</strong>.
    </p>

    {{-- Order + customer --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#fff7ed;border:1px dashed #ff8a1f;border-radius:12px;margin-bottom:24px;">
        <tr>
            <td style="padding:16px 18px;font-size:14px;line-height:1.8;">
                <span style="color:#6b7a72;">Order number</span><br>
                <strong style="font-size:20px;color:#c2410c;">{{ $order->order_number }}</strong><br>
                <span style="color:#6b7a72;">Placed on</span> {{ $order->created_at->format('d M Y, h:i A') }}<br>
                <span style="color:#6b7a72;">Status</span> <strong>{{ $order->status_label }}</strong> &nbsp;|&nbsp;
                <span style="color:#6b7a72;">Payment</span> Cash on Delivery
            </td>
        </tr>
    </table>

    <h2 style="margin:0 0 8px;font-size:16px;color:#1c2822;">Customer</h2>
    <p style="margin:0 0 24px;font-size:14px;line-height:1.8;color:#4b5a52;">
        <strong style="color:#1c2822;">{{ $order->customer_name }}</strong><br>
        Phone: <a href="tel:{{ preg_replace('/\s+/', '', $order->phone) }}" style="color:#138a4f;">{{ $order->phone }}</a><br>
        Email: <a href="mailto:{{ $order->email }}" style="color:#138a4f;">{{ $order->email }}</a><br>
        Address: {{ $order->address }}, {{ $order->area }}, {{ $order->city }}
        @if ($order->notes)
            <br><strong style="color:#1c2822;">Customer note:</strong> {{ $order->notes }}
        @endif
    </p>

    @include('emails.partials.order-details')

    {{-- Buttons --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:28px 0 8px;">
        <tr>
            <td style="padding-right:10px;">
                <a href="{{ route('admin.orders.show', $order->order_number) }}"
                   style="display:inline-block;background:#138a4f;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 22px;border-radius:999px;">Open order in admin panel</a>
            </td>
            @if ($whatsapp = $order->customerWhatsappUrl())
                <td>
                    <a href="{{ $whatsapp }}"
                       style="display:inline-block;background:#25d366;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 22px;border-radius:999px;">WhatsApp customer</a>
                </td>
            @endif
        </tr>
    </table>

    <p style="margin:20px 0 0;font-size:13px;line-height:1.6;color:#6b7a72;">
        Tip: you can reply to this email to write to the customer directly.
    </p>
@endsection