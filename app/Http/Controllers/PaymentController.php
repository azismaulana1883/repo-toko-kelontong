<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->isValidSignature($payload)) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $invoice = Invoice::query()->where('midtrans_order_id', $payload['order_id'] ?? null)->firstOrFail();
        $paymentStatus = $midtrans->normalizePaymentStatus($payload);

        $invoice->update([
            'payment_status' => $paymentStatus,
            'midtrans_transaction_id' => $payload['transaction_id'] ?? $invoice->midtrans_transaction_id,
            'payment_payload' => $payload,
            'paid_at' => $paymentStatus === 'paid' ? Carbon::now() : $invoice->paid_at,
        ]);

        if ($paymentStatus === 'paid') {
            $invoice->orders()->update([
                'fulfillment_status' => 'processing',
            ]);
        }

        return response()->json(['message' => 'Notification processed.']);
    }

    public function finish(Request $request): RedirectResponse
    {
        return redirect()
            ->route('orders.show', $request->string('invoice')->toString())
            ->with('status', 'Pembayaran selesai. Status transaksi akan diperbarui otomatis saat Midtrans mengirim notifikasi.');
    }

    public function unfinish(Request $request): RedirectResponse
    {
        return redirect()
            ->route('orders.show', $request->string('invoice')->toString())
            ->with('status', 'Pembayaran belum selesai. Kamu bisa melanjutkannya kapan saja dari halaman pesanan.');
    }

    public function error(Request $request): RedirectResponse
    {
        return redirect()
            ->route('orders.show', $request->string('invoice')->toString())
            ->with('status', 'Terjadi kendala saat memproses pembayaran. Silakan coba lagi.');
    }
}
