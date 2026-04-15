@extends('layouts.store', ['title' => 'Checkout | Toko Kelontong'])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1fr_390px]">
        <div class="glass-card p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Checkout</p>
            <h1 class="mt-2 font-display text-3xl font-bold text-ink-950">Lengkapi data pengiriman dan pilih pembayaran via Midtrans</h1>

            <form action="{{ route('checkout.store') }}" method="POST" class="mt-8 grid gap-5 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="field" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="field" required>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">No. HP</label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="field" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Alamat</label>
                    <textarea name="customer_address" rows="4" class="field" required>{{ old('customer_address') }}</textarea>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Kota</label>
                    <select name="customer_city" id="customer_city" required>
                        <option value="">Pilih Kota...</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Kode pos</label>
                    <input type="text" name="customer_postal_code" value="{{ old('customer_postal_code') }}" class="field" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Catatan untuk toko</label>
                    <textarea name="notes" rows="3" class="field" placeholder="Opsional">{{ old('notes') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-primary w-full">Buat Pesanan & Buka Pilihan Pembayaran</button>
                </div>
            </form>
        </div>

        <aside class="glass-card h-fit p-6">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Pesanan Kamu</p>
            <div class="mt-6 space-y-4">
                @foreach ($lines as $line)
                    <div class="flex gap-3">
                        <img src="{{ $line['product']->image_url }}" alt="{{ $line['product']->name }}" class="h-16 w-16 rounded-2xl object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-slate-900">{{ $line['product']->name }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $line['quantity'] }} x {{ \Illuminate\Support\Number::currency($line['product']->price, in: 'IDR', locale: 'id') }}</p>
                            <p class="mt-1 flex items-center text-[11px] font-semibold text-brand-600 uppercase tracking-wide">
                                <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                {{ $line['product']->store->name ?? 'Toko' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 space-y-3 border-t border-slate-200 pt-5 text-sm text-slate-600">
                <div class="flex items-center justify-between">
                    <span>Subtotal</span>
                    <span>{{ \Illuminate\Support\Number::currency($subtotal, in: 'IDR', locale: 'id') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Ongkir</span>
                    <span>{{ $shippingCost > 0 ? \Illuminate\Support\Number::currency($shippingCost, in: 'IDR', locale: 'id') : 'Gratis' }}</span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-200 pt-3 text-base font-bold text-slate-950">
                    <span>Total</span>
                    <span>{{ \Illuminate\Support\Number::currency($total, in: 'IDR', locale: 'id') }}</span>
                </div>
            </div>

            <div class="mt-6 rounded-[24px] bg-slate-950 p-5 text-sm text-white/80">
                Setelah klik tombol checkout, Midtrans Snap akan terbuka otomatis untuk memilih metode pembayaran seperti Alfamart, Indomaret, Virtual Account, QRIS, GoPay, ShopeePay, kartu, dan metode lain yang aktif di dashboard Midtrans kamu.
            </div>
        </aside>
    </section>

    <!-- Tom Select for Searchable Options -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <style>
        .ts-control {
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            padding: 0.75rem 1.25rem !important;
            font-size: 0.875rem !important;
            color: #0f172a !important;
            background-color: white !important;
            min-height: 3rem !important;
            box-shadow: none !important;
            transition: all 0.2s;
        }
        .ts-control.focus {
            border-color: #059669 !important; /* brand color match */
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1) !important;
        }
        .ts-control > input {
            font-size: 0.875rem !important;
        }
        .ts-dropdown {
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            overflow: hidden !important;
            box-shadow: 0 20px 50px -25px rgba(15,23,42,0.28) !important;
            padding: 0.5rem !important;
            margin-top: 0.5rem !important;
        }
        .ts-dropdown .option {
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            font-size: 0.875rem !important;
            color: #475569 !important;
            cursor: pointer;
        }
        .ts-dropdown .option.active, .ts-dropdown .option:hover {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            font-weight: 500;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('/kota.json')
                .then(response => response.json())
                .then(cities => {
                    const selectEl = document.getElementById('customer_city');
                    const oldCity = "{{ old('customer_city') }}";
                    
                    cities.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city;
                        option.textContent = city;
                        if (city === oldCity) {
                            option.selected = true;
                        }
                        selectEl.appendChild(option);
                    });

                    new TomSelect(selectEl, {
                        create: false,
                        placeholder: "Ketik untuk mencari kota...",
                        maxOptions: 50,
                    });
                })
                .catch(error => console.error('Error loading cities:', error));
        });
    </script>
@endsection
