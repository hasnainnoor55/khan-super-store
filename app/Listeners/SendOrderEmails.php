<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

use function Illuminate\Support\defer;

/**
 * After an order is placed: email the customer and the store.
 *
 * The emails are sent AFTER the customer already received the "order placed" page
 * (so checkout stays fast and no queue worker is needed). If an email cannot be sent,
 * the order is NOT affected: the reason is written to storage/logs/laravel.log.
 */
class SendOrderEmails
{
    public function handle(OrderPlaced $event): void
    {
        $orderId = $event->order->id;

        defer(function () use ($orderId) {
            $order = Order::with('items')->find($orderId);

            if (! $order) {
                return;
            }

            $this->attempt('customer confirmation', $order, fn () => Mail::to($order->email)->send(new OrderConfirmationMail($order)));

            foreach ($this->storeRecipients() as $address) {
                $this->attempt('admin notification', $order, fn () => Mail::to($address)->send(new NewOrderAdminMail($order)));
            }
        });
    }

    /** ORDER_NOTIFY_EMAIL from .env, otherwise every admin account. */
    private function storeRecipients(): array
    {
        $configured = (array) config('store.order_notify', []);

        if ($configured !== []) {
            return $configured;
        }

        return User::where('role', User::ROLE_ADMIN)->pluck('email')->all();
    }

    private function attempt(string $what, Order $order, callable $send): void
    {
        try {
            $send();
        } catch (Throwable $e) {
            Log::error("Order email failed ({$what})", [
                'order' => $order->order_number,
                'error' => $e->getMessage(),
            ]);
        }
    }
}