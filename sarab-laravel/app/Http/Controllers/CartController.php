<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart page.
     */
    public function index()
    {
        $cartItems = $this->getCartItems();
        $grandTotal = 0;

        foreach ($cartItems as $item) {
            $grandTotal += $item->total;
        }

        return view('cart.index', compact('cartItems', 'grandTotal'));
    }

    private function getCartItems(): array
    {
        $cart = session()->get('cart', []);
        $cartItems = [];

        foreach ($cart as $itemId => $quantity) {
            $item = MenuItem::find($itemId);
            if ($item) {
                $item->quantity = $quantity;
                $item->total = $item->price * $quantity;
                $cartItems[] = $item;
            }
        }

        return $cartItems;
    }

    /**
     * Add an item to the cart.
     */
    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $itemId = (int) $request->input('item_id');
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = session()->get('cart', []);

        if (isset($cart[$itemId])) {
            $cart[$itemId] += $quantity;
        } else {
            $cart[$itemId] = $quantity;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart!',
            'cartCount' => array_sum($cart),
        ]);
    }

    /**
     * Update item quantity in cart.
     */
    public function update(Request $request, int $itemId): JsonResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $itemId = (int) $itemId;
        $quantity = (int) $request->input('quantity', 1);

        $cart = session()->get('cart', []);

        if ($quantity <= 0) {
            unset($cart[$itemId]);
        } else {
            $cart[$itemId] = $quantity;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated!',
            'cartCount' => array_sum($cart),
        ]);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(int $itemId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$itemId]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    /**
     * Clear the entire cart.
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'Cart cleared!');
    }

    /**
     * Get cart count for display.
     */
    public function getCount()
    {
        $cart = session()->get('cart', []);
        return response()->json(['count' => array_sum($cart)]);
    }
}
