<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Akses Ditolak</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 sm:px-6 lg:px-10">
        <div class="max-w-2xl w-full">
            <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-12 md:py-16 shadow-2xl text-center">
                <div class="blur-ball blur-ball--emerald -top-20 -left-20 hidden lg:block"></div>
                <div class="blur-ball blur-ball--cyan bottom-0 -right-10 hidden md:block"></div>

                <div class="hero-content relative z-10">
                    <div class="mx-auto w-24 h-24 rounded-full bg-rose-500/20 flex items-center justify-center mb-6">
                        <svg class="w-12 h-12 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    
                    <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">403</h1>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-white mb-4">Akses Ditolak</h2>
                    <p class="text-lg text-emerald-100/80 mb-8 max-w-md mx-auto">
                        Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. Halaman ini hanya dapat diakses oleh pengguna dengan role yang sesuai.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        @auth
                            <a href="{{ route('user.transactions') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-400/90 text-emerald-950 px-6 py-3 rounded-xl font-semibold hover:bg-emerald-300 transition shadow-lg shadow-emerald-900/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"></path>
                                </svg>
                                <span>Kembali ke Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-400/90 text-emerald-950 px-6 py-3 rounded-xl font-semibold hover:bg-emerald-300 transition shadow-lg shadow-emerald-900/30">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                <span>Login</span>
                            </a>
                        @endauth
                        <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 border border-white/20 text-white px-6 py-3 rounded-xl font-semibold hover:bg-white/15 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"></path>
                            </svg>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

