<?php

namespace App\Support;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Everything about WhatsApp in one place: the store number, links, and ready-made
 * messages for an order, a status update and a cart.
 */
class WhatsApp
{
    /** Longest message we build. The text travels inside a link, so it must stay reasonable. */
    private const MAX_LENGTH = 1300;

    /** The store's WhatsApp number as digits with the country code, or null if not set. */
    public static function number(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) config('store.whatsapp'));

        return $digits !== '' ? $digits : null;
    }

    public static function isConfigured(): bool
    {
        $number = self::number();

        return $number !== null && strlen($number) >= 10;
    }

    /** A customer's phone as a WhatsApp number (a Pakistani 03XX... number becomes 923XX...). */
    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = '92' . substr($digits, 1);
        }

        return strlen($digits) >= 10 ? $digits : null;
    }

    /** wa.me link. Without a number WhatsApp simply lets the person choose a chat. */
    public static function url(?string $text = null, ?string $number = null): string
    {
        $number ??= self::number();
        $url = 'https://wa.me/' . ($number ?? '');

        return filled($text) ? $url . '?text=' . rawurlencode($text) : $url;
    }

    /* ---------------- Messages ---------------- */

    /** Customer to store, after an order was placed. */
    public static function orderMessage(Order $order): string
    {
        $order->loadMissing('items');

        $header = "Assalam o Alaikum! I have placed an order at Khan Super Store.\n\n"
            . "*Order No:* {$order->order_number}\n"
            . "*Name:* {$order->customer_name}\n"
            . "*Phone:* {$order->phone}\n\n"
            . "*Items:*\n";

        $footer = "\n\nSubtotal: {$order->formatted_subtotal}\n"
            . "Delivery: {$order->formatted_delivery_charge}\n"
            . "*Total: {$order->formatted_total}*\n"
            . 'Payment: Cash on Delivery' . "\n\n"
            . '*Address:* ' . Str::limit("{$order->address}, {$order->area}, {$order->city}", 220)
            . ($order->notes ? "\n*Notes:* " . Str::limit($order->notes, 150) : '')
            . "\n\nThank you!";

        $lines = $order->items
            ->map(fn ($item) => "- {$item->product_name} x {$item->quantity} = {$item->formatted_subtotal}")
            ->all();

        return $header . self::fit($lines, self::MAX_LENGTH - mb_strlen($header) - mb_strlen($footer)) . $footer;
    }

    /** Store to customer: a message that matches the current status of the order. */
    public static function customerMessage(Order $order): string
    {
        $first = Str::before($order->customer_name, ' ');
        $number = $order->order_number;
        $total = $order->formatted_total;

        $text = match ($order->status) {
            Order::STATUS_PENDING => "We have received your order {$number} (total {$total}) and will confirm it shortly.",
            Order::STATUS_CONFIRMED => "Your order {$number} is confirmed. We will start preparing it soon.",
            Order::STATUS_PREPARING => "We are preparing your order {$number} right now.",
            Order::STATUS_OUT_FOR_DELIVERY => "Your order {$number} is out for delivery. Please keep {$total} ready (Cash on Delivery).",
            Order::STATUS_COMPLETED => "Your order {$number} has been delivered. Thank you for shopping with us! We would love to read your review on our website.",
            Order::STATUS_CANCELLED => "Your order {$number} has been cancelled. Please message us if you have any questions.",
            default => "This is an update about your order {$number}.",
        };

        return "Assalam o Alaikum {$first}! {$text}\n\n- Khan Super Store";
    }

    /**
     * Customer to store, straight from the cart (no order exists yet).
     *
     * @param  Collection  $lines    cart lines from CartService::lines()
     * @param  array       $summary  totals from CartService::summary()
     */
    public static function cartMessage(Collection $lines, array $summary, ?User $user = null): string
    {
        $header = "Assalam o Alaikum! I would like to order from Khan Super Store:\n\n*My cart:*\n";

        $footer = "\n\nSubtotal: {$summary['subtotal_formatted']}\n"
            . "Delivery: {$summary['delivery_formatted']}\n"
            . "*Total: {$summary['total_formatted']}*\n";

        if ($user) {
            $footer .= "\n*Name:* {$user->name}";

            if (filled($user->phone)) {
                $footer .= "\n*Phone:* {$user->phone}";
            }

            if (filled($user->address)) {
                $footer .= "\n*Address:* " . Str::limit(trim("{$user->address}, {$user->area}, {$user->city}", ', '), 220);
            }
        }

        $footer .= "\n\nPlease confirm the availability and delivery. Thank you!";

        $items = $lines
            ->values()
            ->map(fn ($line, $i) => ($i + 1) . ". {$line->product->name} x {$line->quantity} = {$line->total_formatted}")
            ->all();

        return $header . self::fit($items, self::MAX_LENGTH - mb_strlen($header) - mb_strlen($footer)) . $footer;
    }

    /** Joins the lines, and shortens the list ("...and 3 more items") if the message would get too long. */
    private static function fit(array $lines, int $budget): string
    {
        $budget = max($budget, 120);
        $kept = [];
        $used = 0;

        foreach ($lines as $index => $line) {
            $cost = mb_strlen($line) + 1;

            if ($used + $cost > $budget) {
                $left = count($lines) - $index;
                $kept[] = "...and {$left} more " . Str::plural('item', $left);
                break;
            }

            $kept[] = $line;
            $used += $cost;
        }

        return implode("\n", $kept);
    }
}