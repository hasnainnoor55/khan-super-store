{{-- The list of products and the totals. Used by both order emails. Needs $order (items loaded). --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
    <thead>
        <tr>
            <th align="left" style="padding:10px 8px;border-bottom:2px solid #e3ece6;font-size:11px;letter-spacing:.5px;text-transform:uppercase;color:#6b7a72;">Product</th>
            <th align="center" style="padding:10px 8px;border-bottom:2px solid #e3ece6;font-size:11px;letter-spacing:.5px;text-transform:uppercase;color:#6b7a72;">Qty</th>
            <th align="right" style="padding:10px 8px;border-bottom:2px solid #e3ece6;font-size:11px;letter-spacing:.5px;text-transform:uppercase;color:#6b7a72;">Price</th>
            <th align="right" style="padding:10px 8px;border-bottom:2px solid #e3ece6;font-size:11px;letter-spacing:.5px;text-transform:uppercase;color:#6b7a72;">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
            <tr>
                <td style="padding:10px 8px;border-bottom:1px solid #eef3ef;">{{ $item->product_name }}</td>
                <td align="center" style="padding:10px 8px;border-bottom:1px solid #eef3ef;">{{ $item->quantity }}</td>
                <td align="right" style="padding:10px 8px;border-bottom:1px solid #eef3ef;white-space:nowrap;">{{ $item->formatted_price }}</td>
                <td align="right" style="padding:10px 8px;border-bottom:1px solid #eef3ef;white-space:nowrap;"><strong>{{ $item->formatted_subtotal }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" align="right" style="padding:10px 8px 4px;color:#6b7a72;">Subtotal</td>
            <td align="right" style="padding:10px 8px 4px;white-space:nowrap;">{{ $order->formatted_subtotal }}</td>
        </tr>
        <tr>
            <td colspan="3" align="right" style="padding:4px 8px;color:#6b7a72;">Delivery charges</td>
            <td align="right" style="padding:4px 8px;white-space:nowrap;">{{ $order->formatted_delivery_charge }}</td>
        </tr>
        <tr>
            <td colspan="3" align="right" style="padding:12px 8px 4px;border-top:2px dashed #e3ece6;font-size:16px;"><strong>Grand Total</strong></td>
            <td align="right" style="padding:12px 8px 4px;border-top:2px dashed #e3ece6;font-size:18px;color:#0b5d34;white-space:nowrap;"><strong>{{ $order->formatted_total }}</strong></td>
        </tr>
    </tfoot>
</table>