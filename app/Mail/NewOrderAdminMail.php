<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the STORE (admin) when a customer places an order. */
class NewOrderAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New order {$this->order->order_number} from {$this->order->customer_name} ({$this->order->formatted_total})",
            // Replying to this email writes to the customer
            replyTo: filter_var($this->order->email, FILTER_VALIDATE_EMAIL)
                ? [new Address($this->order->email, $this->order->customer_name)]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-order-admin',
            text: 'emails.new-order-admin-text',
        );
    }
}