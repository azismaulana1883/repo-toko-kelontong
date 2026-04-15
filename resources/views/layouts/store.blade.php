<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Toko Kelontong' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
        <meta name="description" content="Olshop Laravel bergaya modern dengan cart, checkout, dan pembayaran Midtrans.">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        @php
            $menuCategories = \App\Models\Category::query()->orderBy('name')->get();
            $cartCount = app(\App\Services\CartService::class)->count();
            $searchProducts = \App\Models\Product::query()
                ->with(['category', 'store'])
                ->where('is_active', true)
                ->take(30)
                ->get()
                ->map(fn ($product) => [
                    'name' => $product->name,
                    'description' => $product->description,
                    'category' => $product->category?->name,
                    'store' => $product->store?->name,
                    'image_url' => $product->image_url,
                    'price' => $product->price,
                    'url' => route('products.show', $product),
                ]);

            $searchStores = \App\Models\Store::query()
                ->where('is_active', true)
                ->take(10)
                ->get()
                ->map(fn ($store) => [
                    'name' => $store->name,
                    'description' => $store->description,
                    'logo_url' => $store->logo_url,
                    'url' => route('store.show', $store),
                ]);
        @endphp

        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur">
            <div class="border-b border-slate-100 bg-[#f8faf8]">
                <div class="shell flex flex-wrap items-center justify-between gap-3 py-2 text-xs text-slate-500">
                    <div class="flex flex-wrap items-center gap-4">
                        <span>🚀 Belanja hemat tiap hari</span>
                        <span>🔥 Gratis ongkir mulai Rp150.000</span>
                        <span>🎁 Promo menarik setiap hari</span>
                    </div>
                </div>
            </div>

            <div class="shell flex flex-col gap-4 py-4 lg:flex-row lg:items-center lg:gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3">
                    <img src="{{ asset('img/logo.png') }}" alt="Toko Kelontong Logo" class="h-12 w-12 rounded-2xl shadow-lg shadow-brand-600/30 object-cover bg-white">
                    <div class="hidden sm:block">
                        <p class="font-display text-xl font-bold text-ink-900">Kelontong.</p>
                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Harian & Grosir</p>
                    </div>
                </a>

                <!-- Search -->
                <div
                    class="relative flex-1"
                    data-search-root
                    data-search-source='@json($searchProducts)'
                    data-search-stores-source='@json($searchStores)'
                >
                    <form action="{{ route('home') }}" method="GET" class="flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari produk impianmu disini..."
                            class="field h-12 flex-1 rounded-2xl"
                            autocomplete="off"
                            data-search-input
                        >
                        <button type="submit" class="btn-primary h-12 rounded-2xl px-5 sm:px-6">Cari</button>
                    </form>

                    <!-- Live search dropdown -->
                    <div
                        class="absolute left-0 right-0 top-[calc(100%+8px)] hidden rounded-[24px] border border-slate-200 bg-white p-3 shadow-[0_20px_50px_-25px_rgba(15,23,42,0.28)]"
                        data-search-results
                    >
                        <div class="max-h-[400px] overflow-y-auto" data-search-list></div>
                        <div class="hidden px-3 py-4 text-sm text-slate-500 font-medium text-center" data-search-empty>
                            Gagal menemukan toko atau produk. Coba kata kunci lainnya.
                        </div>
                    </div>
                </div>

                <!-- Navigation right -->
                <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn-secondary h-12 rounded-2xl px-4 sm:px-5" title="Seller Dashboard">
                            <svg class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    @else
                        <a href="{{ route('seller.register') }}" class="hidden md:flex h-12 items-center gap-2 px-4 text-sm font-semibold text-slate-600 hover:text-brand-600 hover:bg-brand-50 rounded-2xl transition-colors">
                           <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                           Buka Toko Gratis
                        </a>
                    @endauth
                    <a href="{{ route('orders.index') }}" class="btn-secondary h-12 rounded-2xl px-4 sm:px-5 flex items-center gap-2" title="Pesanan Saya">
                        <svg class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="hidden sm:block">Pesanan <span class="hidden lg:inline">Saya</span></span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="btn-primary h-12 rounded-2xl px-4 sm:px-5 text-white flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="hidden sm:block">Keranjang</span>
                        <span class="rounded-full bg-white text-brand-700 px-2 py-0.5 text-xs font-bold">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>

            <!-- Categories -->
            <div class="shell flex gap-2 overflow-x-auto pb-4 pt-2">
                <a href="{{ route('home') }}" class="pill {{ request('category') ? '' : 'border-brand-200 bg-brand-50 text-brand-700' }}">Semua Produk</a>
                @foreach ($menuCategories as $category)
                    <a href="{{ route('home', ['category' => $category->slug]) }}" class="pill {{ request('category') === $category->slug ? 'border-brand-200 bg-brand-50 text-brand-700' : '' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </header>

        <main class="py-8 min-h-[60vh]">
            <div class="shell">
                @if (session('status'))
                    <div class="mb-6 rounded-[20px] border border-brand-200 bg-brand-50 px-5 py-4 text-sm font-medium text-brand-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-[20px] border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
        
        <footer class="mt-10 border-t border-slate-200 bg-white py-12">
            <div class="shell flex flex-col items-center gap-4 text-center">
                <img src="{{ asset('img/logo.png') }}" alt="Toko Kelontong Logo" class="h-14 w-14 rounded-2xl object-cover bg-white shadow-sm border border-slate-100">
                <div>
                    <p class="font-display font-bold text-2xl text-ink-900">Kelontong V.1.0</p>
                    <p class="text-sm font-medium text-slate-500 mt-2">Solusi Belanja Hemat & Cepat</p>
                </div>
                <p class="text-xs font-semibold text-slate-400 mt-4">
                    &copy; {{ date('Y') }} Toko Kelontong Nusantara.
                </p>
            </div>
        </footer>
    </body>
</html>
