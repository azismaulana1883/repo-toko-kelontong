@extends('layouts.store', ['title' => $product->name.' | Toko Kelontong'])

@section('content')
    <section class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="glass-card overflow-hidden">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full min-h-[360px] w-full object-cover">
        </div>

        <div class="glass-card p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3">
                <span class="pill">{{ $product->category->name }}</span>
                @if ($product->badge)
                    <span class="pill border-brand-200 text-brand-700">{{ $product->badge }}</span>
                @endif
            </div>
            <h1 class="mt-5 font-display text-4xl font-bold text-ink-950">{{ $product->name }}</h1>
            <p class="mt-4 text-base leading-8 text-slate-600">{{ $product->description }}</p>

            <div class="mt-6 flex flex-wrap items-end gap-3">
                <p class="text-3xl font-bold text-slate-950">{{ \Illuminate\Support\Number::currency($product->price, in: 'IDR', locale: 'id') }}</p>
                @if ($product->compare_price)
                    <p class="text-lg text-slate-400 line-through">{{ \Illuminate\Support\Number::currency($product->compare_price, in: 'IDR', locale: 'id') }}</p>
                @endif
            </div>

            <div class="mt-6 grid gap-4 rounded-[28px] bg-slate-950 p-5 text-white sm:grid-cols-3">
                <div>
                    <p class="text-sm text-white/60">Rating</p>
                    <p class="mt-2 text-xl font-bold">{{ $product->rating }}/5.0</p>
                </div>
                <div>
                    <p class="text-sm text-white/60">Terjual</p>
                    <p class="mt-2 text-xl font-bold">{{ number_format($product->sold_count) }}</p>
                </div>
                <div>
                    <p class="text-sm text-white/60">Stok</p>
                    <p class="mt-2 text-xl font-bold">{{ $product->stock }}</p>
                </div>
            </div>

            <form action="{{ route('cart.store', $product) }}" method="POST" class="mt-8 flex flex-col gap-4 sm:flex-row">
                @csrf
                <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="field sm:max-w-28">
                <button type="submit" class="btn-primary flex-1">Tambah ke Keranjang</button>
            </form>
        </div>
    </section>

    <section class="mt-10">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-brand-600">Produk Serupa</p>
                <h2 class="mt-2 font-display text-2xl font-bold text-ink-950">Masih satu vibe, cocok dibeli sekalian</h2>
            </div>
            <a href="{{ route('home') }}" class="btn-secondary">Kembali ke katalog</a>
        </div>

        <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($relatedProducts as $relatedProduct)
                <article class="glass-card overflow-hidden">
                    <img src="{{ $relatedProduct->image_url }}" alt="{{ $relatedProduct->name }}" class="h-48 w-full object-cover">
                    <div class="p-5">
                        <a href="{{ route('products.show', $relatedProduct) }}" class="text-lg font-semibold text-slate-900 hover:text-brand-700">{{ $relatedProduct->name }}</a>
                        <p class="mt-3 text-sm text-slate-600">{{ \Illuminate\Support\Number::currency($relatedProduct->price, in: 'IDR', locale: 'id') }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
