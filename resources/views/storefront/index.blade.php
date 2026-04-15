@extends('layouts.store')

@section('content')
    <!-- Hero Section -->
    @if (!request('search') && !request('category'))
        <!-- Running Text Promo Banner -->
        <div class="group relative overflow-hidden rounded-[20px] bg-gradient-to-r from-brand-500 via-emerald-400 to-brand-600 p-[2px] mb-8 shadow-xl shadow-brand-500/20">
            <div class="relative overflow-hidden rounded-[18px] bg-white/10 backdrop-blur-xl">
                <!-- Add absolute gradient masks at the edges for a fade effect -->
                <div class="absolute inset-y-0 left-0 z-10 w-16 bg-gradient-to-r from-brand-600 to-transparent"></div>
                <div class="absolute inset-y-0 right-0 z-10 w-16 bg-gradient-to-l from-brand-600 to-transparent"></div>

                <div class="flex w-[200%] whitespace-nowrap py-3.5 text-[15px] font-bold tracking-wide text-white animate-marquee hover:[animation-play-state:paused] cursor-pointer" style="width: max-content;">
                    <!-- First set of items -->
                    <div class="flex items-center space-x-8 px-4">
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">🔥</span> FLASH SALE: Diskon spesial 50% untuk kebutuhan dapur Anda!</span>
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">🚚</span> GRATIS ONGKIR SEPUASNYA tanpa minimum belanja lho!</span>
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">⚡</span> SUPER CEPAT: Belanjaan diantar dalam 2 jam sampai rumah.</span>
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">🎉</span> CASHBACK 10% untuk pembeli pertama. Yuk Checkout Sekarang!</span>
                    </div>
                    <!-- Duplicate for infinite seamless scroll -->
                    <div class="flex items-center space-x-8 px-4" aria-hidden="true">
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">🔥</span> FLASH SALE: Diskon spesial 50% untuk kebutuhan dapur!</span>
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">🚚</span> GRATIS ONGKIR SEPUASNYA tanpa minimum belanja lho!</span>
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">⚡</span> SUPER CEPAT: Belanjaan diantar dalam 2 jam sampai rumah.</span>
                        <span class="flex items-center gap-2.5 shadow-sm rounded-full bg-white/20 px-5 py-2 hover:bg-white/30 transition-colors"><span class="text-xl drop-shadow-md">🎉</span> CASHBACK 10% untuk pembeli pertama. Yuk Checkout Sekarang!</span>
                    </div>
                </div>
            </div>
        </div>

        <section class="glass-card mb-12 flex flex-col items-center justify-center p-8 text-center sm:p-16 lg:p-20 relative overflow-hidden bg-gradient-to-br from-[#f8faf8] to-[#eefcf6]">
            <!-- Overlay -->
            <div class="absolute inset-0 bg-white/90 backdrop-blur-sm"></div>
            
            <div class="relative z-10 w-full max-w-2xl">
                <div class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-semibold text-brand-700 tracking-wide uppercase mb-6 shadow-sm">
                    ✨ Koleksi Produk Terkini
                </div>
                
                <h1 class="section-title text-4xl sm:text-5xl lg:text-6xl tracking-tight leading-[1.1] mb-6">
                    Penuhi kebutuhan harian <span class="text-brand-600">tanpa repot.</span>
                </h1>
                
                <p class="text-lg text-slate-600 font-medium mb-8">
                    Pesan langsung dari kenyamanan sofa Anda. Semua hemat, pengiriman super cepat dan pasti amanah.
                </p>
                
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="#catalog" class="btn-primary rounded-full px-8 py-4 shadow-lg shadow-brand-500/30">
                        Mulai Belanja
                    </a>
                    
                    <div class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-6 py-4 shadow-sm text-sm font-bold text-slate-700">
                        <svg class="h-5 w-5 text-brand-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Produk Dijamin Asli
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section id="catalog" class="pt-4">
        <!-- Section Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between border-b border-slate-200 pb-5 mb-8">
            <div>
                @if (request('search') || request('category'))
                    <h2 class="section-title">Hasil Pencarian</h2>
                    <p class="mt-2 text-sm text-slate-500 font-medium tracking-wide">
                        Menampilkan {{ $products->total() }} produk.
                    </p>
                @else
                    <h2 class="section-title text-[28px]">Katalog Spesial Kami</h2>
                    <p class="mt-2 text-sm text-slate-500 font-medium tracking-wide">
                        Penawaran terbaik dan gratis ongkir setiap hari.
                    </p>
                @endif
            </div>
            
            @if (request('search') || request('category'))
                <a href="{{ route('home') }}" class="btn-secondary rounded-full border-rose-200 bg-rose-50 text-rose-600 hover:border-rose-300 hover:text-rose-700">
                    Reset Filter
                </a>
            @endif
        </div>

        <!-- Product Grid -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($products as $product)
                <article class="market-card flex flex-col group relative bg-white">
                    <a href="{{ route('products.show', $product) }}" class="block relative aspect-[4/3] bg-slate-100 overflow-hidden">
                        <img 
                            src="{{ $product->image_url ?: 'https://via.placeholder.com/400x300?text=No+Image' }}" 
                            alt="{{ $product->name }}" 
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                        >
                        @if ($product->badge)
                            <span class="absolute left-3 top-3 rounded-full bg-white px-3 py-1.5 text-[10px] font-bold text-brand-700 uppercase tracking-widest shadow-sm">
                                {{ $product->badge }}
                            </span>
                        @endif
                    </a>
                    
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center gap-2 mb-2 w-full truncate">
                            <span class="inline-flex shrink-0 items-center rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">
                                <svg class="mr-1 h-3 w-3 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                {{ $product->store->name ?? 'Toko' }}
                            </span>
                            <span class="truncate text-[10px] font-bold uppercase tracking-widest text-slate-400">
                                {{ $product->category->name ?? 'Kategori' }}
                            </span>
                        </div>
                        
                        <a href="{{ route('products.show', $product) }}" class="block text-[15px] font-bold text-ink-950 hover:text-brand-600 leading-snug line-clamp-2 mb-4">
                            {{ $product->name }}
                        </a>
                        
                        <div class="mt-auto flex flex-col shrink-0">
                            <p class="text-xl font-extrabold text-ink-900 tracking-tight">
                                {{ \Illuminate\Support\Number::currency($product->price, in: 'IDR', locale: 'id') }}
                            </p>
                            @if ($product->compare_price)
                                <p class="text-[13px] font-semibold text-slate-400 line-through mt-0.5">
                                    {{ \Illuminate\Support\Number::currency($product->compare_price, in: 'IDR', locale: 'id') }}
                                </p>
                            @endif
                        </div>
                        
                        <div class="mt-5 pt-5 border-t border-slate-100 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                                <svg class="h-4 w-4 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span>{{ $product->rating }}</span>
                                <span class="w-1 h-1 rounded-full bg-slate-300 mx-1"></span>
                                <span>{{ number_format($product->sold_count) }} tjl</span>
                            </div>
                            
                            <form action="{{ route('cart.store', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-50 text-brand-600 transition-colors hover:bg-brand-600 hover:text-white" title="Tambah ke Keranjang">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-16 text-center rounded-[24px] border border-slate-200 border-dashed bg-white/50">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-4">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-bold text-ink-950">Produk tidak terdaftar.</h3>
                    <p class="mt-2 text-sm text-slate-500 font-medium">Maaf, cobalah menggunakan kata kunci pencarian yang berbeda.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </section>
@endsection
