<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        return view('cart.index', [
            'lines' => $cart->content(),
            'subtotal' => $cart->subtotal(),
            'shippingCost' => $cart->shippingCost(),
            'total' => $cart->total(),
        ]);
    }

    public function store(Request $request, Product $product, CartService $cart): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $cart->add($product, (int) ($validated['quantity'] ?? 1));

        return back()->with('status', "{$product->name} masuk ke keranjang.");
    }

    public function update(Request $request, Product $product, CartService $cart): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart->update($product, (int) $validated['quantity']);

        return back()->with('status', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(Product $product, CartService $cart): RedirectResponse
    {
        $cart->remove($product);

        return back()->with('status', "{$product->name} dihapus dari keranjang.");
    }
}
