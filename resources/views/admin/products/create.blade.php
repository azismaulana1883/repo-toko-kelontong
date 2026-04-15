@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')
@section('header')
<div class="flex items-center gap-2 text-[14px]">
    <a href="{{ route('admin.products.index') }}" class="text-slate-500 hover:text-slate-900 font-medium transition-colors">Daftar Produk</a>
    <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-slate-900 font-bold">Tambah Baru</span>
</div>
@endsection

@section('content')
<div class="max-w-4xl">
    <!-- Header Note -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Informasi Dasar Produk</h2>
        <p class="text-[13px] font-medium text-slate-500 mt-1">Lengkapi form berikut untuk mendaftarkan barang dagangan baru ke katalog toko Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 p-4 shadow-sm flex items-start gap-3">
            <div class="bg-rose-100 rounded-full p-1 mt-0.5">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-[14px] text-rose-800 font-semibold mb-1">Terdapat beberapa kesalahan pengisian:</p>
                <ul class="text-[13px] text-rose-600 list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-6 gap-6">
                    
                    <!-- Nama Produk -->
                    <div class="md:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Nama Produk <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                            class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-[14px] text-slate-900 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors shadow-sm" 
                            placeholder="Contoh: Kopi Kenangan Mantan 1 Liter">
                    </div>

                    <!-- Kategori -->
                    <div class="md:col-span-2">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category_id" required 
                            class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-[14px] text-slate-900 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors shadow-sm appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-[length:10px_10px] bg-[right_1rem_top_1.2rem] bg-no-repeat">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- URL Gambar -->
                    <div class="md:col-span-6 border-t border-slate-100 pt-6 mt-2">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1.5">URL Gambar Thumbnail <span class="text-slate-400 font-normal">(Opsional)</span></label>
                        <div class="flex items-center gap-3">
                            <div class="w-16 h-16 rounded-lg border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <input type="url" name="image_url" value="{{ old('image_url') }}" 
                                class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-[14px] text-slate-900 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors shadow-sm" 
                                placeholder="https://unsplash.com/.../img.jpg">
                        </div>
                    </div>

                    <!-- Harga -->
                    <div class="md:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Harga Dasar <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-slate-500 text-[14px] font-semibold">Rp</span>
                            </div>
                            <input type="number" name="price" value="{{ old('price') }}" required min="0" 
                                class="block w-full pl-11 pr-4 py-2.5 bg-white border border-slate-300 rounded-lg text-[14px] text-slate-900 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors shadow-sm" 
                                placeholder="0">
                        </div>
                    </div>

                    <!-- Stok -->
                    <div class="md:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Stok Fisik <span class="text-rose-500">*</span></label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0" 
                            class="block w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-[14px] text-slate-900 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors shadow-sm" 
                            placeholder="0">
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Deskripsi Produk <span class="text-rose-500">*</span></label>
                        <textarea name="description" required rows="5" 
                            class="block w-full px-4 py-3 bg-white border border-slate-300 rounded-lg text-[14px] text-slate-900 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-colors shadow-sm resize-y" 
                            placeholder="Tuliskan spesifikasi produk..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Publish Status & Actions -->
            <div class="bg-slate-50 border-t border-slate-200 px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <label class="flex items-start gap-3 cursor-pointer group">
                    <div class="relative flex items-center mt-0.5">
                        <input type="checkbox" name="is_active" value="1" class="peer sr-only" {{ old('is_active', true) ? 'checked' : '' }}>
                        <div class="w-10 h-5.5 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4.5 after:w-4.5 after:shadow-sm after:transition-all peer-checked:bg-emerald-500 transition-colors"></div>
                    </div>
                    <div>
                        <p class="text-[13px] font-bold text-slate-800">Tayangkan Produk</p>
                        <p class="text-[12px] text-slate-500 mt-0.5">Produk akan langsung terlihat di toko</p>
                    </div>
                </label>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 text-[14px] font-bold text-slate-600 hover:bg-slate-200 bg-slate-100 rounded-lg transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 text-[14px] font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-lg transition-colors flex items-center gap-2 shadow-sm">
                        Simpan Produk
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
@endsection
