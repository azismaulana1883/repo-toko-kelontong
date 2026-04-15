<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function createSnapTransaction(Invoice $invoice): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $clientKey = (string) config('services.midtrans.client_key');
        $apiUrl = (string) config('services.midtrans.api_url');

        if ($serverKey === '' || $clientKey === '') {
            throw new RuntimeException('MIDTRANS_CLIENT_KEY dan MIDTRANS_SERVER_KEY belum diisi di file .env.');
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $invoice->midtrans_order_id,
                'gross_amount' => $invoice->total_amount,
            ],
            'customer_details' => [
                'first_name' => $invoice->customer_name,
                'email' => $invoice->customer_email,
                'phone' => $invoice->customer_phone,
                'billing_address' => [
                    'address' => $invoice->customer_address,
                    'city' => $invoice->customer_city,
                    'postal_code' => $invoice->customer_postal_code,
                    'country_code' => 'IDN',
                ],
                'shipping_address' => [
                    'address' => $invoice->customer_address,
                    'city' => $invoice->customer_city,
                    'postal_code' => $invoice->customer_postal_code,
                    'country_code' => 'IDN',
                ],
            ],
            'item_details' => $invoice->items
                ->map(fn ($item) => [
                    'id' => 'PRD-' . $item->product_id,
                    'price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'name' => Str::limit($item->product_name, 45, ''),
                ])
                ->push([
                    'id' => 'shipping',
                    'price' => $invoice->shipping_cost,
                    'quantity' => 1,
                    'name' => 'Total Biaya Pengiriman',
                ])
                ->filter(fn ($item) => $item['price'] > 0)
                ->values()
                ->all(),
            'callbacks' => [
                'finish' => route('payments.finish', ['invoice' => $invoice->invoice_number]),
                'unfinish' => route('payments.unfinish', ['invoice' => $invoice->invoice_number]),
                'error' => route('payments.error', ['invoice' => $invoice->invoice_number]),
            ],
        ];

        try {
            return Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->post($apiUrl, $payload)
                ->throw()
                ->json();
        } catch (RequestException $exception) {
            $message = Arr::get($exception->response?->json(), 'error_messages.0')
                ?? Arr::get($exception->response?->json(), 'status_message')
                ?? 'Gagal membuat transaksi Midtrans.';

            throw new RuntimeException($message, previous: $exception);
        }
    }

    public function isValidSignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');

        if ($serverKey === '') {
            return false;
        }

        $signature = hash(
            'sha512',
            ($payload['order_id'] ?? '')
            .($payload['status_code'] ?? '')
            .($payload['gross_amount'] ?? '')
            .$serverKey
        );

        return hash_equals($signature, (string) ($payload['signature_key'] ?? ''));
    }

    public function normalizePaymentStatus(array $payload): string
    {
        $transactionStatus = $payload['transaction_status'] ?? 'pending';
        $fraudStatus = $payload['fraud_status'] ?? null;

        return match (true) {
            $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'paid',
            $transactionStatus === 'settlement' => 'paid',
            $transactionStatus === 'pending' => 'pending',
            in_array($transactionStatus, ['deny', 'failure'], true) => 'failed',
            in_array($transactionStatus, ['cancel', 'expire'], true) => 'cancelled',
            $transactionStatus === 'refund' => 'refunded',
            default => 'pending',
        };
    }
}
