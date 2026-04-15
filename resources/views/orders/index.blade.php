@extends('layouts.store')

@section('content')
<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between border-b border-slate-200 pb-5">
    <div>
        <h2 class="section-title text-[28px]">Pesanan Saya</h2>
        <p class="mt-2 text-sm text-slate-500 font-medium tracking-wide">
            Lacak status pembayaran dan pengiriman pesanan Anda.
        </p>
    </div>
</div>

<div class="glass-card mb-8 p-6">
    <form action="{{ route('orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="flex-1">
            <label for="search" class="sr-only">Cari Pesanan</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                placeholder="Masukkan Nomor Invoice, Email, atau No. HP untuk melacak..."
                class="field h-12 w-full">
        </div>
        <button type="submit" class="btn-primary h-12 px-6">Lacak Pesanan</button>
        @if (request('search'))
            <a href="{{ route('orders.index') }}" class="btn-secondary h-12 px-6">Reset</a>
        @endif
    </form>
</div>

<div class="grid gap-6">
    @forelse ($invoices as $invoice)
        <div class="market-card p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="flex-1 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 tracking-wider uppercase">
                        {{ $invoice->invoice_number }}
                    </span>
                    <span class="text-sm font-semibold text-slate-400">{{ $invoice->created_at->translatedFormat('d F Y, H:i') }}</span>
                </div>
                
                <h3 class="text-lg font-bold text-ink-950">{{ $invoice->customer_name }}</h3>
                <p class="text-sm text-slate-500 font-medium flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> 
                    {{ $invoice->customer_email }}
                </p>
                <div class="flex items-center gap-3 mt-4">
                    @if ($invoice->payment_status === 'paid')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Pembayaran Berhasil
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu Pembayaran
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="w-full md:w-auto flex flex-col md:items-end gap-3 shrink-0 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6">
                <div>
                    <p class="text-xs uppercase font-bold tracking-widest text-slate-400 md:text-right mb-1">Total Belanja</p>
                    <p class="text-2xl font-extrabold text-brand-600">
                        {{ \Illuminate\Support\Number::currency($invoice->total_amount, in: 'IDR', locale: 'id') }}
                    </p>
                </div>
                
                <div class="flex gap-2 w-full md:w-auto mt-2">
                    @if ($invoice->payment_status !== 'paid')
                        <a href="{{ route('orders.show', ['invoice' => $invoice->invoice_number, 'autopay' => 1]) }}" class="btn-primary w-full md:w-auto flex-1 md:flex-none">
                            Bayar Sekarang
                        </a>
                    @endif
                    <a href="{{ route('orders.show', $invoice->invoice_number) }}" class="btn-secondary w-full md:w-auto flex-1 md:flex-none">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="py-16 text-center rounded-[24px] border border-slate-200 border-dashed bg-white/50">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400 mb-4">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            @if(request('search'))
                <h3 class="font-display text-xl font-bold text-ink-950">Pesanan tidak ditemukan.</h3>
                <p class="mt-2 text-sm text-slate-500 font-medium">Pastikan Nomor Invoice, Email, atau No. Handphone yang Anda masukkan benar.</p>
            @else
                <h3 class="font-display text-xl font-bold text-ink-950">Belum ada pesanan.</h3>
                <p class="mt-2 text-sm text-slate-500 font-medium">Pilih produk dan selesaikan pesanan agar Anda dapat melacaknya di sini.</p>
                <a href="{{ route('home') }}" class="btn-primary mt-6">Mulai Belanja</a>
            @endif
        </div>
    @endforelse
</div>
@endsection
