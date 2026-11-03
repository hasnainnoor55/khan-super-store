<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    /** /cart */
    public function index()
    {
        ['lines' => $lines, 'notices' => $notices] = $this->cart->lines();
        $summary = $this->cart->summary($lines);

        return view('cart.index', compact('lines', 'notices', 'summary'));
    }





        /** GET /cart/whatsapp : opens WhatsApp with the CURRENT cart in a ready-made message */
    public function whatsapp(Request $request): RedirectResponse
    {
        ['lines' => $lines] = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('warning', 'Your cart is empty.');
        }

        $summary = $this->cart->summary($lines);

        return redirect()->away(WhatsApp::url(WhatsApp::cartMessage($lines, $summary, $request->user())));
    }



    

    /** POST /cart/add : { product_id, quantity } */
    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:' . CartService::MAX_PER_ITEM],
        ]);

        $product = Product::active()->find($data['product_id']);

        if (! $product) {
            return response()->json(['success' => false, 'message' => 'Sorry, this product is not available.'], 404);
        }

        if ($product->stock < 1) {
            return response()->json(['success' => false, 'message' => "Sorry, {$product->name} is out of stock."], 422);
        }

        $result = $this->cart->add($product, (int) ($data['quantity'] ?? 1));

        return $result['capped']
            ? $this->respond("Only {$result['limit']} of {$product->name} available. Your cart has {$result['quantity']}.", 'warning', ['quantity' => $result['quantity']])
            : $this->respond("{$product->name} added to your cart.", 'success', ['quantity' => $result['quantity']]);
    }

    /** PATCH /cart/{product} : { quantity } */
    public function update(Request $request, int $product): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . CartService::MAX_PER_ITEM],
        ]);

        $model = Product::active()->find($product);

        if (! $model || ! array_key_exists($product, $this->cart->raw())) {
            return response()->json(['success' => false, 'message' => 'This item is not in your cart.'], 404);
        }

        $result = $this->cart->set($model, (int) $data['quantity']);

        if ($result['quantity'] === 0) {
            return $this->respond("{$model->name} is out of stock and was removed from your cart.", 'warning');
        }

        return $result['capped']
            ? $this->respond("Only {$result['limit']} of {$model->name} available.", 'warning')
            : $this->respond();
    }

    /** DELETE /cart/{product} */
    public function remove(int $product): JsonResponse
    {
        $this->cart->remove($product);

        return $this->respond('Item removed from your cart.');
    }

    /** DELETE /cart */
    public function clear(): JsonResponse
    {
        $this->cart->clear();

        return $this->respond('Your cart has been cleared.');
    }

    /** One JSON shape for every cart action: message, badge count, totals and every line. */
    private function respond(string $message = '', string $type = 'success', array $extra = []): JsonResponse
    {
        ['lines' => $lines, 'notices' => $notices] = $this->cart->lines();
        $summary = $this->cart->summary($lines);

        if ($notices !== []) {
            $message = trim($message . ' ' . implode(' ', $notices));
            $type = 'warning';
        }

        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
            'type' => $type,
            'count' => $summary['count'],
            'summary' => $summary,
            'lines' => (object) $lines->mapWithKeys(fn ($line) => [
                $line->product->id => [
                    'quantity' => $line->quantity,
                    'total_formatted' => $line->total_formatted,
                ],
            ])->all(),
        ], $extra));
    }
}