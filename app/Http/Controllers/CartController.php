<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cartItems = $this->itemsFor($this->cartQuantities($request));

        return view('pages.cart', [
            'cartItems' => $cartItems,
            'subtotal' => $this->subtotal($cartItems),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ])['quantity'];
        $cart = $this->cartQuantities($request);
        $updatedQuantity = ($cart[$product->id] ?? 0) + $quantity;

        if ($updatedQuantity > 99) {
            throw ValidationException::withMessages([
                'quantity' => 'You can have up to 99 of this item in your cart.',
            ]);
        }

        $cart[$product->id] = $updatedQuantity;
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('pages.detail', $product)
            ->with('status', "{$product->name} was added to your cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $quantityKey = 'quantity.'.$product->id;
        $validated = $request->validate([
            $quantityKey => ['required', 'integer', 'min:1', 'max:99'],
        ], [], [$quantityKey => 'quantity']);
        $quantity = (int) $validated['quantity'][$product->id];
        $cart = $this->cartQuantities($request);

        if (! array_key_exists($product->id, $cart)) {
            return redirect()->route('pages.cart')->with('status', 'That item is no longer in your cart.');
        }

        $cart[$product->id] = $quantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('pages.cart')->with('status', 'Your cart was updated.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $this->cartQuantities($request);
        unset($cart[$product->id]);

        if ($cart === []) {
            $request->session()->forget('cart');
        } else {
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('pages.cart')->with('status', 'The item was removed from your cart.');
    }

    public function beginCheckout(Request $request): RedirectResponse
    {
        $cartItems = $this->itemsFor($this->cartQuantities($request));

        if ($cartItems === []) {
            return redirect()->route('pages.cart')->with('status', 'Add an item to your cart before checkout.');
        }

        $request->session()->put('checkout', [
            'source' => 'cart',
            'items' => $this->quantitiesFor($cartItems),
        ]);

        return redirect()->route('pages.checkout');
    }

    public function beginDirectCheckout(Request $request, Product $product): RedirectResponse
    {
        $quantity = (int) $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ])['quantity'];

        $request->session()->put('checkout', [
            'source' => 'direct',
            'items' => [$product->id => $quantity],
        ]);

        return redirect()->route('pages.checkout');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $checkout = $request->session()->get('checkout');

        if (! is_array($checkout) || ! is_array($checkout['items'] ?? null)) {
            if ($request->session()->has('order_confirmation')) {
                return view('pages.check-out', [
                    'checkoutItems' => [],
                    'subtotal' => 0,
                    'orderConfirmation' => $request->session()->get('order_confirmation'),
                ]);
            }

            return redirect()->route('pages.cart')->with('status', 'Choose items before starting checkout.');
        }

        $checkoutItems = $this->itemsFor($checkout['items']);

        if ($checkoutItems === []) {
            $request->session()->forget('checkout');

            return redirect()->route('pages.cart')->with('status', 'The selected products are no longer available.');
        }

        return view('pages.check-out', [
            'checkoutItems' => $checkoutItems,
            'subtotal' => $this->subtotal($checkoutItems),
            'orderConfirmation' => $request->session()->get('order_confirmation'),
        ]);
    }

    public function pay(CheckoutRequest $request): RedirectResponse
    {
        $checkout = $request->session()->get('checkout');

        if (! is_array($checkout) || ! is_array($checkout['items'] ?? null)) {
            return redirect()->route('pages.cart')->with('status', 'Choose items before starting checkout.');
        }

        $checkoutItems = $this->itemsFor($checkout['items']);

        if ($checkoutItems === []) {
            $request->session()->forget('checkout');

            return redirect()->route('pages.cart')->with('status', 'The selected products are no longer available.');
        }

        $orderConfirmation = [
            'number' => 'LUNE-'.Str::upper(Str::random(8)),
            'full_name' => $request->validated('full_name'),
            'payment_method' => $request->validated('payment_method'),
            'total' => $this->subtotal($checkoutItems),
        ];
        $orderHistory = $request->session()->get('order_history', []);
        $orderHistory = is_array($orderHistory) ? $orderHistory : [];
        array_unshift($orderHistory, [
            'number' => $orderConfirmation['number'],
            'full_name' => $orderConfirmation['full_name'],
            'payment_method' => $orderConfirmation['payment_method'],
            'total' => $orderConfirmation['total'],
            'placed_at' => now()->format('M j, Y \a\t g:i A'),
            'items' => array_map(fn (array $item): array => [
                'name' => $item['product']->name,
                'quantity' => $item['quantity'],
                'line_total' => $item['lineTotal'],
            ], $checkoutItems),
        ]);
        $request->session()->put('order_history', array_slice($orderHistory, 0, 20));

        if (($checkout['source'] ?? null) === 'cart') {
            $this->removePurchasedQuantities($request, $checkoutItems);
        }

        $request->session()->forget('checkout');

        return redirect()
            ->route('pages.checkout')
            ->with('order_confirmation', $orderConfirmation);
    }

    /**
     * @param  array<int|string, mixed>  $quantities
     * @return array<int, array{product: Product, quantity: int, lineTotal: float}>
     */
    private function itemsFor(array $quantities): array
    {
        $validQuantities = [];

        foreach ($quantities as $productId => $quantity) {
            if (ctype_digit((string) $productId) && (int) $productId > 0 && is_numeric($quantity) && (int) $quantity > 0) {
                $validQuantities[(int) $productId] = (int) $quantity;
            }
        }

        if ($validQuantities === []) {
            return [];
        }

        $products = Product::query()->whereKey(array_keys($validQuantities))->get()->keyBy('id');
        $items = [];

        foreach ($validQuantities as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product instanceof Product) {
                continue;
            }

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'lineTotal' => round((float) $product->price * $quantity, 2),
            ];
        }

        return $items;
    }

    /**
     * @param  array<int, array{product: Product, quantity: int, lineTotal: float}>  $items
     * @return array<int, int>
     */
    private function quantitiesFor(array $items): array
    {
        $quantities = [];

        foreach ($items as $item) {
            $quantities[$item['product']->id] = $item['quantity'];
        }

        return $quantities;
    }

    /**
     * @param  array<int, array{product: Product, quantity: int, lineTotal: float}>  $items
     */
    private function subtotal(array $items): float
    {
        return round(array_sum(array_column($items, 'lineTotal')), 2);
    }

    /**
     * @return array<int, int>
     */
    private function cartQuantities(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        if (! is_array($cart)) {
            return [];
        }

        $quantities = [];

        foreach ($cart as $productId => $quantity) {
            if (ctype_digit((string) $productId) && (int) $productId > 0 && is_numeric($quantity) && (int) $quantity > 0) {
                $quantities[(int) $productId] = (int) $quantity;
            }
        }

        return $quantities;
    }

    /**
     * @param  array<int, array{product: Product, quantity: int, lineTotal: float}>  $items
     */
    private function removePurchasedQuantities(Request $request, array $items): void
    {
        $cart = $this->cartQuantities($request);

        foreach ($items as $item) {
            $productId = $item['product']->id;
            $remainingQuantity = ($cart[$productId] ?? 0) - $item['quantity'];

            if ($remainingQuantity > 0) {
                $cart[$productId] = $remainingQuantity;
            } else {
                unset($cart[$productId]);
            }
        }

        if ($cart === []) {
            $request->session()->forget('cart');
        } else {
            $request->session()->put('cart', $cart);
        }
    }
}
