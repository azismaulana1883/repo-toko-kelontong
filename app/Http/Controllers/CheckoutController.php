<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Services\CartService;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function create(CartService $cart): View|RedirectResponse
    {
        if ($cart->content()->isEmpty()) {
            return redirect()->route('home')->with('status', 'Keranjang masih kosong.');
        }

        return view('checkout.index', [
            'lines' => $cart->content(),
            'subtotal' => $cart->subtotal(),
            'shippingCost' => $cart->shippingCost(),
            'total' => $cart->total(),
        ]);
    }

    public function store(Request $request, CartService $cart, MidtransService $midtrans): RedirectResponse
    {
        if ($cart->content()->isEmpty()) {
            return redirect()->route('home')->with('status', 'Keranjang masih kosong.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string', 'max:255'],
            'customer_city' => ['required', 'string', 'max:80'],
            'customer_postal_code' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        try {
            $invoice = DB::transaction(function () use ($cart, $validated, $midtrans) {
                $invoice = Invoice::create([
                    'invoice_number' => 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                    'midtrans_order_id' => 'MID-'.Str::uuid(),
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_address' => $validated['customer_address'],
                    'customer_city' => $validated['customer_city'],
                    'customer_postal_code' => $validated['customer_postal_code'],
                    'notes' => $validated['notes'] ?? null,
                    'subtotal' => $cart->subtotal(),
                    'shipping_cost' => $cart->shippingCost(),
                    'total_amount' => $cart->total(),
                    'payment_method' => 'midtrans_snap',
                    'payment_status' => 'unpaid',
                ]);

                foreach ($cart->contentByStore() as $storeId => $items) {
                    $storeSubtotal = $items->sum('line_total');
                    $storeShipping = $storeSubtotal >= 350_000 ? 0 : 18_000;

                    $order = $invoice->orders()->create([
                        'store_id' => $storeId,
                        'order_number' => $invoice->invoice_number . '-' . Str::upper(Str::random(4)),
                        'subtotal' => $storeSubtotal,
                        'shipping_cost' => $storeShipping,
                        'total_amount' => $storeSubtotal + $storeShipping,
                        'fulfillment_status' => 'pending',
                    ]);

                    foreach ($items as $item) {
                        $order->items()->create([
                            'product_id' => $item['product']->id,
                            'product_name' => $item['product']->name,
                            'product_slug' => $item['product']->slug,
                            'quantity' => $item['quantity'],
                            'unit_price' => $item['product']->price,
                            'line_total' => $item['line_total'],
                        ]);
                    }
                }

                $invoice->load('items');
                $transaction = $midtrans->createSnapTransaction($invoice);

                $invoice->update([
                    'midtrans_snap_token' => $transaction['token'] ?? null,
                    'midtrans_redirect_url' => $transaction['redirect_url'] ?? null,
                ]);

                return $invoice;
            });
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([
                'payment' => $exception->getMessage(),
            ]);
        }

        $cart->clear();

        $customerOrders = session()->get('customer_orders', []);
        if (!in_array($invoice->invoice_number, $customerOrders)) {
            session()->push('customer_orders', $invoice->invoice_number);
        }

        return redirect()
            ->route('orders.show', ['invoice' => $invoice->invoice_number, 'autopay' => 1])
            ->with('status', 'Pesanan berhasil dibuat. Popup Midtrans akan langsung dibuka untuk memilih metode pembayaran.');
    }
}
