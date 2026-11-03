<?php

namespace App\Http\Controllers;

use App\Events\OrderPlaced;
use App\Exceptions\CheckoutException;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders)
    {
    }

    /** GET /checkout */
    public function index(Request $request): View|RedirectResponse
    {
        ['lines' => $lines, 'notices' => $notices] = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('warning', $notices ? implode(' ', $notices) : 'Your cart is empty. Please add some products before checkout.');
        }

        // One-time token: this form can place an order only once
        $token = (string) Str::uuid();
        Cache::put($this->tokenKey($request), $token, now()->addHours(2));

        return view('checkout.index', [
            'user' => $request->user(),
            'lines' => $lines,
            'notices' => $notices,
            'summary' => $this->cart->summary($lines),
            'token' => $token,
        ]);
    }

    /** POST /checkout : creates the real order */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Only one checkout per customer at a time
        $lock = Cache::lock('checkout:lock:' . $user->id, 20);

        try {
            $lock->block(5);
        } catch (LockTimeoutException) {
            return redirect()->route('checkout.index')
                ->withInput($request->except('checkout_token'))
                ->with('warning', 'Your order is already being processed. Please wait a moment.');
        }

        try {
            // Same form sent twice (double click, back button): never create a second order
            $savedToken = Cache::get($this->tokenKey($request));

            if (! $savedToken || ! hash_equals((string) $savedToken, (string) $request->input('checkout_token'))) {
                if ($number = Cache::get($this->lastOrderKey($request))) {
                    $this->cart->clear();

                    return redirect()->route('checkout.success', $number);
                }

                return redirect()->route('checkout.index')
                    ->withInput($request->except('checkout_token'))
                    ->with('warning', 'This checkout page has expired. Please review your order and place it again.');
            }

            // Clean the cart first (removes unavailable items, limits quantities to stock)
            ['lines' => $lines, 'notices' => $notices] = $this->cart->lines();

            if ($lines->isEmpty()) {
                return redirect()->route('cart.index')
                    ->with('warning', $notices ? implode(' ', $notices) : 'Your cart is empty. Please add some products before checkout.');
            }

            if ($notices !== []) {
                return redirect()->route('checkout.index')
                    ->withInput($request->except('checkout_token'))
                    ->with('warning', implode(' ', $notices) . ' Please review your order and place it again.');
            }

            // The real order
            try {
                $order = $this->orders->place($user, $request->validated());
            } catch (CheckoutException $e) {
                return redirect()->route('checkout.index')
                    ->withInput($request->except('checkout_token'))
                    ->with('warning', $e->getMessage() . ' Please review your order.');
            }

            Cache::forget($this->tokenKey($request));
            Cache::put($this->lastOrderKey($request), $order->order_number, now()->addMinutes(10));

            $this->cart->clear();

            if ($request->boolean('save_details')) {
                $user->update($request->safe()->only(['phone', 'address', 'area', 'city']));
            }

            event(new OrderPlaced($order));

            return redirect()->route('checkout.success', $order->order_number);
        } finally {
            $lock->release();
        }
    }

    /** GET /order-confirmation/{orderNumber} : only the owner can open it */
    public function success(Request $request, string $orderNumber): View
    {
        $order = Order::with(['items'])
            ->where('order_number', $orderNumber)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }

    private function tokenKey(Request $request): string
    {
        return 'checkout:token:' . $request->user()->id;
    }

    private function lastOrderKey(Request $request): string
    {
        return 'checkout:last:' . $request->user()->id;
    }
}