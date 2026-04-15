<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $customerOrders = session()->get('customer_orders', []);

        $invoices = Invoice::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('invoice_number', $search)
                      ->orWhere('customer_email', $search)
                      ->orWhere('customer_phone', $search);
            })
            ->when($search === '', function ($query) use ($customerOrders) {
                if (empty($customerOrders)) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->whereIn('invoice_number', $customerOrders);
                }
            })
            ->latest()
            ->get();

        return view('orders.index', [
            'invoices' => $invoices,
            'search' => $search,
        ]);
    }

    public function show(Invoice $invoice): View
    {
        return view('orders.show', [
            'invoice' => $invoice->load('orders.items', 'orders.store'),
        ]);
    }
}
