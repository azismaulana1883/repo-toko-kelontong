@extends('layouts.store', ['title' => 'Pesanan '.$invoice->invoice_number.' | Toko Kelontong'])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1fr_390px]">
        <div class="glass-card p-6 sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Order Detail</p>
                    <h1 class="mt-2 font-display text-3xl font-bold text-ink-950">{{ $invoice->invoice_number }}</h1>
                    <p class="mt-2 text-sm text-slate-500">Dibuat pada {{ $invoice->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="rounded-[24px] px-4 py-3 text-sm font-semibold {{ $invoice->payment_status === 'paid' ? 'bg-brand-50 text-brand-700' : 'bg-amber-50 text-amber-700' }}">
                    Status pembayaran: {{ str($invoice->payment_status)->headline() }}
                </div>
            </div>

            <div class="mt-8 grid gap-5 rounded-[28px] bg-slate-950 p-5 text-white sm:grid-cols-2">
                <div>
                    <p class="text-sm text-white/60">Pembeli</p>
                    <p class="mt-2 font-semibold">{{ $invoice->customer_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-white/60">Email</p>
                    <p class="mt-2 font-semibold">{{ $invoice->customer_email }}</p>
                </div>
            </div>

            <div class="mt-8 rounded-[28px] border border-slate-200 bg-white p-5">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Alamat Pengiriman</p>
                <p class="mt-4 leading-7 text-slate-700">
                    {{ $invoice->customer_address }}<br>
                    {{ $invoice->customer_city }}, {{ $invoice->customer_postal_code }}<br>
                    {{ $invoice->customer_phone }}
                </p>
                @if ($invoice->notes)
                    <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm text-slate-600">
                        Catatan: {{ $invoice->notes }}
                    </div>
                @endif
            </div>

            @foreach ($invoice->orders as $storeOrder)
                <div class="mt-8">
                    <div class="flex items-center gap-3">
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Pesanan dari {{ $storeOrder->store->name ?? 'Toko' }}</p>
                        <span class="bg-blue-50 text-blue-800 border border-blue-200 text-xs px-2.5 py-0.5 rounded-full font-semibold">{{ str($storeOrder->fulfillment_status)->headline() }}</span>
                    </div>
                    <div class="mt-4 space-y-4">
                        @foreach ($storeOrder->items as $item)
                            <div class="flex items-center justify-between gap-4 rounded-[24px] border border-slate-200 bg-white px-4 py-4">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $item->quantity }} x {{ \Illuminate\Support\Number::currency($item->unit_price, in: 'IDR', locale: 'id') }}</p>
                                </div>
                                <p class="font-bold text-slate-950">{{ \Illuminate\Support\Number::currency($item->line_total, in: 'IDR', locale: 'id') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            
        </div>

        <aside class="glass-card h-fit p-6">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Pembayaran</p>
            <div class="mt-6 space-y-3 text-sm text-slate-600">
                <div class="flex items-center justify-between">
                    <span>Subtotal</span>
                    <span>{{ \Illuminate\Support\Number::currency($invoice->subtotal, in: 'IDR', locale: 'id') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Ongkir Keseluruhan</span>
                    <span>{{ $invoice->shipping_cost > 0 ? \Illuminate\Support\Number::currency($invoice->shipping_cost, in: 'IDR', locale: 'id') : 'Gratis' }}</span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-200 pt-3 text-base font-bold text-slate-950">
                    <span>Total Bayar</span>
                    <span>{{ \Illuminate\Support\Number::currency($invoice->total_amount, in: 'IDR', locale: 'id') }}</span>
                </div>
            </div>

            @if ($invoice->payment_status !== 'paid' && $invoice->midtrans_snap_token)
                <div class="mt-6 rounded-[24px] bg-amber-50 p-4 text-sm text-amber-800">
                    Pilih metode pembayaran langsung dari popup Midtrans Snap. Opsi yang muncul mengikuti channel yang aktif di akun Midtrans kamu, termasuk pembayaran retail seperti Alfamart jika diaktifkan.
                </div>
                <button
                    type="button"
                    id="pay-button"
                    data-snap-token="{{ $invoice->midtrans_snap_token }}"
                    class="btn-primary mt-6 w-full"
                >
                    Bayar Sekarang
                </button>
                <a href="{{ $invoice->midtrans_redirect_url }}" target="_blank" rel="noreferrer" class="btn-secondary mt-3 w-full">
                    Buka di Halaman Midtrans
                </a>
            @else
                <div class="mt-6 rounded-[24px] bg-brand-50 p-5 text-sm text-brand-800">
                    Pembayaran telah diterima. Tim toko bisa lanjut proses fulfillment pesanan ini.
                </div>
            @endif

            <div class="mt-6 rounded-[24px] bg-slate-950 p-5 text-sm text-white/75">
                Midtrans order id: <span class="font-semibold text-white">{{ $invoice->midtrans_order_id }}</span>
            </div>
        </aside>
    </section>

    @if ($invoice->payment_status !== 'paid' && $invoice->midtrans_snap_token)
        <script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            const payButton = document.getElementById('pay-button');
            const openSnap = () => {
                if (!payButton) {
                    return;
                }

                window.snap.pay(payButton.dataset.snapToken, {
                    onSuccess: () => window.location.href = @json(route('payments.finish', ['invoice' => $invoice->invoice_number])),
                    onPending: () => window.location.href = @json(route('payments.unfinish', ['invoice' => $invoice->invoice_number])),
                    onError: () => window.location.href = @json(route('payments.error', ['invoice' => $invoice->invoice_number])),
                    onClose: () => {}
                });
            };

            payButton?.addEventListener('click', openSnap);

            if (@json(request()->boolean('autopay'))) {
                window.addEventListener('load', () => {
                    setTimeout(openSnap, 250);
                });
            }
        </script>
    @endif
@endsection
