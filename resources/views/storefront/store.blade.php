@extends('layouts.store')

@section('content')
<div class="mb-10 rounded-[32px] bg-white overflow-hidden shadow-[0_20px_50px_-25px_rgba(0,0,0,0.1)] ring-1 ring-slate-900/5">
    <!-- Store Banner Gradient -->
    <div class="h-48 w-full bg-gradient-to-r from-brand-600 via-teal-500 to-emerald-400 relative">
        <div class="absolute inset-0 bg-white/20 backdrop-blur-sm"></div>
    </div>
    
    <!-- Store Info -->
    <div class="px-8 pb-8 flex flex-col md:flex-row gap-6 items-start md:items-end -mt-16 relative z-10">
        <div class="h-32 w-32 shrink-0 rounded-3xl bg-white p-2 shadow-xl ring-1 ring-slate-900/10">
            @if($store->logo_url)
                <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="h-full w-full rounded-2xl object-cover">
            @else
                <div class="h-full w-full rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center border border-brand-100">
                    <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            @endif
        </div>
        
        <div class="flex-1">
            <h1 class="text-3xl font-display font-bold text-slate-900">{{ $store->name }}</h1>
            <p class="text-slate-500 font-medium mt-1">{{ $store->description ?? 'Mitra terpercaya Toko Kelontong' }}</p>
        </div>
        
        <div class="shrink-0 flex items-center gap-3 bg-slate-50 px-5 py-3 rounded-2xl border border-slate-100">
            <div class="text-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Produk</p>
                <p class="text-xl font-bold text-slate-900">{{ $products->total() }}</p>
            </div>
            <div class="w-px h-8 bg-slate-200"></div>
            <div class="text-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Penilaian</p>
                <p class="text-xl font-bold text-brand-600 flex items-center justify-center gap-1">
                    <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    4.9
                </p>
            </div>
        </div>
    </div>
</div>

<div class="mb-6 flex items-center justify-between">
    <h2 class="font-display text-2xl font-bold text-slate-900">Etalase Produk</h2>
</div>

@if ($products->count() > 0)
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 lg:gap-6">
        @foreach ($products as $product)
            <a href="{{ route('products.show', $product) }}" class="group relative flex flex-col overflow-hidden rounded-[24px] bg-white shadow-sm ring-1 ring-slate-900/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] hover:ring-slate-900/10">
                <div class="aspect-[4/3] w-full overflow-hidden bg-slate-100">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-slate-300">
                            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    
                    <div class="absolute left-3 top-3">
                        <span class="rounded-full bg-white/90 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-slate-900 backdrop-blur-md">
                            {{ $product->category->name }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-1 flex-col p-5">
                    <h3 class="font-display font-semibold text-slate-900 line-clamp-2">{{ $product->name }}</h3>
                    <div class="mt-4 flex items-end justify-between">
                        <div>
                            @if ($product->discount_price)
                                <p class="text-sm font-bold text-brand-600">Rp{{ number_format($product->discount_price, 0, ',', '.') }}</p>
                                <p class="text-xs font-medium text-slate-400 line-through">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                            @else
                                <p class="text-sm font-bold text-slate-900">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                            @endif
                        </div>
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-50 text-slate-400 transition-colors group-hover:bg-brand-50 group-hover:text-brand-600">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    @if ($products->hasPages())
        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @endif
@else
    <div class="flex flex-col items-center justify-center rounded-[32px] bg-slate-50 py-20 text-center">
        <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-white shadow-sm ring-1 ring-slate-900/5 text-slate-400">
            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        </div>
        <h3 class="font-display text-lg font-bold text-slate-900">Belum ada produk</h3>
        <p class="mt-2 max-w-sm text-slate-500">Toko ini masih belum mendaftarkan produk apapun di etalasenya.</p>
    </div>
@endif
@endsection
