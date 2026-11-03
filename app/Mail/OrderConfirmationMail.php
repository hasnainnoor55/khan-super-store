<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the CUSTOMER right after an order is placed. */
class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        $storeEmail = config('store.email');

        return new Envelope(
            subject: "We received your order {$this->order->order_number} | Khan Super Store",
            replyTo: filter_var($storeEmail, FILTER_VALIDATE_EMAIL)
                ? [new Address($storeEmail, config('store.name'))]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-confirmation',
            text: 'emails.order-confirmation-text',
        );
    }
}