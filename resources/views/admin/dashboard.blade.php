@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Ringkasan Toko')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    
    <!-- Widget Total Produk -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-row items-center justify-between mb-4">
            <h3 class="text-[13px] font-bold text-slate-500 uppercase tracking-wider">Total Produk Aktif</h3>
            <div class="h-10 w-10 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
        <div>
            <div class="text-3xl font-extrabold text-slate-900">{{ number_format($totalProducts) }}</div>
            <p class="text-[13px] text-slate-500 mt-2 font-medium">Produk terdaftar di katalog</p>
        </div>
    </div>

    <!-- Widget Total Pesanan (Mock) -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-row items-center justify-between mb-4">
            <h3 class="text-[13px] font-bold text-slate-500 uppercase tracking-wider">Pesanan Masuk</h3>
            <div class="h-10 w-10 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
        </div>
        <div>
            <div class="text-3xl font-extrabold text-slate-900">{{ number_format($totalOrders) }}</div>
            <p class="text-[13px] text-slate-500 mt-2 font-medium">Total seluruh pesanan</p>
        </div>
    </div>

</div>

<!-- Recent Activity Box -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <h3 class="font-bold text-slate-800 text-[15px]">Pesanan Terbaru</h3>
        <a href="#" class="text-[13px] font-semibold text-brand-600 hover:text-brand-700 hover:underline">Lihat Semua</a>
    </div>
    
    <div class="p-12 text-center flex flex-col items-center justify-center">
        <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center border border-slate-100 mb-4 text-slate-300">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
        <h4 class="text-[15px] font-bold text-slate-700">Belum Ada Pesanan Baru</h4>
        <p class="text-sm text-slate-500 mt-1 max-w-sm">Daftar pesanan dari pelanggan akan muncul di sini. Mulai promosikan toko Anda!</p>
    </div>
</div>
@endsection
