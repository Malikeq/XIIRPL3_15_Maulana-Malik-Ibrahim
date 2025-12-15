<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FootTicket - Semua Pertandingan</title>
    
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

    <!-- Matches Section -->
    <section class="relative pt-24 pb-20 px-4 sm:px-6 lg:px-10">
        <div class="max-w-7xl mx-auto">
            <div class="hero-content relative z-10">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white">Semua Pertandingan</h1>
                        <p class="mt-3 text-emerald-100/80 max-w-2xl">
                            Jelajahi semua pertandingan yang tersedia dan amankan tiket Anda sebelum habis.
                        </p>
                    </div>
                    @auth
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('user.transactions') }}" class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>Riwayat Transaksi</span>
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Search Box -->
            <div class="bg-white/5 backdrop-blur-lg rounded-2xl border border-white/10 p-6 mb-6">
                <form method="GET" action="{{ route('matches') }}" id="search-form">
                    <div class="relative">
                        <input 
                            type="text" 
                            name="search" 
                            id="search-input"
                            value="{{ request('search') }}"
                            placeholder="Cari pertandingan, tim, liga, atau venue..." 
                            class="w-full bg-white/10 border border-white/20 rounded-xl py-3 pl-12 pr-4 text-white placeholder:text-emerald-100/50 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition"
                        >
                        <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-emerald-100/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        @if(request('search'))
                            <button 
                                type="button" 
                                onclick="document.getElementById('search-input').value=''; document.getElementById('search-form').submit();"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-emerald-100/70 hover:text-white transition"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Filters -->
            <div class="bg-white/5 backdrop-blur-lg rounded-2xl border border-white/10 p-6 mb-10">
                <form method="GET" action="{{ route('matches') }}" id="filter-form">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-emerald-100/80 text-sm font-medium mb-2">Liga</label>
                            <select name="liga" id="liga-filter" class="w-full bg-white/10 border border-white/20 rounded-lg py-2 px-3 text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option class="bg-gray-800" value="">Semua Liga</option>
                                @foreach($formats as $format)
                                    <option class="bg-gray-800" value="{{ $format }}" {{ request('liga') == $format ? 'selected' : '' }}>
                                        {{ $format }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal</label>
                            <select name="tanggal" id="tanggal-filter" class="w-full bg-white/10 border border-white/20 rounded-lg py-2 px-3 text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option class="bg-gray-800" value="">Kapan saja</option>
                                <option class="bg-gray-800" value="this-week" {{ request('tanggal') == 'this-week' ? 'selected' : '' }}>Minggu ini</option>
                                <option class="bg-gray-800" value="next-week" {{ request('tanggal') == 'next-week' ? 'selected' : '' }}>Minggu depan</option>
                                <option class="bg-gray-800" value="this-month" {{ request('tanggal') == 'this-month' ? 'selected' : '' }}>Bulan ini</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-emerald-100/80 text-sm font-medium mb-2">Harga</label>
                            <select name="harga" id="harga-filter" class="w-full bg-white/10 border border-white/20 rounded-lg py-2 px-3 text-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option class="bg-gray-800" value="">Semua Harga</option>
                                <option class="bg-gray-800" value="low" {{ request('harga') == 'low' ? 'selected' : '' }}>Termurah</option>
                                <option class="bg-gray-800" value="high" {{ request('harga') == 'high' ? 'selected' : '' }}>Termahal</option>
                            </select>
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit" class="flex-1 bg-emerald-500 hover:bg-emerald-400 text-white font-semibold py-2 px-4 rounded-lg transition duration-300">
                                Terapkan Filter
                            </button>
                            @if(request('liga') || request('tanggal') || request('harga'))
                                <a href="{{ route('matches', ['search' => request('search')]) }}" class="px-4 py-2 bg-white/10 hover:bg-white/15 text-white rounded-lg transition border border-white/20">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Matches Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="matches-grid">
                @forelse($matches as $match)
                    @php
                        $event = $match->event;
                        $minPrice = $event->ticketCategories->min('price') ?? 0;
                        $leagueColors = [
                            'Premier League' => 'from-sky-500/80 to-blue-700/80',
                            'La Liga' => 'from-rose-500/80 to-red-700/80',
                            'Champions League' => 'from-purple-500/80 to-indigo-700/80',
                            'Serie A' => 'from-amber-500/80 to-orange-700/80',
                            'Bundesliga' => 'from-emerald-500/80 to-green-700/80',
                        ];
                        $colorClass = $leagueColors[$event->format] ?? 'from-cyan-500/80 to-blue-700/80';
                        $homeInitials = strtoupper(substr($match->home_team, 0, 2));
                        $awayInitials = strtoupper(substr($match->away_team, 0, 2));
                    @endphp
                <div class="match-card rounded-2xl overflow-hidden bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-lg border border-white/10">
                        <div class="bg-gradient-to-r {{ $colorClass }} px-6 py-5">
                        <div class="flex justify-between items-center text-white/90">
                                <span class="text-sm font-semibold tracking-wide uppercase">{{ $event->format }}</span>
                                @if($event->status === 'aktif')
                                    <span class="text-xs font-semibold bg-white/20 px-3 py-1 rounded-full uppercase">Aktif</span>
                                @endif
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="text-center mb-6">
                            <div class="flex items-center justify-center space-x-4 mb-6">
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
                                <div class="flex flex-col items-center justify-center px-2">
                                    @if($event->image_url)
                                        <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="w-12 h-12 rounded-lg mb-1 object-cover border-2 border-emerald-400/30">
                                    @endif
                                    <div class="text-xl font-bold text-emerald-100/70">VS</div>
                                </div>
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
                            @if(!$match->is_sales_active && $match->sales_status_message)
                                <div class="mb-3 p-3 rounded-xl bg-amber-500/20 border border-amber-400/30">
                                    <p class="text-amber-200 text-sm text-center font-medium">{{ $match->sales_status_message }}</p>
                                </div>
                            @endif
                            @php
                                $buttonClasses = $match->is_sales_active 
                                    ? 'w-full py-3 rounded-xl font-semibold transition duration-300 ease-in-out bg-emerald-400/90 text-white hover:bg-emerald-300 transform hover:-translate-y-0.5'
                                    : 'w-full py-3 rounded-xl font-semibold transition duration-300 ease-in-out bg-gray-500/50 text-gray-300 cursor-not-allowed opacity-60';
                                $buttonOnClick = $match->is_sales_active 
                                    ? 'openBookingModal(' . $match->id . ')'
                                    : 'void(0)';
                            @endphp
                            <button 
                                onclick="{{ $buttonOnClick }}" 
                                class="{{ $buttonClasses }}"
                                @if(!$match->is_sales_active) disabled @endif
                                @if(!$match->is_sales_active) title="{{ $match->sales_status_message ?? 'Penjualan tiket tidak tersedia' }}" @endif
                            >
                            @if($match->is_sales_active)
                                Pesan Tiket
                            @else
                                Penjualan Tidak Tersedia
                            @endif
                        </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-500/10 border-2 border-emerald-400/20 mb-4">
                            <svg class="w-10 h-10 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        @if(request('search') || request('liga') || request('tanggal') || request('harga'))
                            <h3 class="text-xl font-semibold text-white mb-2">Tidak ada pertandingan ditemukan</h3>
                            <p class="text-emerald-100/70 mb-6">Coba ubah filter atau kata kunci pencarian Anda</p>
                            <a href="{{ route('matches') }}" class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span>Reset Filter</span>
                            </a>
                        @else
                            <h3 class="text-xl font-semibold text-white mb-2">Belum ada pertandingan yang tersedia</h3>
                            <p class="text-emerald-100/70">Pertandingan akan muncul di sini setelah ditambahkan oleh admin</p>
                        @endif
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-emerald-950/80 backdrop-blur-xl border-t border-white/10 text-white py-12 px-4 sm:px-6 lg:px-8 mt-20">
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
                        <li><a href="{{ url('/') }}#matches" class="hover:text-white transition">Pertandingan</a></li>
                        <li><a href="{{ url('/') }}#how-it-works" class="hover:text-white transition">Cara Kerja</a></li>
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
                                <path d="M12 2.163c3.204 0 3.667.014 4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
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

    <!-- Booking Modal -->
    <div id="booking-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="booking-modal-backdrop"></div>
            <div class="inline-block w-full max-w-3xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <!-- Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold text-white mb-2" id="booking-modal-title">Pesan Tiket</h3>
                            <div id="booking-match-info" class="text-sm text-emerald-100/70">
                                <!-- Match info will be populated here -->
                            </div>
                        </div>
                        <button id="close-booking-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10 ml-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <!-- Error Message -->
                    <div id="booking-error" class="hidden mb-4 p-4 rounded-xl bg-rose-500/20 border border-rose-400/30">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-rose-200 text-sm font-medium" id="booking-error-message"></p>
                        </div>
                    </div>

                    <form id="booking-form">
                        <input type="hidden" id="match-id" name="match_id">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column: Form -->
                            <div class="space-y-5">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-semibold mb-2 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                                        </svg>
                                        Kategori Tiket
                                    </label>
                                    <select id="ticket-category" name="ticket_category_id" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition" required>
                                        <option value="" class="bg-gray-900">Pilih Kategori Tiket</option>
                                    </select>
                                    <p class="text-xs text-emerald-100/60 mt-1" id="category-available-info"></p>
                                </div>

                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-semibold mb-2 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        Jumlah Tiket
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <button type="button" id="quantity-decrease" class="w-12 h-12 rounded-xl bg-white/10 border border-white/20 text-white hover:bg-white/15 transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" class="flex-1 rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 text-center font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent transition" required>
                                        <button type="button" id="quantity-increase" class="w-12 h-12 rounded-xl bg-white/10 border border-white/20 text-white hover:bg-white/15 transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-xs text-emerald-100/60 mt-1" id="max-purchase-info">Maksimal 10 tiket per transaksi</p>
                                </div>

                            </div>

                            <!-- Right Column: Summary -->
                            <div class="space-y-5">
                                <div class="bg-gradient-to-br from-emerald-500/20 to-teal-500/20 rounded-xl p-6 border border-emerald-400/30">
                                    <h4 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Ringkasan Pemesanan
                                    </h4>
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-emerald-100/70">Kategori</span>
                                            <span class="text-white font-medium" id="summary-category">-</span>
                                        </div>
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-emerald-100/70">Jumlah</span>
                                            <span class="text-white font-medium" id="summary-quantity">-</span>
                                        </div>
                                        <div class="border-t border-emerald-400/30 pt-3 mt-3">
                                            <div class="flex justify-between items-center mb-2">
                                                <span class="text-emerald-100/80 font-medium">Harga per tiket</span>
                                                <span class="text-white font-semibold" id="price-per-ticket">Rp 0</span>
                                            </div>
                                            <div class="flex justify-between items-center">
                                                <span class="text-emerald-100/80 font-semibold text-lg">Total Pembayaran</span>
                                                <span class="text-2xl font-bold text-emerald-300" id="total-price">Rp 0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-blue-500/10 rounded-xl p-4 border border-blue-400/20">
                                    <div class="flex items-start gap-3">
                                        <svg class="w-5 h-5 text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div class="text-xs text-blue-200/80">
                                            <p class="font-semibold text-blue-200 mb-1">Informasi Penting:</p>
                                            <ul class="list-disc list-inside space-y-1 text-blue-200/70">
                                                <li>Tiket yang sudah dibeli tidak dapat dikembalikan</li>
                                                <li>Pastikan data yang diisi sudah benar</li>
                                                <li>QR Code akan dikirim setelah pembayaran berhasil</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-6 mt-6 border-t border-white/10">
                            <button type="button" id="cancel-booking-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                Batal
                            </button>
                            <button type="submit" id="submit-booking-btn" class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span id="submit-btn-text">Lanjutkan Pembayaran</span>
                                <svg id="submit-btn-spinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Midtrans Snap Script -->
    @if(config('services.midtrans.client_key'))
    @php
        $midtransUrl = config('services.midtrans.is_production') 
            ? 'https://app.midtrans.com/snap/snap.js' 
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    @endphp
    <script type="text/javascript" src="{{ $midtransUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @else
    <script>
        console.error('Midtrans client key is not configured. Please check your .env file.');
    </script>
    @endif

    <script>
        // Matches data from backend
        @php
            $matchesArray = $matches->map(function($match) {
                return [
                    'id' => $match->id,
                    'home_team' => $match->home_team,
                    'away_team' => $match->away_team,
                    'match_date' => $match->formatted_date_display ?? $match->formatted_date,
                    'venue' => $match->venue_display ?? ($match->venue ?? $match->event->location),
                    'is_sales_active' => $match->is_sales_active ?? $match->isSalesActive(),
                    'sales_status_message' => $match->sales_status_message ?? $match->getSalesStatusMessage(),
                    'sales_start_date_formatted' => $match->sales_start_date_formatted ?? null,
                    'sales_end_date_formatted' => $match->sales_end_date_formatted ?? null,
                    'event' => [
                        'id' => $match->event->id,
                        'name' => $match->event->name,
                        'format' => $match->event->format,
                    ],
                    'categories' => $match->event->ticketCategories->map(function($cat) {
                        return [
                            'id' => $cat->id,
                            'name' => $cat->name,
                            'price' => (float) $cat->price,
                            'available' => $cat->available_count,
                            'max_purchase_per_user' => $cat->max_purchase_per_user ?? 10,
                        ];
                    })->values()->all(),
                ];
            })->values()->all();
        @endphp
        const matchesData = @json($matchesArray);

        const isAuthenticated = @json(auth()->check());
        const authUser = @json(auth()->user());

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

        // Auto-submit search with debounce
        let searchTimeout;
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    if (searchInput.value.length >= 2 || searchInput.value.length === 0) {
                        document.getElementById('search-form').submit();
                    }
                }, 500); // Wait 500ms after user stops typing
            });
        }

        // Booking Modal Functions
        let currentMatchData = null;
        let currentTransactionCode = null; // Store transaction code for cancellation

        function openBookingModal(matchId) {
            // Check if user is authenticated
            if (!isAuthenticated) {
                // Redirect to login with return URL
                window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
                return;
            }

            // Find match data
            currentMatchData = matchesData.find(m => m.id === matchId);
            if (!currentMatchData) {
                showBookingError('Data pertandingan tidak ditemukan');
                return;
            }

            // Check if sales are active
            if (!currentMatchData.is_sales_active) {
                const message = currentMatchData.sales_status_message || 'Penjualan tiket tidak tersedia saat ini';
                showBookingError(message);
                return;
            }

            // Set match ID
            document.getElementById('match-id').value = matchId;
            document.getElementById('booking-modal-title').textContent = `${currentMatchData.home_team} vs ${currentMatchData.away_team}`;
            
            // Update match info display
            const matchDateDisplay = document.getElementById('match-date-display');
            const matchVenueDisplay = document.getElementById('match-venue-display');
            if (matchDateDisplay) matchDateDisplay.textContent = currentMatchData.match_date || '-';
            if (matchVenueDisplay) matchVenueDisplay.textContent = currentMatchData.venue || '-';

            // Populate categories
            const categorySelect = document.getElementById('ticket-category');
            categorySelect.innerHTML = '<option value="" class="bg-gray-900">Pilih Kategori Tiket</option>';
            
            if (currentMatchData.categories.length === 0) {
                categorySelect.innerHTML = '<option value="" class="bg-gray-900" disabled>Tidak ada kategori tiket tersedia</option>';
                showBookingError('Tidak ada kategori tiket tersedia untuk pertandingan ini');
            } else {
                currentMatchData.categories.forEach(cat => {
                    const option = document.createElement('option');
                    option.value = cat.id;
                    option.textContent = `${cat.name} - Rp ${cat.price.toLocaleString('id-ID')}`;
                    option.className = 'bg-gray-900';
                    option.dataset.price = cat.price;
                    option.dataset.available = cat.available;
                    option.dataset.name = cat.name;
                    option.dataset.maxPurchase = cat.max_purchase_per_user || 10;
                    if (cat.available === 0) {
                        option.disabled = true;
                        option.textContent += ' (Habis)';
                    }
                    categorySelect.appendChild(option);
                });
            }

            // Reset form
            document.getElementById('quantity').value = 1;
            hideBookingError();
            updateSummary();
            updateTotalPrice();
            updateQuantityButtons();
            
            // Reset max purchase info
            const maxPurchaseInfo = document.getElementById('max-purchase-info');
            if (maxPurchaseInfo) {
                maxPurchaseInfo.textContent = 'Maksimal 10 tiket per transaksi';
            }

            // Show modal
            document.getElementById('booking-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeBookingModal() {
            document.getElementById('booking-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            currentMatchData = null;
            currentMatchFullData = null;
            currentTransactionCode = null; // Clear transaction code when modal is closed
            hideBookingError();
        }

        // Close modal handlers
        document.getElementById('close-booking-modal').addEventListener('click', closeBookingModal);
        document.getElementById('booking-modal-backdrop').addEventListener('click', closeBookingModal);
        document.getElementById('cancel-booking-btn').addEventListener('click', closeBookingModal);

        // Show/Hide error
        function showBookingError(message) {
            const errorDiv = document.getElementById('booking-error');
            const errorMessage = document.getElementById('booking-error-message');
            errorMessage.textContent = message;
            errorDiv.classList.remove('hidden');
        }

        function hideBookingError() {
            document.getElementById('booking-error').classList.add('hidden');
        }

        // Update summary
        function updateSummary() {
            const categorySelect = document.getElementById('ticket-category');
            const quantity = parseInt(document.getElementById('quantity').value) || 0;
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            
            if (selectedOption && selectedOption.value) {
                document.getElementById('summary-category').textContent = selectedOption.dataset.name || '-';
                document.getElementById('summary-quantity').textContent = `${quantity} tiket`;
            } else {
                document.getElementById('summary-category').textContent = '-';
                document.getElementById('summary-quantity').textContent = '-';
            }
        }

        // Update total price and category info
        function updateTotalPrice() {
            const categorySelect = document.getElementById('ticket-category');
            const quantity = parseInt(document.getElementById('quantity').value) || 0;
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            
            if (selectedOption && selectedOption.value) {
                const price = parseFloat(selectedOption.dataset.price) || 0;
                const available = parseInt(selectedOption.dataset.available) || 0;
                const total = price * quantity;
                
                document.getElementById('price-per-ticket').textContent = `Rp ${price.toLocaleString('id-ID')}`;
                document.getElementById('total-price').textContent = `Rp ${total.toLocaleString('id-ID')}`;
                
                // Update available info
                const availableInfo = document.getElementById('category-available-info');
                if (available > 0) {
                    availableInfo.textContent = `Tersedia: ${available} tiket`;
                    availableInfo.className = 'text-xs text-emerald-300/80 mt-1';
                } else {
                    availableInfo.textContent = 'Tiket habis';
                    availableInfo.className = 'text-xs text-rose-300/80 mt-1';
                }
                
                // Validate quantity against available stock and max purchase limit
                const maxPurchasePerUser = parseInt(selectedOption.dataset.maxPurchase) || 10;
                const maxAllowed = Math.min(available, maxPurchasePerUser);
                
                if (quantity > available) {
                    showBookingError(`Jumlah tiket melebihi stok. Tersedia: ${available} tiket`);
                    document.getElementById('quantity').value = available;
                    updateTotalPrice();
                } else if (quantity > maxPurchasePerUser) {
                    showBookingError(`Jumlah tiket melebihi batas pembelian per user. Maksimal: ${maxPurchasePerUser} tiket`);
                    document.getElementById('quantity').value = maxPurchasePerUser;
                    updateTotalPrice();
                } else {
                    hideBookingError();
                }
            } else {
                document.getElementById('price-per-ticket').textContent = 'Rp 0';
                document.getElementById('total-price').textContent = 'Rp 0';
                document.getElementById('category-available-info').textContent = '';
            }
            
            updateSummary();
        }

        // Quantity controls
        document.getElementById('quantity-increase').addEventListener('click', function() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value) || 1;
            // Check available stock and purchase limit
            const categorySelect = document.getElementById('ticket-category');
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            
            let maxValue = 10;
            if (selectedOption && selectedOption.value) {
                const available = parseInt(selectedOption.dataset.available) || 0;
                const maxPurchasePerUser = parseInt(selectedOption.dataset.maxPurchase) || 10;
                maxValue = Math.min(maxPurchasePerUser, available);
            }
            
            const actualMax = maxValue;
            
            if (currentValue < actualMax) {
                quantityInput.value = currentValue + 1;
                updateTotalPrice();
                updateQuantityButtons();
            }
        });

        document.getElementById('quantity-decrease').addEventListener('click', function() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value) || 1;
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
                updateTotalPrice();
                updateQuantityButtons();
            }
        });

        // Update quantity buttons state
        function updateQuantityButtons() {
            const quantityInput = document.getElementById('quantity');
            const quantity = parseInt(quantityInput.value) || 1;
            const categorySelect = document.getElementById('ticket-category');
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            
            if (selectedOption && selectedOption.value) {
                const available = parseInt(selectedOption.dataset.available) || 0;
                const maxPurchasePerUser = parseInt(selectedOption.dataset.maxPurchase) || 10;
                const maxValue = Math.min(maxPurchasePerUser, available);
                
                // Update max purchase info text
                const maxPurchaseInfo = document.getElementById('max-purchase-info');
                if (maxPurchaseInfo) {
                    maxPurchaseInfo.textContent = `Maksimal ${maxPurchasePerUser} tiket per user untuk kategori ini`;
                }
                
                document.getElementById('quantity-decrease').disabled = quantity <= 1;
                document.getElementById('quantity-increase').disabled = quantity >= maxValue;
                quantityInput.max = maxValue;
            } else {
                document.getElementById('quantity-decrease').disabled = quantity <= 1;
                document.getElementById('quantity-increase').disabled = quantity >= 10;
                quantityInput.max = 10;
            }
        }

        document.getElementById('ticket-category').addEventListener('change', function() {
            updateTotalPrice();
            updateQuantityButtons();
            hideBookingError();
        });
        
        document.getElementById('quantity').addEventListener('input', function() {
            updateTotalPrice();
            updateQuantityButtons();
        });

        // Handle booking form submit
        document.getElementById('booking-form').addEventListener('submit', async function(e) {
            e.preventDefault();

            if (!isAuthenticated) {
                window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
                return;
            }

            const formData = {
                match_id: document.getElementById('match-id').value,
                ticket_category_id: document.getElementById('ticket-category').value,
                quantity: document.getElementById('quantity').value,
            };

            // Validate
            if (!formData.ticket_category_id) {
                showBookingError('Pilih kategori tiket terlebih dahulu');
                document.getElementById('ticket-category').focus();
                return;
            }

            const selectedCategory = currentMatchData.categories.find(c => c.id == formData.ticket_category_id);
            if (!selectedCategory) {
                showBookingError('Kategori tiket tidak valid');
                return;
            }

            if (parseInt(formData.quantity) > selectedCategory.available) {
                showBookingError(`Tiket tidak tersedia. Tersisa ${selectedCategory.available} tiket`);
                document.getElementById('quantity').value = selectedCategory.available;
                updateTotalPrice();
                return;
            }

            if (parseInt(formData.quantity) < 1) {
                showBookingError('Jumlah tiket minimal 1');
                return;
            }

            // Show loading state
            const submitBtn = document.getElementById('submit-booking-btn');
            const submitBtnText = document.getElementById('submit-btn-text');
            const submitBtnSpinner = document.getElementById('submit-btn-spinner');
            
            submitBtn.disabled = true;
            submitBtnText.textContent = 'Memproses...';
            submitBtnSpinner.classList.remove('hidden');
            hideBookingError();

            try {
                // Get CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                
                // Make API call - using session-based auth
                const response = await fetch('/api/bookings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(formData),
                });

                const data = await response.json();

                // Reset loading state
                submitBtn.disabled = false;
                submitBtnText.textContent = 'Lanjutkan Pembayaran';
                submitBtnSpinner.classList.add('hidden');

                if (response.ok && data.status === 'success') {
                    // Store transaction code for potential cancellation
                    currentTransactionCode = data.data.transaction_code;
                    
                    // Close modal
                    closeBookingModal();

                    // Check if snap is available
                    if (typeof snap === 'undefined') {
                        alert('Error: Midtrans Snap tidak ter-load. Silakan refresh halaman dan coba lagi.');
                        console.error('Midtrans Snap is not loaded. Check data-client-key attribute.');
                        return;
                    }

                    // Open Midtrans Snap
                    snap.pay(data.data.snap_token, {
                        onSuccess: function(result) {
                            // Check transaction status from Midtrans API and update database
                            const transactionCode = data.data.transaction_code;
                            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                            
                            // Call check status endpoint to update database
                            fetch(`/api/bookings/${transactionCode}/check-status`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                                credentials: 'same-origin',
                            })
                            .then(response => response.json())
                            .then(checkData => {
                                if (checkData.status === 'success') {
                                    console.log('Status transaksi berhasil diupdate:', checkData.data.status);
                                } else {
                                    console.warn('Gagal update status transaksi:', checkData.message);
                                }
                            })
                            .catch(error => {
                                console.error('Error checking transaction status:', error);
                            })
                            .finally(() => {
                                // Clear transaction code and redirect to transactions page
                                currentTransactionCode = null;
                                alert('Pembayaran berhasil! Tiket Anda akan segera dikirim.');
                                window.location.href = '{{ route("user.transactions") }}';
                            });
                        },
                        onPending: function(result) {
                            // Clear transaction code since payment is pending (will be handled by notification)
                            currentTransactionCode = null;
                            alert('Menunggu pembayaran... Silakan selesaikan pembayaran Anda.');
                            window.location.href = '{{ route("matches") }}';
                        },
                        onError: function(result) {
                            // Clear transaction code
                            currentTransactionCode = null;
                            alert('Pembayaran gagal. Silakan coba lagi atau hubungi customer service.');
                            window.location.href = '{{ route("matches") }}';
                        },
                        onClose: function() {
                            // Cancel transaction when user closes the payment popup
                            if (currentTransactionCode) {
                                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                                
                                // Call cancel endpoint
                                fetch(`/api/bookings/${currentTransactionCode}/cancel`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                        'X-Requested-With': 'XMLHttpRequest',
                                    },
                                    credentials: 'same-origin',
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.status === 'success') {
                                        console.log('Transaksi berhasil dibatalkan');
                                    } else {
                                        console.error('Gagal membatalkan transaksi:', data.message);
                                    }
                                })
                                .catch(error => {
                                    console.error('Error membatalkan transaksi:', error);
                                })
                                .finally(() => {
                                    // Clear transaction code and redirect
                                    currentTransactionCode = null;
                                    window.location.href = '{{ route("matches") }}';
                                });
                            } else {
                                // No transaction to cancel, just redirect
                                window.location.href = '{{ route("matches") }}';
                            }
                        }
                    });
                } else {
                    showBookingError(data.message || 'Terjadi kesalahan saat membuat pemesanan. Silakan coba lagi.');
                }
            } catch (error) {
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtnText.textContent = 'Lanjutkan Pembayaran';
                submitBtnSpinner.classList.add('hidden');
                showBookingError('Terjadi kesalahan. Silakan coba lagi atau refresh halaman.');
            }
        });
    </script>
</body>
</html>