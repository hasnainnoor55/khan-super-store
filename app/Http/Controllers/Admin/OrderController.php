<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** GET /admin/orders */
    public function index(Request $request): View
    {
        // Only safe, known values are taken from the URL
        $status = is_string($request->query('status')) && array_key_exists($request->query('status'), Order::STATUSES)
            ? $request->query('status')
            : null;

        $search = is_string($request->query('search')) ? Str::limit(trim($request->query('search')), 60, '') : '';
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));

        $base = Order::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';

                $q->where(function ($q) use ($like) {
                    $q->where('order_number', 'like', $like)
                        ->orWhere('customer_name', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));

        // "items_sum_quantity" = total units in the order (shown in the Items column)
        $orders = (clone $base)
            ->withSum('items', 'quantity')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Total value of the orders that match (cancelled orders are not sales)
        $matchedSales = (float) (clone $base)->where('status', '<>', Order::STATUS_CANCELLED)->sum('total');

        // Counts for the status chips (always for ALL orders)
        $counts = Order::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'status', 'search', 'from', 'to', 'matchedSales', 'counts'));
    }

    /** GET /admin/orders/{orderNumber} */
    public function show(string $orderNumber): View
    {
        $order = Order::with(['items.product', 'user'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('admin.orders.show', compact('order'));
    }

    /** PATCH /admin/orders/{orderNumber}/status */
    public function updateStatus(Request $request, string $orderNumber): RedirectResponse
    {
        $new = (string) $request->input('status');

        if (! array_key_exists($new, Order::STATUSES)) {
            return back()->with('error', 'Please choose a valid status.');
        }

        // Everything in one transaction, with the order row locked, so two admins
        // can never change (or cancel) the same order at the same time.
        $result = DB::transaction(function () use ($orderNumber, $new) {
            $order = Order::with('items')->where('order_number', $orderNumber)->lockForUpdate()->firstOrFail();

            if ($order->isFinal()) {
                return ['ok' => false, 'message' => 'A ' . strtolower($order->status_label) . ' order can no longer be changed.'];
            }

            if ($new === $order->status) {
                return ['ok' => false, 'message' => 'This order already has that status.'];
            }

            if ($new === Order::STATUS_CANCELLED) {
                // Put the stock back and take the sale off the "popular" counter
                foreach ($order->items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }

                    DB::table('products')->where('id', $item->product_id)->update([
                        'stock' => DB::raw('stock + ' . (int) $item->quantity),
                        'sold_count' => DB::raw('GREATEST(sold_count - ' . (int) $item->quantity . ', 0)'),
                        'updated_at' => now(),
                    ]);
                }
            } elseif (! in_array($new, $order->forwardStatuses(), true)) {
                return ['ok' => false, 'message' => 'An order can only move forward to the next steps.'];
            }

            $order->update(['status' => $new]);

            return ['ok' => true, 'message' => "Order {$order->order_number} is now " . Order::STATUSES[$new] . '.'];
        });

        return redirect()
            ->route('admin.orders.show', $orderNumber)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /** Accepts only a real date like 2026-10-04. */
    private function date(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) && strtotime($value) !== false
            ? $value
            : null;
    }
}