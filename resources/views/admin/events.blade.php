<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Event Management</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">
    @php
        $loginUrl = Route::has('login') ? route('login') : url('/login');
        $registerUrl = Route::has('register') ? route('register') : url('/register');
    @endphp

    <div class="min-h-screen flex flex-col">
        @include('partials.navbar', ['isAdmin' => true])

        <aside id="admin-sidebar" class="fixed top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 bg-white/5 backdrop-blur-2xl border-r border-white/10">
            <div class="h-full flex flex-col justify-between py-8 px-6">
                <div class="space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-100/60 mb-3">Navigasi</p>
                        <nav class="space-y-2 text-sm font-medium text-emerald-100/80">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"></path></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('admin.event') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Event Management
                            </a>
                            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                User Management
                            </a>
                            <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Reports
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </aside>

        <main id="admin-content" class="flex-1 px-4 sm:px-6 lg:px-10 py-12 mt-24 transition-all duration-300 md:ml-64 md:mt-16">
            <div class="max-w-7xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-12 shadow-2xl">
                    <div class="blur-ball blur-ball--emerald -top-16 -left-16 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-16 hidden md:block"></div>

                    <div class="hero-content relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Match Management</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Kelola semua pertandingan dan tiket yang tersedia di platform FootTicket. Tambahkan pertandingan baru, edit detail tiket, dan pantau ketersediaan tiket.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <button class="inline-flex items-center gap-2 bg-white/10 text-white px-5 py-2.5 rounded-lg font-semibold text-sm border border-white/20 hover:bg-white/15 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Ekspor Data
                                </button>
                                <button class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Refresh
                                </button>
                            </div>
                        </div>

                        <!-- Match Overview Cards -->
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Total Pertandingan</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $totalEvents }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $activeEvents }} Aktif</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Total pertandingan dalam sistem</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Tiket Terjual</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($ticketsSold) }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Total tiket terjual</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Ketersediaan Tiket</p>
                                <div class="flex items-end gap-3">
                                    @php
                                        $availability = $totalCapacity > 0 ? round((($totalCapacity - $ticketsSold) / $totalCapacity) * 100) : 0;
                                    @endphp
                                    <span class="text-3xl font-semibold text-white">{{ $availability }}%</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">
                                        {{ $availability >= 50 ? 'Baik' : ($availability >= 25 ? 'Menipis' : 'Terbatas') }}
                                    </span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Rata-rata ketersediaan tiket</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Pertandingan Mendatang</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $upcomingEvents }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">Akan Datang</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Pertandingan akan datang</p>
                            </div>
                        </div>

                        <!-- Matches List -->
                        <div class="glass-card rounded-3xl p-8 mt-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        Daftar Pertandingan
                                    </h2>
                                    <p class="text-sm text-emerald-100/70">Klik pertandingan untuk mengelola detail dan kategori tiket</p>
                                </div>
                            </div>

                            <div id="matches-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Add New Match card and Match cards will be dynamically rendered here -->
                            </div>
                        </div>

                        <!-- Ticket Management Section -->
                        <div data-tab-content="ticket" class="space-y-8 mt-8 hidden">
                            <!-- Category & Pricing -->
                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            A. Category & Pricing
                                        </h2>
                                        <p class="text-sm text-emerald-100/70">Kelola kategori tiket dan harga per kategori</p>
                                    </div>
                                    <button id="add-category-ticket-btn" class="inline-flex items-center gap-2 bg-emerald-400/90 text-emerald-950 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-emerald-300 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Tambah Kategori
                                    </button>
                                </div>
                                
                                <div class="overflow-x-auto">
                                    <div id="ticket-categories-table-container">
                                        <p class="text-emerald-100/60 text-center py-8">Pilih pertandingan untuk melihat kategori tiket</p>
                                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="px-6 sm:px-10 pb-8 text-center text-xs text-emerald-100/60">
            &copy; {{ date('Y') }} FootTicket. Hak cipta dilindungi.
        </footer>
    </div>

    <!-- Match Detail Modal -->
    <div id="match-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="modal-backdrop"></div>
            <div class="inline-block w-full max-w-4xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-white" id="modal-match-name">Match Detail</h2>
                            <p class="text-sm text-emerald-100/70 mt-1" id="modal-match-info"></p>
                        </div>
                        <button id="close-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">Kategori Kursi & Harga Tiket</h3>
                            <button id="add-category-btn" class="inline-flex items-center gap-2 bg-emerald-400/90 text-emerald-950 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-emerald-300 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Kategori
                            </button>
                        </div>
                        <div id="categories-list" class="space-y-4">
                            <!-- Categories will be dynamically loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Match Modal -->
    <div id="match-form-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="match-modal-backdrop"></div>
            <div class="inline-block w-full max-w-2xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="match-form-title">Tambah Pertandingan Baru</h3>
                        <button id="close-match-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="match-form">
                        <input type="hidden" id="match-id" name="match_id">
                        <div class="space-y-4">
                                <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama Pertandingan</label>
                                <input type="text" id="home-team" name="home_team" placeholder="Contoh: Manchester United vs Manchester City" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal Pertandingan</label>
                                <input type="date" id="match-date" name="match_date" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Waktu Mulai</label>
                                    <input type="time" id="match-start-time" name="match_start_time" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Waktu Selesai</label>
                                    <input type="time" id="match-end-time" name="match_end_time" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Lokasi / Venue</label>
                                <input type="text" id="match-location" name="match_location" placeholder="Contoh: Old Trafford, Manchester" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tournament / Kompetisi</label>
                                <select id="match-league" name="match_league" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                    <option value="" class="bg-gray-900">Pilih Tournament</option>
                                    <option value="Premier League" class="bg-gray-900">Premier League</option>
                                    <option value="La Liga" class="bg-gray-900">La Liga</option>
                                    <option value="Champions League" class="bg-gray-900">Champions League</option>
                                    <option value="Serie A" class="bg-gray-900">Serie A</option>
                                    <option value="Bundesliga" class="bg-gray-900">Bundesliga</option>
                                    <option value="Lainnya" class="bg-gray-900">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Status</label>
                                <select id="match-status" name="match_status" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                    <option value="draft" class="bg-gray-900" selected>Draft</option>
                                    <option value="aktif" class="bg-gray-900">Aktif</option>
                                    <option value="selesai" class="bg-gray-900">Selesai</option>
                                    <option value="dibatalkan" class="bg-gray-900">Dibatalkan</option>
                                </select>
                                <p class="text-xs text-emerald-100/60 mt-1">Status akan otomatis berubah menjadi "Aktif" saat waktu mulai pertandingan tiba</p>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-match-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                                    Simpan Pertandingan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Category Modal -->
    <div id="category-form-modal" class="fixed inset-0 z-[70] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="category-modal-backdrop"></div>
            <div class="inline-block w-full max-w-md p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="category-form-title">Tambah Kategori Tiket</h3>
                        <button id="close-category-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="category-form">
                        <input type="hidden" id="category-id" name="category_id">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama Kategori</label>
                                <input type="text" id="category-name" name="category_name" placeholder="Contoh: VIP, Premium, Reguler" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Harga Tiket</label>
                                    <input type="number" id="category-price" name="category_price" placeholder="0" min="0" step="1000" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Kapasitas</label>
                                    <input type="number" id="category-capacity" name="category_capacity" placeholder="100" min="1" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Deskripsi</label>
                                <textarea id="category-description" name="category_description" rows="3" placeholder="Deskripsi kategori tiket..." class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"></textarea>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-category-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                                    Simpan Kategori
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Matches Data from Database
        const matchesData = @json($events->mapWithKeys(function ($event) {
            return [$event->id => [
                'id' => $event->id,
                'name' => $event->name,
                'date' => $event->formatted_date,
                'time' => $event->formatted_time,
                'location' => $event->location,
                'league' => $event->league,
                'status' => $event->status,
                'description' => $event->description,
                'categories' => $event->ticketCategories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'price' => (float) $category->price,
                        'capacity' => $category->capacity,
                        'description' => $category->description,
                    ];
                })->toArray(),
            ]];
        }));

        let currentMatchId = null;
        let currentMatchData = null;
        let editingCategoryId = null;

        // League gradient colors mapping
        const leagueColors = {
            'Premier League': 'from-emerald-500/80 to-teal-600/80',
            'La Liga': 'from-rose-500/80 to-red-600/80',
            'Champions League': 'from-purple-500/80 to-indigo-600/80',
            'Serie A': 'from-amber-500/80 to-orange-600/80',
            'Bundesliga': 'from-emerald-500/80 to-green-600/80',
            'Lainnya': 'from-cyan-500/80 to-blue-600/80'
        };

        // Render "Add New Match" card
        function renderAddMatchCard() {
            const matchesGrid = document.getElementById('matches-grid');
            
            const addMatchCard = document.createElement('div');
            addMatchCard.className = 'add-match-card cursor-pointer rounded-2xl bg-gradient-to-br from-emerald-500/10 to-teal-500/10 border-2 border-dashed border-emerald-400/30 hover:border-emerald-400/50 hover:bg-emerald-500/15 transition-all duration-300 flex items-center justify-center min-h-[280px]';
            addMatchCard.id = 'add-match-card';
            
            addMatchCard.innerHTML = `
                <div class="text-center px-6 py-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-400/20 border-2 border-emerald-400/40 mb-4">
                        <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Tambah Pertandingan Baru</h3>
                    <p class="text-sm text-emerald-100/70">Klik untuk menambahkan pertandingan baru ke dalam sistem</p>
                </div>
            `;
            
            addMatchCard.addEventListener('click', function() {
                document.getElementById('match-form-title').textContent = 'Tambah Pertandingan Baru';
                document.getElementById('match-form').reset();
                document.getElementById('match-id').value = '';
                document.getElementById('match-status').value = 'draft';
                document.getElementById('match-form-modal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
            
            matchesGrid.appendChild(addMatchCard);
        }

        // Render all matches
        function renderMatches() {
            const matchesGrid = document.getElementById('matches-grid');
            matchesGrid.innerHTML = '';

            // Add the "Add New Match" card first
            renderAddMatchCard();

            // Check if there are any matches
            if (!matchesData || Object.keys(matchesData).length === 0) {
                const emptyState = document.createElement('div');
                emptyState.className = 'col-span-full text-center py-12';
                emptyState.innerHTML = `
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-500/10 border-2 border-emerald-400/20 mb-4">
                        <svg class="w-10 h-10 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Pertandingan</h3>
                    <p class="text-emerald-100/70 mb-6">Mulai dengan menambahkan pertandingan pertama Anda</p>
                `;
                matchesGrid.appendChild(emptyState);
                return;
            }

            Object.keys(matchesData).forEach(matchId => {
                const match = matchesData[matchId];
                const leagueColor = leagueColors[match.league] || leagueColors['Lainnya'];
                const statusBadge = match.status === 'aktif' ? 'Aktif' : match.status === 'draft' ? 'Draft' : match.status === 'selesai' ? 'Selesai' : match.status === 'dibatalkan' ? 'Dibatalkan' : match.status;
                const ticketStatus = match.categories && match.categories.length > 0 ? 'Tiket Tersedia' : 'Belum Ada Kategori';
                const ticketStatusClass = match.categories && match.categories.length > 0 ? 'bg-emerald-500/20 text-emerald-200' : 'bg-gray-500/20 text-gray-200';
                const matchName = match.name;

                const matchCard = document.createElement('div');
                matchCard.className = 'match-card cursor-pointer rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-emerald-400/30 transition-all duration-300 overflow-hidden';
                matchCard.setAttribute('data-match-id', matchId);
                matchCard.setAttribute('data-match-name', matchName);
                matchCard.setAttribute('data-match-date', match.date);
                matchCard.setAttribute('data-match-time', match.time);
                matchCard.setAttribute('data-match-location', match.location);
                matchCard.setAttribute('data-match-league', match.league);

                matchCard.innerHTML = `
                    <div class="bg-gradient-to-r ${leagueColor} px-6 py-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-white uppercase">${match.league}</span>
                            <span class="text-xs bg-white/20 text-white px-2 py-1 rounded-full">${statusBadge}</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-white mb-2">${matchName}</h3>
                        <div class="space-y-2 text-sm text-emerald-100/80 mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>${match.date} • ${match.time}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>${match.location}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <span class="text-xs text-emerald-200">${match.categories ? match.categories.length : 0} Kategori Tiket</span>
                            <span class="text-xs ${ticketStatusClass} px-2 py-1 rounded-full">${ticketStatus}</span>
                        </div>
                    </div>
                `;

                matchCard.addEventListener('click', function() {
                    openMatchDetail(matchId);
                });

                matchesGrid.appendChild(matchCard);
            });
        }

        // Open match detail modal
        function openMatchDetail(matchId) {
            const match = matchesData[matchId];
            if (!match) return;

            currentMatchId = matchId;
            currentMatchData = match;

            const matchName = match.name;
            document.getElementById('modal-match-name').textContent = matchName;
            document.getElementById('modal-match-info').textContent = `${match.date} • ${match.time} • ${match.location} • ${match.league}`;

            loadCategories();
            document.getElementById('match-detail-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Load categories
        function loadCategories() {
            const categoriesList = document.getElementById('categories-list');
            categoriesList.innerHTML = '';

            if (!currentMatchData || !currentMatchData.categories || currentMatchData.categories.length === 0) {
                categoriesList.innerHTML = '<p class="text-emerald-100/60 text-center py-8">Belum ada kategori tiket. Klik "Tambah Kategori" untuk menambahkan.</p>';
                return;
            }

            currentMatchData.categories.forEach(category => {
                const categoryCard = document.createElement('div');
                categoryCard.className = 'rounded-xl bg-white/5 border border-white/10 p-6';
                categoryCard.innerHTML = `
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="text-lg font-semibold text-white">${category.name}</h4>
                                <span class="text-xl font-bold text-emerald-300">Rp ${formatCurrency(category.price)}</span>
                            </div>
                            <p class="text-sm text-emerald-100/70">${category.description || 'Tidak ada deskripsi'}</p>
                        </div>
                        <div class="flex gap-2 ml-4">
                            <button onclick="editCategory(${category.id})" class="text-emerald-200 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button onclick="deleteCategory(${category.id})" class="text-rose-400 hover:text-rose-300 transition p-2 rounded-lg hover:bg-white/10">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
                categoriesList.appendChild(categoryCard);
            });
        }

        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        }

        // Format time
        function formatTime(timeString) {
            return timeString + ' WIB';
        }

        // Close match form modal
        document.getElementById('close-match-modal').addEventListener('click', closeMatchFormModal);
        document.getElementById('match-modal-backdrop').addEventListener('click', closeMatchFormModal);
        document.getElementById('cancel-match-btn').addEventListener('click', closeMatchFormModal);

        function closeMatchFormModal() {
            document.getElementById('match-form-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Check and update match status based on start time
        function checkMatchStatus(match) {
            const now = new Date();
            const matchDate = new Date(match.date);
            const [hours, minutes] = match.startTime.split(':');
            matchDate.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            
            if (match.status === 'Draft' && now >= matchDate) {
                return 'Aktif';
            }
            return match.status;
        }

        // Match form submit
        document.getElementById('match-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const matchId = document.getElementById('match-id').value;
            const matchName = document.getElementById('home-team').value;
            const matchDate = document.getElementById('match-date').value;
            const matchStartTime = document.getElementById('match-start-time').value;
            const matchEndTime = document.getElementById('match-end-time').value;
            const matchLocation = document.getElementById('match-location').value;
            const matchLeague = document.getElementById('match-league').value;
            let matchStatus = document.getElementById('match-status').value;

            const formData = {
                name: matchName,
                date: matchDate,
                time: matchStartTime,
                location: matchLocation,
                league: matchLeague,
                status: matchStatus,
                description: '',
            };

            const url = matchId 
                ? `/admin/events/${matchId}`
                : '/admin/events';
            const method = matchId ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload to get fresh data
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan pertandingan'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan pertandingan');
            });
        });

        // Close match detail modal
        document.getElementById('close-modal').addEventListener('click', closeMatchModal);
        document.getElementById('modal-backdrop').addEventListener('click', closeMatchModal);

        function closeMatchModal() {
            document.getElementById('match-detail-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Add category button
        document.getElementById('add-category-btn').addEventListener('click', function() {
            document.getElementById('category-form-title').textContent = 'Tambah Kategori Tiket';
            document.getElementById('category-form').reset();
            document.getElementById('category-id').value = '';
            editingCategoryId = null;
            document.getElementById('category-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });

        // Close category form modal
        document.getElementById('close-category-modal').addEventListener('click', closeCategoryModal);
        document.getElementById('category-modal-backdrop').addEventListener('click', closeCategoryModal);
        document.getElementById('cancel-category-btn').addEventListener('click', closeCategoryModal);

        function closeCategoryModal() {
            document.getElementById('category-form-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Edit category
        window.editCategory = function(categoryId) {
            const category = currentMatchData.categories.find(cat => cat.id === categoryId);
            if (!category) return;

            editingCategoryId = categoryId;
            document.getElementById('category-form-title').textContent = 'Edit Kategori Tiket';
            document.getElementById('category-id').value = category.id;
            document.getElementById('category-name').value = category.name;
            document.getElementById('category-price').value = category.price;
            document.getElementById('category-description').value = category.description || '';
            document.getElementById('category-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        // Delete category
        window.deleteCategory = function(categoryId) {
            if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
                fetch(`/admin/events/${currentMatchId}/categories/${categoryId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Gagal menghapus kategori'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus kategori');
                });
            }
        };

        // Category form submit
        document.getElementById('category-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const categoryId = document.getElementById('category-id').value;
            const categoryName = document.getElementById('category-name').value;
            const categoryPrice = parseFloat(document.getElementById('category-price').value);
            const categoryCapacity = parseInt(document.getElementById('category-capacity')?.value || 100);
            const categoryDescription = document.getElementById('category-description').value;

            const formData = {
                    name: categoryName,
                    price: categoryPrice,
                capacity: categoryCapacity,
                description: categoryDescription,
            };

            const url = categoryId 
                ? `/admin/events/${currentMatchId}/categories/${categoryId}`
                : `/admin/events/${currentMatchId}/categories`;
            const method = categoryId ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan kategori'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan kategori');
            });
        });

        // Auto-update match status when start time arrives
        function autoUpdateMatchStatus() {
            Object.keys(matchesData).forEach(matchId => {
                const match = matchesData[matchId];
                if (match.status === 'draft') {
                    // Parse the date and time
                    const dateParts = match.date.split(' ');
                    const monthMap = {
                        'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'Mei': 4, 'Jun': 5,
                        'Jul': 6, 'Agu': 7, 'Sep': 8, 'Okt': 9, 'Nov': 10, 'Des': 11
                    };
                    const day = parseInt(dateParts[0]);
                    const month = monthMap[dateParts[1]];
                    const year = parseInt(dateParts[2]);
                    
                    const [hours, minutes] = match.time.replace(' WIB', '').split(':');
                    const matchDateTime = new Date(year, month, day, parseInt(hours), parseInt(minutes), 0, 0);
                    const now = new Date();
                    
                    if (now >= matchDateTime) {
                        // This would need to be updated via API call in a real implementation
                        // For now, just update the local data
                        match.status = 'aktif';
                        renderMatches();
                    }
                }
            });
        }

        // Check match status every minute
        setInterval(autoUpdateMatchStatus, 60000);

        // Initial render
        renderMatches();
    </script>
</body>
</html>