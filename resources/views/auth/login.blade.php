<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">
    @php
        $loginUrl = Route::has('login') ? route('login') : url('/login');
        $registerUrl = Route::has('register') ? route('register') : url('/register');
        $hasRegister = Route::has('register');
    @endphp

    <div class="min-h-screen flex flex-col">
        @include('partials.navbar')

        <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-10 py-12 mt-24">
            <div class="relative w-full {{ $hasRegister ? 'max-w-5xl' : 'max-w-3xl' }}">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-12 md:py-16 shadow-2xl">
                    <div class="blur-ball blur-ball--emerald -top-20 -left-20 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-10 hidden md:block"></div>

                    <div class="hero-content {{ $hasRegister ? 'grid grid-cols-1 lg:grid-cols-2 gap-10 items-center' : 'flex justify-center' }}">
                        <div class="order-2 lg:order-1 w-full {{ $hasRegister ? 'lg:max-w-xl lg:ml-auto' : 'max-w-md mx-auto' }}">
                            <div class="glass-card rounded-2xl px-6 sm:px-10 py-10 shadow-2xl">
                                <div class="mb-8 text-center">
                                    <h2 class="text-2xl font-semibold text-white">Masuk ke Akun Anda</h2>
                                    <p class="mt-2 text-sm text-emerald-100/80">Gunakan email yang terdaftar di FootTicket.</p>
                                </div>

                                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                                    @csrf

                                    @if (session('success'))
                                        <div class="bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 px-4 py-3 rounded-xl text-sm">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    @if (session('error'))
                                        <div class="bg-rose-500/20 border border-rose-400/30 text-rose-200 px-4 py-3 rounded-xl text-sm">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    @if ($errors->any())
                                        <div class="bg-rose-500/20 border border-rose-400/30 text-rose-200 px-4 py-3 rounded-xl text-sm">
                                            <ul class="list-disc list-inside space-y-1">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    <div class="space-y-2">
                                        <label for="email" class="block text-sm font-medium text-emerald-100/80">Email</label>
                                        <input
                                            id="email"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            required
                                            autofocus
                                            class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                            placeholder="nama@email.com"
                                        >
                                    </div>

                                    <div class="space-y-2">
                                        <div class="flex items-center justify-between">
                                            <label for="password" class="block text-sm font-medium text-emerald-100/80">Kata Sandi</label>
                                            @if (Route::has('password.request'))
                                                <a href="{{ route('password.request') }}" class="text-xs text-emerald-200 hover:text-white transition">Lupa kata sandi?</a>
                                            @endif
                                        </div>
                                        <input
                                            id="password"
                                            type="password"
                                            name="password"
                                            required
                                            class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                            placeholder="********"
                                        >
                                    </div>

                                    <div class="flex items-center justify-between text-sm text-emerald-100/80">
                                        <label class="inline-flex items-center gap-2">
                                            <input type="checkbox" name="remember" class="rounded border-white/20 bg-white/10 text-emerald-400 focus:ring-emerald-400">
                                            <span>Ingat saya</span>
                                        </label>
                                        <div class="flex items-center gap-4">
                                            <a href="{{ url('/') }}" class="text-emerald-200 hover:text-white transition">Kembali ke beranda</a>
                                        </div>
                                    </div>

                                    <button type="submit" class="w-full bg-emerald-400/90 text-emerald-950 py-3 rounded-xl font-semibold text-base hover:bg-emerald-300 transition shadow-lg shadow-emerald-900/30">
                                        Login
                                    </button>
                                </form>

                                @if (Route::has('register'))
                                    <div class="mt-8 text-center text-sm text-emerald-100/80">
                                        <span>Belum punya akun?</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($hasRegister)
                            <div class="order-1 lg:order-2 w-full lg:max-w-sm lg:ml-8">
                                <div class="glass-card rounded-2xl px-6 sm:px-10 py-10 text-center h-full flex flex-col justify-center shadow-2xl">
                                    <p class="uppercase tracking-[0.45em] text-emerald-100/70 text-xs mb-4">Belum Punya Akun?</p>
                                    <h3 class="text-2xl font-semibold text-white mb-3">Gabung FootTicket Hari Ini</h3>
                                    <p class="text-sm text-emerald-100/80 leading-relaxed mb-6">
                                        Dapatkan akses ke penawaran eksklusif, pemberitahuan pertandingan terbaru, dan pengalaman matchday yang dipersonalisasi.
                                    </p>
                                    <a href="{{ $registerUrl }}" class="inline-flex items-center justify-center gap-3 bg-emerald-400/90 text-emerald-950 px-6 py-3 rounded-xl font-semibold text-base hover:bg-emerald-300 transition shadow-lg shadow-emerald-900/30">
                                        <span>Daftar Sekarang</span>
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>

        <footer class="px-6 sm:px-10 pb-8 text-center text-xs text-emerald-100/60">
            &copy; {{ date('Y') }} FootTicket. Hak cipta dilindungi.
        </footer>
    </div>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>
