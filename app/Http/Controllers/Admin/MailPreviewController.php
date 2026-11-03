<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewOrderAdminMail;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;

class MailPreviewController extends Controller
{
    /** GET /admin/mail-preview/{type} : shows an order email in the browser (local computer only) */
    public function show(string $type)
    {
        abort_unless(app()->environment('local'), 404);

        $order = Order::with('items')->latest('id')->first();
        abort_if(! $order, 404, 'Place an order first.');

        return match ($type) {
            'customer' => new OrderConfirmationMail($order),
            'admin' => new NewOrderAdminMail($order),
            default => abort(404),
        };
    }
}