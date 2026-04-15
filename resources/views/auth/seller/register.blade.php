<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buka Toko Gratis - Toko Kelontong</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-[480px]">
        <!-- Logo -->
        <div class="flex justify-center mb-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-12 w-12 rounded-xl shadow-sm object-cover bg-white ring-1 ring-slate-900/5">
                <div>
                    <h1 class="font-display font-bold text-2xl text-slate-900 tracking-tight">Kelontong<span class="text-brand-600">.</span></h1>
                    <p class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Pusat Penjual</p>
                </div>
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-8 shadow-[0_20px_50px_-25px_rgba(0,0,0,0.1)] ring-1 ring-slate-900/5">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-slate-900">Buka Toko Gratis</h2>
                <p class="text-slate-500 text-sm mt-2">Mulai jualan online di Toko Kelontong sekarang juga. Mudah dan cepat!</p>
            </div>

            <form method="POST" action="{{ route('seller.register') }}" class="space-y-5">
                @csrf

                <!-- Store Name -->
                <div>
                    <label for="store_name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Toko *</label>
                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}" class="field h-12 w-full rounded-2xl bg-slate-50 text-slate-900 focus:bg-white" placeholder="Contoh: Toko Sejahtera Abadi" required autofocus>
                    @error('store_name')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Personal Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Pemilik *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="field h-12 w-full rounded-2xl bg-slate-50 text-slate-900 focus:bg-white" placeholder="Nama lengkap Anda" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="field h-12 w-full rounded-2xl bg-slate-50 text-slate-900 focus:bg-white" placeholder="email@contoh.com" required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password *</label>
                    <input type="password" id="password" name="password" class="field h-12 w-full rounded-2xl bg-slate-50 text-slate-900 focus:bg-white" placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">Ulangi Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="field h-12 w-full rounded-2xl bg-slate-50 text-slate-900 focus:bg-white" placeholder="Ulangi password di atas" required>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full h-12 rounded-2xl text-base shadow-brand-600/20 shadow-lg">
                        Daftar dan Lanjutkan
                    </button>
                </div>

                <div class="text-center mt-6 text-sm text-slate-500">
                    Dengan mendaftar, Anda menyetujui <a href="#" class="text-brand-600 font-semibold hover:underline">Syarat & Ketentuan</a> Toko Kelontong.
                </div>
            </form>
        </div>
        
        <div class="text-center mt-8 text-sm text-slate-500">
            Sudah punya akun penjual? <a href="{{ route('login') }}" class="text-brand-600 font-bold hover:underline">Masuk di sini</a>
        </div>
    </div>

</body>
</html>
