@extends('layouts.store', ['title' => 'Keranjang | Toko Kelontong'])

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="glass-card p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Cart</p>
                    <h1 class="mt-2 font-display text-3xl font-bold text-ink-950">Keranjang belanja kamu</h1>
                </div>
                <a href="{{ route('home') }}" class="btn-secondary">Tambah Produk</a>
            </div>

            <div class="mt-8 space-y-5">
                @forelse ($lines as $line)
                    <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200 bg-white p-4 sm:flex-row">
                        <img src="{{ $line['product']->image_url }}" alt="{{ $line['product']->name }}" class="h-28 w-full rounded-3xl object-cover sm:w-32">
                        <div class="flex-1">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="flex items-center text-xs font-semibold uppercase tracking-widest text-brand-600">
                                        <span class="inline-flex shrink-0 items-center rounded bg-brand-50 px-2 py-0.5 mr-2 text-[10px]">
                                            <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                            {{ $line['product']->store->name ?? 'Toko' }}
                                        </span>
                                        <span class="tracking-[0.3em]">{{ $line['product']->category->name }}</span>
                                    </p>
                                    <a href="{{ route('products.show', $line['product']) }}" class="mt-2 block text-lg font-semibold text-slate-900">{{ $line['product']->name }}</a>
                                    <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Number::currency($line['product']->price, in: 'IDR', locale: 'id') }} per item</p>
                                </div>
                                <p class="text-lg font-bold text-slate-950">{{ \Illuminate\Support\Number::currency($line['line_total'], in: 'IDR', locale: 'id') }}</p>
                            </div>

                            <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <form action="{{ route('cart.update', $line['product']) }}" method="POST" class="flex items-center gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" min="0" max="{{ $line['product']->stock }}" value="{{ $line['quantity'] }}" class="field w-24">
                                    <button type="submit" class="btn-secondary">Update</button>
                                </form>

                                <form action="{{ route('cart.destroy', $line['product']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-rose-500">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[28px] border border-dashed border-slate-300 bg-slate-50 p-10 text-center">
                        <p class="text-lg font-semibold text-slate-900">Keranjang masih kosong.</p>
                        <p class="mt-2 text-sm text-slate-500">Pilih produk favoritmu dulu, nanti checkout-nya bisa langsung pakai Midtrans.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="glass-card h-fit p-6">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Ringkasan</p>
            <div class="mt-6 space-y-4 text-sm text-slate-600">
                <div class="flex items-center justify-between">
                    <span>Subtotal</span>
                    <span>{{ \Illuminate\Support\Number::currency($subtotal, in: 'IDR', locale: 'id') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span>Ongkir</span>
                    <span>{{ $shippingCost > 0 ? \Illuminate\Support\Number::currency($shippingCost, in: 'IDR', locale: 'id') : 'Gratis' }}</span>
                </div>
                <div class="border-t border-slate-200 pt-4 text-base font-bold text-slate-950">
                    <div class="flex items-center justify-between">
                        <span>Total</span>
                        <span>{{ \Illuminate\Support\Number::currency($total, in: 'IDR', locale: 'id') }}</span>
                    </div>
                </div>
            </div>

            <a href="{{ $lines->isNotEmpty() ? route('checkout.create') : route('home') }}" class="btn-primary mt-6 w-full">
                {{ $lines->isNotEmpty() ? 'Lanjut Checkout' : 'Belanja Dulu' }}
            </a>

            <p class="mt-4 text-xs leading-6 text-slate-500">
                Gratis ongkir otomatis untuk transaksi di atas Rp350.000.
            </p>
        </aside>
    </section>
@endsection
