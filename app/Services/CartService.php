<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'store_cart';

    public function content(): Collection
    {
        $cart = collect(Session::get(self::SESSION_KEY, []));

        if ($cart->isEmpty()) {
            return collect();
        }

        $products = Product::query()
            ->with(['category', 'store'])
            ->whereIn('id', $cart->keys())
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return $cart
            ->map(function (array $item, string $productId) use ($products): ?array {
                $product = $products->get((int) $productId);

                if (! $product || $product->stock <= 0) {
                    return null;
                }

                $quantity = min($item['quantity'], $product->stock);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    public function contentByStore(): Collection
    {
        return $this->content()->groupBy(function ($item) {
            return $item['product']->store_id;
        });
    }

    public function add(Product $product, int $quantity = 1): void
    {
        if ($product->stock <= 0) {
            return;
        }

        $cart = Session::get(self::SESSION_KEY, []);
        $existingQuantity = $cart[$product->id]['quantity'] ?? 0;

        $cart[$product->id] = [
            'quantity' => min($existingQuantity + $quantity, $product->stock),
        ];

        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(Product $product, int $quantity): void
    {
        if ($quantity <= 0 || $product->stock <= 0) {
            $this->remove($product);

            return;
        }

        $cart = Session::get(self::SESSION_KEY, []);
        $cart[$product->id] = [
            'quantity' => min($quantity, $product->stock),
        ];

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(Product $product): void
    {
        $cart = Session::get(self::SESSION_KEY, []);
        unset($cart[$product->id]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return $this->content()->sum('quantity');
    }

    public function subtotal(): int
    {
        return $this->content()->sum('line_total');
    }

    public function shippingCost(): int
    {
        $totalShipping = 0;
        foreach ($this->contentByStore() as $storeId => $items) {
            $storeSubtotal = $items->sum('line_total');
            $totalShipping += ($storeSubtotal >= 350_000 ? 0 : 18_000);
        }
        return $totalShipping;
    }

    public function total(): int
    {
        return $this->subtotal() + $this->shippingCost();
    }
}
