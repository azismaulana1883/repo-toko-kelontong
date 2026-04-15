<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi OTP - Toko Kelontong</title>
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
                    <p class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Verifikasi Keamanan</p>
                </div>
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-8 shadow-[0_20px_50px_-25px_rgba(0,0,0,0.1)] ring-1 ring-slate-900/5 text-center">
            
            <div class="mb-8">
                <div class="w-16 h-16 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-4 text-brand-600">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">Masukkan Kode Verifikasi</h2>
                <p class="text-slate-500 text-sm mt-2">Kode OTP sebanyak 6 digit telah dikirimkan ke email <br> <span class="font-bold text-slate-800">{{ auth()->user()->email }}</span></p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-50 text-red-600 text-sm font-semibold border border-red-100">
                    {{ $errors->first() }}
                </div>
            @endif
            @if (session('status'))
                <div class="mb-6 p-4 rounded-2xl bg-brand-50 text-brand-700 text-sm font-semibold border border-brand-100">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-red-50 text-red-600 text-sm font-semibold border border-red-100">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('seller.verify') }}">
                @csrf
                <div class="flex gap-2 justify-center mb-8" x-data="otpForm()">
                    <template x-for="(i, index) in 6" :key="index">
                        <input type="text" maxlength="1" :name="'otp' + (index + 1)"
                            class="w-12 h-14 text-center text-xl font-bold text-slate-900 bg-slate-50 rounded-xl border border-slate-200 focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/20 outline-none transition-all"
                            x-ref="'input' + index"
                            @input="handleInput(index, $event)"
                            @keydown.backspace="handleBackspace(index, $event)"
                            @paste="handlePaste($event)"
                            autofocus="index === 0"
                            required>
                    </template>
                </div>

                <button type="submit" class="btn-primary w-full h-12 rounded-2xl text-base shadow-brand-600/20 shadow-lg">
                    Verifikasi Akun
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-sm text-slate-500">
                Belum menerima kode? 
                <form method="POST" action="{{ route('seller.resend-otp') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-brand-600 font-bold hover:underline">Kirim ulang</button>
                </form>
            </div>
        </div>
    </div>

    <!-- AlpineJS for OTP Auto-focus logic -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('otpForm', () => ({
                handleInput(index, event) {
                    const value = event.target.value;
                    // Move to next input if there's a value
                    if (value && index < 5) {
                        this.$refs['input' + (index + 1)].focus();
                    }
                },
                handleBackspace(index, event) {
                    const value = event.target.value;
                    // Move to previous input on backspace if current is empty
                    if (!value && index > 0) {
                        this.$refs['input' + (index - 1)].focus();
                        // this.$refs['input' + (index - 1)].value = ''; // Optional: clear prev on backspace jump
                    }
                },
                handlePaste(event) {
                    const pasteData = event.clipboardData.getData('text').slice(0, 6);
                    if (/^\d+$/.test(pasteData)) {
                        event.preventDefault();
                        for (let i = 0; i < pasteData.length; i++) {
                            if (this.$refs['input' + i]) {
                                this.$refs['input' + i].value = pasteData[i];
                            }
                        }
                        const focusIndex = Math.min(pasteData.length, 5);
                        this.$refs['input' + focusIndex].focus();
                    }
                }
            }));
        });
    </script>
</body>
</html>
