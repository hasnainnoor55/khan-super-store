@extends('emails.layout')

@section('title', 'We received your order')
@section('preheader', 'Order ' . $order->order_number . ' - total ' . $order->formatted_total)

@section('content')
    <h1 style="margin:0 0 8px;font-size:24px;line-height:1.3;color:#1c2822;">
        Thank you for your order, {{ \Illuminate\Support\Str::before($order->customer_name, ' ') }}! 🎉
    </h1>
    <p style="margin:0 0 22px;font-size:15px;line-height:1.6;color:#4b5a52;">
        We have received your order and will confirm it shortly. Here is a summary.
    </p>

    {{-- Order box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e7f6ee;border:1px dashed #138a4f;border-radius:12px;margin-bottom:24px;">
        <tr>
            <td style="padding:16px 18px;font-size:14px;line-height:1.8;">
                <span style="color:#6b7a72;">Order number</span><br>
                <strong style="font-size:20px;color:#0b5d34;">{{ $order->order_number }}</strong><br>
                <span style="color:#6b7a72;">Placed on</span> {{ $order->created_at->format('d M Y, h:i A') }}<br>
                <span style="color:#6b7a72;">Status</span> <strong>{{ $order->status_label }}</strong><br>
                <span style="color:#6b7a72;">Payment</span> Cash on Delivery
            </td>
        </tr>
    </table>

    @include('emails.partials.order-details')

    {{-- Delivery details --}}
    <h2 style="margin:28px 0 8px;font-size:16px;color:#1c2822;">Delivery details</h2>
    <p style="margin:0;font-size:14px;line-height:1.7;color:#4b5a52;">
        <strong style="color:#1c2822;">{{ $order->customer_name }}</strong><br>
        {{ $order->phone }}<br>
        {{ $order->address }}, {{ $order->area }}, {{ $order->city }}
        @if ($order->notes)
            <br><em>Note: {{ $order->notes }}</em>
        @endif
    </p>

    {{-- Buttons --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:28px 0 8px;">
        <tr>
            <td style="padding-right:10px;">
                <a href="{{ route('orders.show', $order->order_number) }}"
                   style="display:inline-block;background:#138a4f;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 22px;border-radius:999px;">View my order</a>
            </td>
            @if (\App\Support\WhatsApp::isConfigured())
                <td>
                    <a href="{{ \App\Support\WhatsApp::url('Hello! I have a question about my order ' . $order->order_number . '.') }}"
                       style="display:inline-block;background:#25d366;color:#ffffff;text-decoration:none;font-weight:bold;font-size:14px;padding:12px 22px;border-radius:999px;">Message us on WhatsApp</a>
                </td>
            @endif
        </tr>
    </table>

    <p style="margin:20px 0 0;font-size:13px;line-height:1.6;color:#6b7a72;">
        Please keep <strong>{{ $order->formatted_total }}</strong> ready, you pay in cash when your order arrives.
        You can follow the progress of your order any time in <em>My Orders</em> on our website.
    </p>
@endsection