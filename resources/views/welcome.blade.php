<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket - Tiket Pertandingan Sepak Bola Premium</title>
    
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
    @endphp

    @include('partials.navbar')

    <!-- Hero Section -->
    <section class="relative mt-20 px-4 sm:px-6 lg:px-10">
        <div class="hero-gradient hero-section ticket-pattern max-w-7xl mx-auto px-6 sm:px-10 py-16 lg:py-20 shadow-2xl">
            <div class="blur-ball blur-ball--emerald -top-24 -left-20 hidden xl:block"></div>
            <div class="blur-ball blur-ball--cyan bottom-0 -right-12 hidden lg:block"></div>

            <div class="hero-content text-center">
                <p class="uppercase tracking-[0.4em] text-emerald-100/70 text-xs sm:text-sm mb-6">Hari Pertandingan Dimulai Di Sini</p>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                    Rasakan Gemuruh Stadion<br class="hidden sm:block" /> Amankan Tempat Duduk Anda Dalam Hitungan Detik
                </h1>
                <p class="mt-8 max-w-3xl mx-auto text-lg sm:text-xl text-emerald-50/90 leading-relaxed">
                    Rasakan sepak bola elite dari sudut pandang premium. FootTicket membawa Anda kursi terverifikasi, konfirmasi instan, dan momen hari pertandingan yang dikuratori untuk setiap penggemar.
                </p>
                <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#matches" class="bg-white/90 text-emerald-900 px-8 py-4 rounded-xl font-semibold text-lg shadow-lg shadow-emerald-900/30 hover:bg-white">
                        Jelajahi Pertandingan Unggulan
                    </a>
                    <a href="#how-it-works" class="border border-white/40 text-white px-8 py-4 rounded-xl font-semibold text-lg hover:bg-white/10 backdrop-blur">
                        Temukan Cara Kerjanya
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Matches Section -->
    <section id="matches" class="relative py-20 px-4 sm:px-6 lg:px-10">
        <div class="blur-ball blur-ball--emerald -top-20 -left-24 hidden xl:block"></div>
        <div class="blur-ball blur-ball--cyan bottom-0 -right-16 hidden lg:block"></div>

        <div class="section-shell ticket-pattern max-w-7xl mx-auto px-6 sm:px-10 py-16 lg:py-20">
            <div class="section-inner">
                <div class="text-center mb-12">
                    <div class="mx-auto h-1 w-20 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full mb-6"></div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Pertandingan Mendatang</h2>
                    <p class="text-lg text-emerald-100/80">Amankan kursi terbaik sebelum habis.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($upcomingMatches as $match)
                        @php
                            $event = $match->event;
                            $minPrice = $match->min_price ?? ($event->ticketCategories->min('price') ?? 0);
                            $leagueColors = [
                                'Premier League' => 'from-sky-500/80 to-blue-700/80',
                                'La Liga' => 'from-rose-500/80 to-red-700/80',
                                'Champions League' => 'from-purple-500/80 to-indigo-700/80',
                                'Serie A' => 'from-amber-500/80 to-orange-700/80',
                                'Bundesliga' => 'from-emerald-500/80 to-green-700/80',
                                'League' => 'from-cyan-500/80 to-blue-700/80',
                                'Cup' => 'from-pink-500/80 to-rose-700/80',
                                'Friendly Match' => 'from-teal-500/80 to-cyan-700/80',
                                'Tournament' => 'from-violet-500/80 to-purple-700/80',
                                'Exhibition' => 'from-orange-500/80 to-amber-700/80',
                            ];
                            $colorClass = $leagueColors[$event->format] ?? 'from-cyan-500/80 to-blue-700/80';
                            $homeInitials = strtoupper(substr($match->home_team, 0, 2));
                            $awayInitials = strtoupper(substr($match->away_team, 0, 2));
                            $isSalesActive = $match->is_sales_active ?? $match->isSalesActive();
                        @endphp
                        <div class="match-card rounded-2xl overflow-hidden bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-lg border border-white/10">
                            <div class="bg-gradient-to-r {{ $colorClass }} px-6 py-5">
                                <div class="flex justify-between items-center text-white/90">
                                    <span class="text-sm font-semibold tracking-wide uppercase">{{ $event->format }}</span>
                                    @if($event->status === 'aktif' && $isSalesActive)
                                        <span class="text-xs font-semibold bg-white/20 px-3 py-1 rounded-full uppercase">Aktif</span>
                                    @elseif(!$isSalesActive)
                                        <span class="text-xs font-semibold bg-white/10 px-3 py-1 rounded-full uppercase">Segera</span>
                                    @endif
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="text-center mb-6">
                                    <div class="flex items-center justify-center space-x-6 mb-6">
                                        <div class="text-center">
                                            @if($match->home_team_logo_url)
                                                <img src="{{ $match->home_team_logo_url }}" alt="{{ $match->home_team }}" class="w-16 h-16 rounded-full mb-2 mx-auto object-cover">
                                            @else
                                                <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mb-2 mx-auto">
                                                    <span class="text-2xl font-bold text-white">{{ $homeInitials }}</span>
                                                </div>
                                            @endif
                                            <p class="font-semibold text-emerald-50 text-sm">{{ $match->home_team }}</p>
                                        </div>
                                        <div class="text-2xl font-bold text-emerald-100/70">VS</div>
                                        <div class="text-center">
                                            @if($match->away_team_logo_url)
                                                <img src="{{ $match->away_team_logo_url }}" alt="{{ $match->away_team }}" class="w-16 h-16 rounded-full mb-2 mx-auto object-cover">
                                            @else
                                                <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center mb-2 mx-auto">
                                                    <span class="text-2xl font-bold text-white">{{ $awayInitials }}</span>
                                                </div>
                                            @endif
                                            <p class="font-semibold text-emerald-50 text-sm">{{ $match->away_team }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-center text-emerald-100/80 text-sm mb-2">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span>{{ $match->formatted_date }}</span>
                                    </div>
                                    <div class="flex items-center justify-center text-emerald-100/80 text-sm">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span>{{ $match->venue ?? $event->location }}</span>
                                    </div>
                                </div>
                                <div class="divider-gradient mb-5"></div>
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-emerald-100/70 font-medium">Mulai dari</span>
                                    <span class="text-2xl font-bold text-emerald-300">Rp{{ number_format($minPrice, 0, ',', '.') }}</span>
                                </div>
                                @if($match->sales_start_date_formatted && !$isSalesActive)
                                    <div class="text-xs text-emerald-100/60 mb-3 text-center">
                                        <span class="font-semibold text-emerald-100/80">Penjualan dimulai:</span>
                                        <span>{{ $match->sales_start_date_formatted }}</span>
                                    </div>
                                @endif
                                @if(!$isSalesActive && $match->sales_status_message)
                                    <div class="mb-3 p-3 rounded-xl bg-amber-500/20 border border-amber-400/30">
                                        <p class="text-amber-200 text-sm text-center font-medium">{{ $match->sales_status_message }}</p>
                                    </div>
                                @endif
                                @if($isSalesActive)
                                    <a href="{{ route('matches') }}?match={{ $match->id }}" class="block w-full bg-emerald-400/90 text-white py-3 rounded-xl font-semibold hover:bg-emerald-300 transition duration-300 ease-in-out transform hover:-translate-y-0.5 text-center">
                                        Pesan Tiket
                                    </a>
                                @else
                                    <button class="w-full bg-gray-500/50 text-gray-300 py-3 rounded-xl font-semibold cursor-not-allowed opacity-60" disabled>
                                        Belum Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <div class="glass-card rounded-2xl px-6 py-10 max-w-md mx-auto">
                                <svg class="w-16 h-16 text-emerald-200/50 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Pertandingan</h3>
                                <p class="text-emerald-100/70">Tidak ada pertandingan yang tersedia saat ini. Silakan kembali lagi nanti.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="divider-gradient mt-14 mb-10"></div>

                <div class="text-center">
                    <a href="{{ url('/matches') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 border border-white/20 text-white px-8 py-3 rounded-xl font-semibold hover:bg-white/15 transition">
                        <span>Lihat Semua Pertandingan</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="relative py-20 px-4 sm:px-6 lg:px-10">
        <div class="section-shell max-w-6xl mx-auto px-6 sm:px-10 py-16 lg:py-20">
            <div class="section-inner">
                <div class="text-center mb-14">
                    <div class="mx-auto h-1 w-16 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full mb-6"></div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Cara Kerja</h2>
                    <p class="text-lg text-emerald-100/80 max-w-2xl mx-auto">Dapatkan kursi elite dan checkout dalam hitungan menit. FootTicket membuat setiap langkah menjadi intuitif dan aman.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div class="glass-card rounded-2xl px-6 py-10 text-center">
                        <div class="mx-auto mb-6 w-20 h-20 rounded-full bg-emerald-400/20 border border-emerald-200/30 flex items-center justify-center">
                            <span class="text-3xl font-extrabold text-emerald-200">1</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Jelajahi Pertandingan</h3>
                        <p class="text-emerald-100/80">Filter berdasarkan liga, klub, atau tanggal dan temukan pertandingan pilihan untuk setiap jenis pendukung.</p>
                    </div>

                    <div class="glass-card rounded-2xl px-6 py-10 text-center">
                        <div class="mx-auto mb-6 w-20 h-20 rounded-full bg-emerald-400/20 border border-emerald-200/30 flex items-center justify-center">
                            <span class="text-3xl font-extrabold text-emerald-200">2</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Pilih Kursi Anda</h3>
                        <p class="text-emerald-100/80">Lihat peta kursi yang imersif dengan ketersediaan waktu nyata untuk memilih sudut pandang yang sempurna.</p>
                    </div>

                    <div class="glass-card rounded-2xl px-6 py-10 text-center">
                        <div class="mx-auto mb-6 w-20 h-20 rounded-full bg-emerald-400/20 border border-emerald-200/30 flex items-center justify-center">
                            <span class="text-3xl font-extrabold text-emerald-200">3</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Konfirmasi Instan</h3>
                        <p class="text-emerald-100/80">Selesaikan pembayaran melalui gateway tepercaya dan dapatkan tiket digital Anda secara instan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <div class="mx-auto h-1 w-16 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full mb-6"></div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Mengapa Fans Memilih FootTicket</h2>
                <p class="text-lg text-emerald-100/80 max-w-3xl mx-auto">Keamanan kelas dunia, pengalaman premium, dan dukungan tingkat concierge menggabungkan untuk meningkatkan setiap hari pertandingan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="glass-card rounded-2xl px-6 py-8 text-center">
                    <div class="bg-emerald-400/15 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-emerald-300/30">
                        <svg class="w-8 h-8 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-white text-lg mb-2">100% Aman</h3>
                    <p class="text-emerald-100/75 text-sm">Enkripsi tingkat bank dan penjual terverifikasi melindungi setiap pembelian.</p>
                </div>

                <div class="glass-card rounded-2xl px-6 py-8 text-center">
                    <div class="bg-emerald-400/15 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-emerald-300/30">
                        <svg class="w-8 h-8 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-white text-lg mb-2">Pengiriman Instan</h3>
                    <p class="text-emerald-100/75 text-sm">Terima tiket digital dalam hitungan detik, disinkronkan ke dompet seluler Anda.</p>
                </div>

                <div class="glass-card rounded-2xl px-6 py-8 text-center">
                    <div class="bg-emerald-400/15 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-emerald-300/30">
                        <svg class="w-8 h-8 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-white text-lg mb-2">Harga Terbaik</h3>
                    <p class="text-emerald-100/75 text-sm">Harga transparan dengan penawaran akses awal eksklusif.</p>
                </div>

                <div class="glass-card rounded-2xl px-6 py-8 text-center">
                    <div class="bg-emerald-400/15 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-emerald-300/30">
                        <svg class="w-8 h-8 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-white text-lg mb-2">Dukungan 24/7</h3>
                    <p class="text-emerald-100/75 text-sm">Tim concierge khusus siap untuk perubahan mendadak.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative py-20 px-4 sm:px-6 lg:px-10">
        <div class="hero-gradient hero-section ticket-pattern max-w-5xl mx-auto px-6 sm:px-12 py-16 lg:py-20 text-center shadow-2xl">
            <div class="blur-ball blur-ball--emerald -top-16 left-0 hidden lg:block"></div>
            <div class="blur-ball blur-ball--cyan bottom-0 right-0 hidden md:block"></div>

            <div class="hero-content">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Siap Merasakan Sensasi?</h2>
                <p class="text-xl text-emerald-50/90 mb-8">Bergabunglah dengan komunitas pendukung yang penuh semangat yang tidak pernah melewatkan tendangan. Buka kunci kursi premium dan tunjangan concierge hari ini.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-3 bg-white/95 text-emerald-900 px-9 py-4 rounded-2xl font-semibold text-lg shadow-lg shadow-emerald-900/30 hover:bg-white">
                            <span>Mulai Sekarang</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    @endif
                    @auth
                        <a href="{{ route('user.transactions') }}" class="inline-flex items-center gap-3 bg-emerald-500/25 text-emerald-50 px-9 py-4 rounded-2xl font-semibold text-lg border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                            <span>Riwayat Transaksi</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-3 bg-emerald-500/25 text-emerald-50 px-9 py-4 rounded-2xl font-semibold text-lg border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                            <span>Login</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="about" class="bg-emerald-950/80 backdrop-blur-xl border-t border-white/10 text-white py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <svg class="h-8 w-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="ml-2 text-2xl font-bold">FootTicket</span>
                    </div>
                    <p class="text-emerald-100/80 text-sm">Mitra tepercaya Anda untuk tiket pertandingan sepak bola premium.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2 text-emerald-100/70 text-sm">
                        <li><a href="#matches" class="hover:text-white transition">Pertandingan</a></li>
                        <li><a href="#how-it-works" class="hover:text-white transition">Cara Kerja</a></li>
                        <li><a href="{{ route('petugas.dashboard') }}" class="hover:text-white transition">Petugas</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Dukungan</h3>
                    <ul class="space-y-2 text-emerald-100/70 text-sm">
                        <li><a href="#" class="hover:text-white transition">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-white transition">Syarat Layanan</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white transition">Kebijakan Pengembalian</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-emerald-100/70 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-emerald-100/70 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-emerald-100/70 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.073 1.689.073 4.849 0 3.205-.012 3.584-.073 4.847zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259-.014 3.668-.072 4.947 3.403 0 6.162 2.759 6.162 6.162s-2.759 6.163-6.162 6.163-6.162-2.759-6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/10 mt-8 pt-8 text-center text-emerald-100/70 text-sm">
                <p>&copy; 2024 FootTicket. Hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href === '#' || href.trim().length <= 1) {
                    return;
                }

                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>