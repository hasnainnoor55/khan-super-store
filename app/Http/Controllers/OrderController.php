<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** GET /my-orders */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Only a known status is accepted from the URL
        $status = is_string($request->query('status')) && array_key_exists($request->query('status'), Order::STATUSES)
            ? $request->query('status')
            : null;

        $orders = $user->orders()
            ->with('items')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        // How many orders in each status (for the filter chips)
        $counts = $user->orders()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('orders.index', compact('orders', 'status', 'counts'));
    }

    /**
     * GET /my-orders/{orderNumber}
     * The query starts from the logged-in user's own orders, so someone else's
     * order simply gives a 404 (we never even confirm that it exists).
     */
    public function show(Request $request, string $orderNumber): View
    {
        $order = $request->user()->orders()
            ->with('items.product')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}