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
                            <a href="{{ route('admin.event') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Event Management</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Lihat semua event yang dijadwalkan dalam format kalender. Pantau jadwal pertandingan, kelola timeline event, dan pastikan tidak ada konflik jadwal.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <button class="inline-flex items-center gap-2 bg-white/10 text-white px-5 py-2.5 rounded-lg font-semibold text-sm border border-white/20 hover:bg-white/15 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Ekspor Kalender
                                </button>
                                <button class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Refresh
                                </button>
                            </div>
                        </div>

                        <!-- Event Overview Cards -->
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Total Event</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $totalEvents }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $activeEvents }} Aktif</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Total event dalam sistem</p>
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
                                <p class="text-emerald-100/80 text-sm mb-2">Event Mendatang</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $upcomingEvents }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">Akan Datang</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Event akan datang</p>
                            </div>
                        </div>

                        <!-- Events Grid -->
                        <div class="glass-card rounded-3xl p-8 mt-8">
                            <div class="flex items-center justify-between mb-6 gap-4 flex-wrap">
                                <div class="min-w-0">
                                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        Daftar Event
                                    </h2>
                                    <p class="text-sm text-emerald-100/70">Klik event untuk mengelola kategori kursi dan harga tiket</p>
                                </div>
                                <!-- Search box -->
                                <div class="relative w-full sm:w-80">
                                    <input id="events-search-input" type="text" placeholder="Cari event, lokasi, format, status..." class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 pl-10 pr-9 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent">
                                    <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
                                    <button id="events-search-clear" class="hidden absolute right-2 top-1/2 -translate-y-1/2 text-emerald-200 hover:text-white p-1 rounded hover:bg-white/10" title="Bersihkan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Add New Event card and Event cards will be dynamically rendered here -->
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

    <!-- Event Detail Modal -->
    <div id="event-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="modal-backdrop"></div>

            <!-- Modal Panel -->
            <div class="inline-block w-full max-w-4xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <!-- Modal Header -->
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-white" id="modal-event-name">Event Detail</h2>
                            <p class="text-sm text-emerald-100/70 mt-1" id="modal-event-info"></p>
                        </div>
                        <div class="flex items-center gap-3 flex-wrap">
                            <!-- Close on the far right for consistent UX -->
                            <button id="close-modal" class="ml-auto text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10 order-2 sm:order-none">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            <!-- Toolbar group -->
                            <div class="flex items-center gap-3 order-1 sm:order-none w-full sm:w-auto">
                                <!-- Status compact -->
                                <div class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-3 h-10">
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.08em] text-emerald-100/70">Status</span>
                                    <div class="relative">
                                        <select id="modal-event-status-select" class="appearance-none bg-transparent text-sm font-semibold text-white pr-6 focus:outline-none focus:ring-0 focus:text-emerald-50">
                                            <option value="draft">Draft</option>
                                            <option value="aktif">Aktif</option>
                                            <option value="selesai">Selesai</option>
                                            <option value="dibatalkan">Dibatalkan</option>
                                        </select>
                                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center text-emerald-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 9l3.75 3 3.75-3"></path></svg>
                                        </span>
                                    </div>
                                </div>
                                <!-- Primary action -->
                                <button id="update-event-status-btn" class="inline-flex h-10 items-center gap-2 px-4 rounded-lg bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold text-sm shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Update Status</span>
                            </button>
                                <!-- Secondary action -->
                                <button id="edit-event-btn" class="inline-flex h-10 items-center gap-2 px-4 rounded-lg bg-white/10 text-emerald-100 border border-white/15 hover:bg-white/15 transition text-sm font-semibold shadow-lg shadow-black/10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                <span>Edit Event</span>
                        </button>
                            </div>
                        </div>
                    </div>

                    <!-- Matches Section -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-white">Daftar Pertandingan</h3>
                                <span id="matches-count" class="text-xs font-medium text-emerald-300/70 bg-emerald-500/10 px-2.5 py-1 rounded-full border border-emerald-400/20">
                                    <span id="matches-count-value">0</span> pertandingan
                                </span>
                            </div>
                            <button id="add-match-btn" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold text-sm shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Pertandingan
                            </button>
                        </div>

                        <!-- Matches List -->
                        <div id="matches-list" class="space-y-4 min-h-[120px]">
                            <!-- Loading State -->
                            <div id="matches-loading" class="hidden">
                                <div class="space-y-4">
                                    <div class="p-5 rounded-xl bg-white/5 border border-white/10 animate-pulse">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 flex items-center gap-4">
                                                <div class="w-16 h-16 rounded-full bg-white/10"></div>
                                                <div class="flex-1 space-y-2">
                                                    <div class="h-4 bg-white/10 rounded w-3/4"></div>
                                                    <div class="h-3 bg-white/10 rounded w-1/2"></div>
                                                </div>
                                                <div class="w-16 h-16 rounded-full bg-white/10"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-5 rounded-xl bg-white/5 border border-white/10 animate-pulse">
                                        <div class="flex items-center justify-between">
                                            <div class="flex-1 flex items-center gap-4">
                                                <div class="w-16 h-16 rounded-full bg-white/10"></div>
                                                <div class="flex-1 space-y-2">
                                                    <div class="h-4 bg-white/10 rounded w-3/4"></div>
                                                    <div class="h-3 bg-white/10 rounded w-1/2"></div>
                                                </div>
                                                <div class="w-16 h-16 rounded-full bg-white/10"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Empty State -->
                            <div id="matches-empty" class="hidden">
                                <div class="flex flex-col items-center justify-center py-12 px-4 rounded-xl bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10">
                                    <div class="w-20 h-20 rounded-full bg-emerald-500/10 flex items-center justify-center mb-4 border border-emerald-400/20">
                                        <svg class="w-10 h-10 text-emerald-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-semibold text-white mb-2">Belum Ada Pertandingan</h4>
                                    <p class="text-sm text-emerald-100/70 text-center mb-6 max-w-sm">
                                        Mulai dengan menambahkan pertandingan pertama untuk event ini. Klik tombol "Tambah Pertandingan" di atas.
                                    </p>
                                    <button id="add-match-empty-btn" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold text-sm shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        Tambah Pertandingan Pertama
                                    </button>
                                </div>
                            </div>

                            <!-- Error State -->
                            <div id="matches-error" class="hidden">
                                <div class="flex flex-col items-center justify-center py-12 px-4 rounded-xl bg-rose-500/10 border border-rose-400/20">
                                    <div class="w-16 h-16 rounded-full bg-rose-500/20 flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="text-lg font-semibold text-rose-200 mb-2">Gagal Memuat Pertandingan</h4>
                                    <p class="text-sm text-rose-200/70 text-center mb-4">
                                        Terjadi kesalahan saat memuat data pertandingan. Silakan coba lagi.
                                    </p>
                                    <button id="retry-load-matches-btn" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-rose-500/20 text-rose-200 border border-rose-400/30 hover:bg-rose-500/30 transition text-sm font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                        Coba Lagi
                                    </button>
                                </div>
                            </div>

                            <!-- Matches Content (will be populated dynamically) -->
                            <div id="matches-content" class="space-y-4">
                            <!-- Matches will be dynamically loaded here -->
                            </div>
                        </div>
                    </div>

                    <!-- Seat Categories Section -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">Kategori Kursi & Harga Tiket</h3>
                            <button id="add-category-btn" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold text-sm shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Kategori
                            </button>
                        </div>

                        <!-- Categories List -->
                        <div id="categories-list" class="space-y-4">
                            <!-- Categories will be dynamically loaded here -->
                        </div>
                    </div>

                    <!-- Staff Members Section -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">Petugas</h3>
                            <button id="add-staff-btn" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold text-sm shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Petugas
                            </button>
                        </div>

                        <!-- Staff List -->
                        <div id="staff-list" class="space-y-4">
                            <!-- Staff members will be dynamically loaded here -->
                        </div>
                    </div>
                    <div id="modal-event-image-container" class="mb-6 hidden relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 shadow-lg shadow-emerald-900/30">
                        <img id="modal-event-image" src="" alt="Poster Event" class="w-full h-56 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/70 via-emerald-900/20 to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Event Modal -->
    <div id="event-form-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="event-modal-backdrop"></div>
            <div class="inline-block w-full max-w-2xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="event-form-title">Tambah Event Baru</h3>
                        <button id="close-event-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="event-form" enctype="multipart/form-data">
                        <input type="hidden" id="event-id" name="event_id">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama Event</label>
                                <input type="text" id="event-name" name="name" placeholder="Contoh: Manchester United vs Manchester City" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Poster Event (Opsional)</label>
                                <div id="event-image-preview-container" class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 flex items-center justify-center min-h-[160px]">
                                    <img id="event-image-preview" src="" alt="Preview Poster Event" class="w-full h-full object-cover hidden">
                                    <div id="event-image-placeholder" class="text-emerald-100/60 text-sm flex flex-col items-center gap-2">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684L10.4 6.6a1 1 0 00.948.684h6.052a2 2 0 012 2v7.716a2 2 0 01-.553 1.378l-2.894 3.082A2 2 0 0115.19 22H5a2 2 0 01-2-2V5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 16l-2-2-3 3-2-2-3 3"></path></svg>
                                        <span>Belum ada gambar</span>
                                    </div>
                                </div>
                                <div class="mt-3 space-y-2">
                                    <label class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-sm font-semibold text-emerald-100 border border-white/20 hover:bg-white/15 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16c0 1.1.9 2 2 2h12a2 2 0 002-2V8.828a2 2 0 00-.586-1.414l-4.828-4.828A2 2 0 0013.172 2H6a2 2 0 00-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13l2 2 4-4"></path></svg>
                                        <span>Pilih Gambar</span>
                                        <input type="file" id="event-image" name="image" accept="image/*" class="hidden">
                                    </label>
                                    <p class="text-xs text-emerald-100/60">Format yang didukung: JPG, PNG, WEBP. Maksimal 2MB.</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal Mulai Event</label>
                                    <input type="date" id="event-start-date" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal Selesai Event</label>
                                    <input type="date" id="event-end-date" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent">
                                </div>
                                <!-- Hidden legacy fields to keep backend compatible -->
                                <input type="hidden" id="event-date" name="date">
                                <input type="hidden" id="event-end-date-hidden" name="end_date">
                                <input type="hidden" id="event-time" name="time">
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Lokasi / Venue</label>
                                 <input type="text" id="event-location" name="location" placeholder="Contoh: Old Trafford, Manchester" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                 <label class="block text-emerald-100/80 text-sm font-medium mb-2">Format Event</label>
                                 <select id="event-format" name="format" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                     <option value="" class="bg-gray-900">Pilih Format</option>
                                     <option value="League" class="bg-gray-900">League</option>
                                     <option value="Cup" class="bg-gray-900">Cup</option>
                                     <option value="Friendly Match" class="bg-gray-900">Friendly Match</option>
                                     <option value="Tournament" class="bg-gray-900">Tournament</option>
                                     <option value="Exhibition" class="bg-gray-900">Exhibition</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Status</label>
                                 <select id="event-status" name="status" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                     <option value="draft" class="bg-gray-900" selected>Draft</option>
                                     <option value="aktif" class="bg-gray-900">Aktif</option>
                                     <option value="selesai" class="bg-gray-900">Selesai</option>
                                     <option value="dibatalkan" class="bg-gray-900">Dibatalkan</option>
                                </select>
                            </div>
                             <div class="flex flex-col sm:flex-row gap-3 pt-4">
                                 <button type="button" id="cancel-event-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-emerald-100 border border-white/15 hover:bg-white/15 transition font-semibold shadow-inner shadow-black/10">
                                    Batal
                                </button>
                                 <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                    Simpan Event
                                 </button>
                             </div>
                         </div>
                     </form>
                 </div>
             </div>
         </div>
     </div>

    <!-- Add/Edit Match Modal -->
    <div id="match-form-modal" class="fixed inset-0 z-[70] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="match-modal-backdrop"></div>
            <div class="inline-block w-full max-w-md p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="match-form-title">Tambah Pertandingan</h3>
                        <button id="close-match-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="match-form" enctype="multipart/form-data">
                        <input type="hidden" id="match-id" name="match_id">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tim Tuan Rumah</label>
                                <input type="text" id="match-home-team" name="home_team" placeholder="Contoh: Manchester United" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tim Tamu</label>
                                <input type="text" id="match-away-team" name="away_team" placeholder="Contoh: Manchester City" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Logo Tim Tuan Rumah</label>
                                    <div id="match-home-logo-preview-container" class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 flex items-center justify-center min-h-[140px]">
                                        <img id="match-home-logo-preview" src="" alt="Logo Tim Tuan Rumah" class="w-full h-full object-cover hidden">
                                        <div id="match-home-logo-placeholder" class="text-emerald-100/60 text-sm flex flex-col items-center gap-2">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                            <span>Belum ada logo</span>
                                        </div>
                                    </div>
                                    <label class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-sm font-semibold text-emerald-100 border border-white/20 hover:bg-white/15 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16c0 1.1.9 2 2 2h12a2 2 0 002-2V8.828a2 2 0 00-.586-1.414l-4.828-4.828A2 2 0 0013.172 2H6a2 2 0 00-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13l2 2 4-4"></path></svg>
                                        <span>Pilih Logo</span>
                                        <input type="file" id="match-home-logo" name="home_team_logo" accept="image/*" class="hidden">
                                    </label>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Logo Tim Tamu</label>
                                    <div id="match-away-logo-preview-container" class="relative overflow-hidden rounded-2xl border border-white/10 bg-white/5 flex items-center justify-center min-h-[140px]">
                                        <img id="match-away-logo-preview" src="" alt="Logo Tim Tamu" class="w-full h-full object-cover hidden">
                                        <div id="match-away-logo-placeholder" class="text-emerald-100/60 text-sm flex flex-col items-center gap-2">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                            <span>Belum ada logo</span>
                                        </div>
                                    </div>
                                    <label class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-3 text-sm font-semibold text-emerald-100 border border-white/20 hover:bg-white/15 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16c0 1.1.9 2 2 2h12a2 2 0 002-2V8.828a2 2 0 00-.586-1.414l-4.828-4.828A2 2 0 0013.172 2H6a2 2 0 00-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13l2 2 4-4"></path></svg>
                                        <span>Pilih Logo</span>
                                        <input type="file" id="match-away-logo" name="away_team_logo" accept="image/*" class="hidden">
                                    </label>
                                </div>
                            </div>
                             <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                             <div>
                                     <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal Mulai Tiket</label>
                                     <input type="date" id="match-start-date" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                             </div>
                                 <div>
                                     <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal Selesai Tiket</label>
                                     <input type="date" id="match-end-date" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent">
                                 </div>
                                 <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                 <div>
                                         <label class="block text-emerald-100/80 text-sm font-medium mb-2">Kick-off Date</label>
                                         <input type="date" id="kickoff-date" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                 </div>
                                     <div>
                                         <label class="block text-emerald-100/80 text-sm font-medium mb-2">Kick-off Time</label>
                                         <input type="time" id="kickoff-time" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                     </div>
                                 </div>
                                 <!-- Hidden legacy field to keep backend compatible -->
                                 <input type="hidden" id="match-date" name="match_date">
                                 <input type="hidden" id="match-start-time" name="start_time">
                                 <input type="hidden" id="match-end-time" name="end_time">
                                 <input type="hidden" id="match-sales-start-date" name="sales_start_date">
                                 <input type="hidden" id="match-sales-end-date" name="sales_end_date">
                             </div>
                             <div>
                                 <label class="block text-emerald-100/80 text-sm font-medium mb-2">Venue (Opsional)</label>
                                 <input type="text" id="match-venue" name="venue" placeholder="Contoh: Old Trafford" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent">
                             </div>
                             <div>
                                 <label class="block text-emerald-100/80 text-sm font-medium mb-2">Status</label>
                                 <select id="match-status" name="status" class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                     <option value="scheduled" class="bg-gray-900">Terjadwal</option>
                                     <option value="live" class="bg-gray-900">Berlangsung</option>
                                     <option value="finished" class="bg-gray-900">Selesai</option>
                                     <option value="postponed" class="bg-gray-900">Ditunda</option>
                                     <option value="cancelled" class="bg-gray-900">Dibatalkan</option>
                                 </select>
                             </div>
                             <div>
                                 <label class="block text-emerald-100/80 text-sm font-medium mb-2">Deskripsi (Opsional)</label>
                                 <textarea id="match-description" name="description" rows="3" placeholder="Deskripsi pertandingan..." class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"></textarea>
                             </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-match-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-emerald-100 border border-white/15 hover:bg-white/15 transition font-semibold shadow-inner shadow-black/10">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                    Simpan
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
                        <h3 class="text-xl font-bold text-white" id="category-form-title">Tambah Kategori</h3>
                        <button id="close-category-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="category-form" enctype="multipart/form-data">
                        <input type="hidden" id="category-id" name="category_id">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama Kategori</label>
                                <input type="text" id="category-name" name="category_name" placeholder="Contoh: VIP, Premium, Reguler" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Harga Tiket (Rp)</label>
                                <input type="number" id="category-price" name="category_price" placeholder="0" min="0" step="1000" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Kapasitas Tiket</label>
                                <input type="number" id="category-capacity" name="category_capacity" placeholder="0" min="0" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Batas Pembelian per User</label>
                                    <input type="number" id="category-max-purchase" name="category_max_purchase" placeholder="10" min="1" max="50" value="10" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                                    <p class="text-xs text-emerald-100/60 mt-1">Maksimal tiket yang bisa dibeli per user</p>
                                </div>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Deskripsi</label>
                                <textarea id="category-description" name="category_description" rows="3" placeholder="Deskripsi kategori kursi..." class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"></textarea>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-category-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-emerald-100 border border-white/15 hover:bg-white/15 transition font-semibold shadow-inner shadow-black/10">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                    Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Staff Modal -->
    <div id="staff-form-modal" class="fixed inset-0 z-[70] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="staff-modal-backdrop"></div>
            <div class="inline-block w-full max-w-md p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="staff-form-title">Tambah Petugas</h3>
                        <button id="close-staff-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="staff-form" enctype="multipart/form-data">
                        <input type="hidden" id="staff-id" name="staff_id">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama Petugas</label>
                                <input type="text" id="staff-name" name="staff_name" placeholder="Contoh: John Doe" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Email</label>
                                <input type="email" id="staff-email" name="staff_email" placeholder="staff@example.com" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Password Akun</label>
                                <input type="password" id="staff-password" name="staff_password" placeholder="Minimal 8 karakter" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-staff-btn" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-emerald-100 border border-white/15 hover:bg-white/15 transition font-semibold shadow-inner shadow-black/10">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 text-emerald-950 font-semibold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-400/40 transition">
                                    Simpan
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

        // Event Cards Data from Database
        @php
            $eventsArray = [];
            foreach ($events as $event) {
                $eventsArray[$event->id] = [
                    'id' => $event->id,
                    'name' => $event->name,
                    'date' => $event->formatted_date,
                    'date_raw' => optional($event->date)->format('Y-m-d'),
                    'end_date_raw' => optional($event->end_date)->format('Y-m-d'),
                    'time' => $event->formatted_time,
                    'time_raw' => $event->time ? \Carbon\Carbon::parse($event->time)->format('H:i') : null,
                    'location' => $event->location,
                    'image_url' => $event->image_url,
                    'format' => $event->format,
                    'status' => $event->status,
                    'description' => $event->description,
                    'categories' => $event->ticketCategories->map(function ($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                            'price' => (float) $category->price,
                            'capacity' => $category->capacity,
                            'max_purchase_per_user' => $category->max_purchase_per_user ?? 10,
                            'description' => $category->description,
                        ];
                    })->toArray(),
                    'matches' => $event->matches->map(function ($match) {
                        return [
                            'id' => $match->id,
                            'home_team' => $match->home_team,
                            'away_team' => $match->away_team,
                            'match_date' => $match->formatted_date,
                            'match_date_raw' => $match->match_date->format('Y-m-d'),
                            'match_time' => $match->formatted_time,
                            'start_time' => $match->formatted_start_time,
                            'start_time_raw' => \Carbon\Carbon::parse($match->start_time)->format('H:i'),
                            'end_time' => $match->formatted_end_time,
                            'end_time_raw' => $match->end_time ? \Carbon\Carbon::parse($match->end_time)->format('H:i') : null,
                            'venue' => $match->venue,
                            'status' => $match->status,
                            'description' => $match->description,
                            'order' => $match->order,
                            'home_team_logo_url' => $match->home_team_logo_url,
                            'away_team_logo_url' => $match->away_team_logo_url,
                        ];
                    })->toArray(),
                    'staff' => $event->staff->map(function ($s) {
                        return [
                            'id' => $s->id,
                            'name' => $s->name,
                            'email' => $s->email,
                            'role' => $s->role,
                        ];
                    })->toArray()
                ];
            }
        @endphp
        const eventsData = @json($eventsArray);

        let currentEventId = null;
        let currentEventData = null;
        let editingCategoryId = null;
        let editingMatchId = null;
        let editingStaffId = null;
        let eventsSearchTerm = '';

        // Format gradient colors mapping
        const formatColors = {
            'League': 'from-emerald-500/80 to-teal-600/80',
            'Cup': 'from-purple-500/80 to-indigo-600/80',
            'Friendly Match': 'from-blue-500/80 to-cyan-600/80',
            'Tournament': 'from-rose-500/80 to-red-600/80',
            'Exhibition': 'from-yellow-500/80 to-orange-600/80'
        };

        const eventStatusMap = {
            'aktif': { label: 'Aktif', badgeClass: 'bg-emerald-500/20 text-emerald-200' },
            'draft': { label: 'Draft', badgeClass: 'bg-gray-500/20 text-gray-200' },
            'selesai': { label: 'Selesai', badgeClass: 'bg-amber-500/20 text-amber-200' },
            'dibatalkan': { label: 'Dibatalkan', badgeClass: 'bg-rose-500/20 text-rose-200' }
        };

        // Render "Add New Event" card
        function renderAddEventCard() {
            const eventsGrid = document.getElementById('events-grid');
            
            const addEventCard = document.createElement('div');
            addEventCard.className = 'add-event-card cursor-pointer rounded-2xl bg-gradient-to-br from-emerald-500/10 to-teal-500/10 border-2 border-dashed border-emerald-400/30 hover:border-emerald-400/50 hover:bg-emerald-500/15 transition-all duration-300 flex items-center justify-center min-h-[280px]';
            addEventCard.id = 'add-event-card';
            
            addEventCard.innerHTML = `
                <div class="text-center px-6 py-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-400/20 border-2 border-emerald-400/40 mb-4">
                        <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Add New Event</h3>
                    <p class="text-sm text-emerald-100/70">Click to add a new Event to the system.</p>
                </div>
            `;
            
            addEventCard.addEventListener('click', openCreateEventForm);
            
            eventsGrid.appendChild(addEventCard);
        }

        // Render all events
        function renderEvents() {
            const eventsGrid = document.getElementById('events-grid');
            eventsGrid.innerHTML = '';

            // Add the "Add New Event" card first
            renderAddEventCard();

            // Check if there are any events
            if (!eventsData || Object.keys(eventsData).length === 0) {
                const emptyState = document.createElement('div');
                emptyState.className = 'col-span-full text-center py-12';
                emptyState.innerHTML = `
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-500/10 border-2 border-emerald-400/20 mb-4">
                        <svg class="w-10 h-10 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Event</h3>
                    <p class="text-emerald-100/70 mb-6">Mulai dengan menambahkan event pertama Anda</p>
                `;
                eventsGrid.appendChild(emptyState);
                return;
            }

            const term = (eventsSearchTerm || '').toLowerCase().trim();
            const list = Object.keys(eventsData).filter(eventId => {
                if (!term) return true;
                const e = eventsData[eventId];
                return [
                    e.name,
                    e.location,
                    e.format,
                    e.status
                ].filter(Boolean).some(v => String(v).toLowerCase().includes(term));
            });

            if (list.length === 0) {
                const emptySearch = document.createElement('div');
                emptySearch.className = 'col-span-full text-center py-10 text-emerald-100/70';
                emptySearch.innerHTML = `Tidak ada event yang cocok untuk "<span class="text-emerald-300 font-semibold">${term}</span>"`;
                eventsGrid.appendChild(emptySearch);
            }

            list.forEach(eventId => {
                const event = eventsData[eventId];
                const formatColor = formatColors[event.format] || formatColors['League'];
                const statusInfo = eventStatusMap[event.status] || eventStatusMap['draft'];
                const statusBadge = statusInfo.label;
                const statusClass = statusInfo.badgeClass;
                const ticketStatus = event.categories && event.categories.length > 0 ? 'Tiket Tersedia' : 'Belum Ada Kategori';
                const ticketStatusClass = event.categories && event.categories.length > 0 ? 'bg-emerald-500/20 text-emerald-200' : 'bg-gray-500/20 text-gray-200';

                const eventCard = document.createElement('div');
                eventCard.className = 'event-card cursor-pointer rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-emerald-400/30 transition-all duration-300 overflow-hidden';
                eventCard.setAttribute('data-event-id', eventId);
                eventCard.setAttribute('data-event-name', event.name);
                eventCard.setAttribute('data-event-date', event.date);
                eventCard.setAttribute('data-event-time', event.time);
                eventCard.setAttribute('data-event-location', event.location);
                eventCard.setAttribute('data-event-format', event.format);

                const eventImageSection = event.image_url
                    ? `<div class="relative h-40 overflow-hidden">
                            <img src="${event.image_url}" alt="Poster ${event.name}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/80 via-emerald-900/30 to-transparent"></div>
                        </div>`
                    : '';

                eventCard.innerHTML = `
                    ${eventImageSection}
                    <div class="bg-gradient-to-r ${formatColor} px-6 py-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-white uppercase">${event.format}</span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs ${statusClass} px-2 py-1 rounded-full border border-white/20">${statusBadge}</span>
                                <button class="delete-event-btn text-white/60 hover:text-red-400 hover:bg-white/10 p-1.5 rounded-lg transition-all duration-200" data-event-id="${eventId}" data-event-name="${event.name}" title="Hapus Event">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-white mb-2">${event.name}</h3>
                        <div class="space-y-2 text-sm text-emerald-100/80 mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>${
                                    (function() {
                                        const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                                        const formatYmd = (ymd) => {
                                            if (!ymd) return '';
                                            const [y,m,d] = ymd.split('-');
                                            const monthName = months[(parseInt(m,10)||1)-1];
                                            return `${parseInt(d,10)} ${monthName} ${y}`;
                                        };
                                        const rangeText = (event.end_date_raw && event.end_date_raw !== event.date_raw)
                                            ? `${event.date} – ${formatYmd(event.end_date_raw)}`
                                            : event.date;
                                        // Card: tampilkan hanya rentang tanggal (tanpa waktu)
                                        return `${rangeText}`;
                                    })()
                                }</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>${event.location}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-emerald-200">${event.matches ? event.matches.length : 0} Pertandingan</span>
                            <span class="text-xs text-emerald-200">${event.categories ? event.categories.length : 0} Kategori Tiket</span>
                            </div>
                            <span class="text-xs ${ticketStatusClass} px-2 py-1 rounded-full">${ticketStatus}</span>
                        </div>
                    </div>
                `;

                // Attach click handler for card
                eventCard.addEventListener('click', function(e) {
                    // Don't open detail if clicking on delete button
                    if (!e.target.closest('.delete-event-btn')) {
                    openEventDetail(eventId);
                    }
                });

                // Attach delete button handler
                const deleteBtn = eventCard.querySelector('.delete-event-btn');
                if (deleteBtn) {
                    deleteBtn.addEventListener('click', function(e) {
                        e.stopPropagation(); // Prevent card click
                        deleteEvent(eventId, event.name);
                    });
                }

                eventsGrid.appendChild(eventCard);
            });
        }

        // Open event detail modal
        function openEventDetail(eventId) {
            const event = eventsData[eventId];
            if (!event) return;

            currentEventId = eventId;
            currentEventData = event;

            // Update modal header
            document.getElementById('modal-event-name').textContent = event.name;
            const statusInfo = eventStatusMap[event.status] || eventStatusMap['draft'];
            (function() {
                const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                const formatYmd = (ymd) => {
                    if (!ymd) return '';
                    const [y,m,d] = ymd.split('-');
                    const monthName = months[(parseInt(m,10)||1)-1];
                    return `${parseInt(d,10)} ${monthName} ${y}`;
                };
                const rangeText = (event.end_date_raw && event.end_date_raw !== event.date_raw)
                    ? `${event.date} – ${formatYmd(event.end_date_raw)}`
                    : event.date;
                document.getElementById('modal-event-info').textContent = `${rangeText}${event.time ? ' • ' + event.time : ''} • ${event.location} • ${event.format} • ${statusInfo.label}`;
            })();

            if (eventStatusSelect) {
                eventStatusSelect.value = event.status || 'draft';
            }

            // Load matches
            loadMatches();

            // Load categories
            loadCategories();

            // Load staff
            loadStaff();

            // Show modal
            document.getElementById('event-detail-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            if (modalEventImageContainer && modalEventImage) {
                if (event.image_url) {
                    modalEventImage.src = event.image_url;
                    modalEventImageContainer.classList.remove('hidden');
                } else {
                    modalEventImage.src = '';
                    modalEventImageContainer.classList.add('hidden');
                }
            }
        }

        // Delete event
        function deleteEvent(eventId, eventName) {
            // Show confirmation dialog
            if (!confirm(`Apakah Anda yakin ingin menghapus event "${eventName}"?\n\nTindakan ini tidak dapat dibatalkan dan semua kategori tiket yang terkait juga akan dihapus.`)) {
                return;
            }

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Show loading state
            const deleteBtn = document.querySelector(`.delete-event-btn[data-event-id="${eventId}"]`);
            if (deleteBtn) {
                deleteBtn.disabled = true;
                deleteBtn.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            }

            // Make DELETE request
            fetch(`/admin/events/${eventId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Gagal menghapus event');
                    });
                }
                return response.json();
            })
            .then(data => {
                // Remove event from eventsData
                delete eventsData[eventId];

                // Close modal if it's open for this event
                if (currentEventId === eventId) {
                    closeEventModal();
                    currentEventId = null;
                    currentEventData = null;
                }

                // Re-render events
                renderEvents();

                // Show success message and reload to update statistics
                alert('Event berhasil dihapus!');
                location.reload();
            })
            .catch(error => {
                console.error('Error deleting event:', error);
                alert('Gagal menghapus event: ' + error.message);
                
                // Restore delete button
                if (deleteBtn) {
                    deleteBtn.disabled = false;
                    deleteBtn.innerHTML = `
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    `;
                }
            });
        }

        // Search handlers with debounce
        const eventsSearchInput = document.getElementById('events-search-input');
        const eventsSearchClear = document.getElementById('events-search-clear');
        if (eventsSearchInput) {
            let typingTimer;
            const applySearch = () => {
                eventsSearchTerm = eventsSearchInput.value || '';
                if (eventsSearchClear) {
                    eventsSearchClear.classList.toggle('hidden', eventsSearchTerm.trim() === '');
                }
                renderEvents();
            };
            eventsSearchInput.addEventListener('input', function() {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(applySearch, 250);
            });
            eventsSearchClear?.addEventListener('click', function() {
                eventsSearchInput.value = '';
                applySearch();
                eventsSearchInput.focus();
            });
        }

        // Initial render
        renderEvents();

        // Close modal
        document.getElementById('close-modal').addEventListener('click', closeEventModal);
        document.getElementById('modal-backdrop').addEventListener('click', closeEventModal);

        function closeEventModal() {
            document.getElementById('event-detail-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Helper functions for matches state management
        function showMatchesLoading() {
            document.getElementById('matches-loading').classList.remove('hidden');
            document.getElementById('matches-empty').classList.add('hidden');
            document.getElementById('matches-error').classList.add('hidden');
            document.getElementById('matches-content').classList.add('hidden');
        }

        function showMatchesEmpty() {
            document.getElementById('matches-loading').classList.add('hidden');
            document.getElementById('matches-empty').classList.remove('hidden');
            document.getElementById('matches-error').classList.add('hidden');
            document.getElementById('matches-content').classList.add('hidden');
        }

        function showMatchesError() {
            document.getElementById('matches-loading').classList.add('hidden');
            document.getElementById('matches-empty').classList.add('hidden');
            document.getElementById('matches-error').classList.remove('hidden');
            document.getElementById('matches-content').classList.add('hidden');
        }

        function showMatchesContent() {
            document.getElementById('matches-loading').classList.add('hidden');
            document.getElementById('matches-empty').classList.add('hidden');
            document.getElementById('matches-error').classList.add('hidden');
            document.getElementById('matches-content').classList.remove('hidden');
        }

        function updateMatchesCount(count) {
            const countElement = document.getElementById('matches-count-value');
            if (countElement) {
                countElement.textContent = count;
            }
        }

        // Load matches
        function loadMatches() {
            const matchesContent = document.getElementById('matches-content');
            matchesContent.innerHTML = '';

            // Show loading state initially
            if (!currentEventData) {
                showMatchesLoading();
                updateMatchesCount(0);
                return;
            }

            const matches = currentEventData.matches || [];
            updateMatchesCount(matches.length);

            if (matches.length === 0) {
                showMatchesEmpty();
                return;
            }

            showMatchesContent();

            matches.forEach(match => {
                const statusMap = {
                    'scheduled': { label: 'Terjadwal', class: 'bg-blue-500/20 text-blue-200 border-blue-400/30' },
                    'live': { label: 'Berlangsung', class: 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30' },
                    'finished': { label: 'Selesai', class: 'bg-amber-500/20 text-amber-200 border-amber-400/30' },
                    'postponed': { label: 'Ditunda', class: 'bg-yellow-500/20 text-yellow-200 border-yellow-400/30' },
                    'cancelled': { label: 'Dibatalkan', class: 'bg-rose-500/20 text-rose-200 border-rose-400/30' }
                };
                const statusInfo = statusMap[match.status] || statusMap['scheduled'];
                const scoreDisplay = 'VS';
                
                const homeLogo = renderTeamLogo(match.home_team_logo_url, match.home_team);
                const awayLogo = renderTeamLogo(match.away_team_logo_url, match.away_team);
                
                // Format date and time - prioritize formatted versions
                const matchDate = match.match_date || match.formatted_date || '';
                const matchTime = match.match_time || match.formatted_time || match.start_time || '';
 
                const matchCard = document.createElement('div');
                matchCard.className = 'p-6 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all duration-200 group';
                matchCard.innerHTML = `
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <!-- Teams and VS Section -->
                            <div class="flex items-center justify-between gap-6 mb-4">
                                <!-- Home Team -->
                                <div class="flex flex-col items-center gap-3 text-center flex-1 min-w-0">
                                    <div class="w-20 h-20 flex-shrink-0">
                                    ${homeLogo}
                                </div>
                                    <div class="text-sm font-semibold text-white leading-tight break-words max-w-[120px]">${match.home_team}</div>
                                </div>
                                
                                <!-- VS and Time -->
                                <div class="text-center flex-shrink-0 px-4">
                                    <div class="text-3xl font-bold text-emerald-300 mb-2">${scoreDisplay}</div>
                                    <div class="text-xs text-emerald-100/70 whitespace-nowrap">
                                        ${matchDate ? `${matchDate}` : ''}${matchDate && matchTime ? ' • ' : ''}${matchTime ? `${matchTime}` : ''}
                                    </div>
                                </div>
                                
                                <!-- Away Team -->
                                <div class="flex flex-col items-center gap-3 text-center flex-1 min-w-0">
                                    <div class="w-20 h-20 flex-shrink-0">
                                    ${awayLogo}
                                </div>
                                    <div class="text-sm font-semibold text-white leading-tight break-words max-w-[120px]">${match.away_team}</div>
                            </div>
                        </div>
                            
                            <!-- Venue, Description, and Status -->
                            <div class="space-y-2 pt-3 border-t border-white/10">
                                ${match.venue ? `<p class="text-xs text-emerald-100/70 flex items-center gap-1.5"><svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span class="truncate">${match.venue}</span></p>` : ''}
                                ${match.description ? `<p class="text-sm text-emerald-100/70 leading-relaxed">${match.description}</p>` : ''}
                                <div class="flex items-center justify-between pt-1">
                                    <span class="inline-flex items-center gap-1.5 text-xs ${statusInfo.class} px-3 py-1.5 rounded-full border ${statusInfo.class.includes('border') ? '' : 'border-white/20'} font-medium">
                                        ${match.status === 'live' ? '<span class="w-1.5 h-1.5 bg-current rounded-full animate-pulse"></span>' : ''}
                                        ${statusInfo.label}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex items-start gap-2 flex-shrink-0 pt-1">
                            <button class="edit-match-btn text-emerald-200 hover:text-white transition p-2 rounded-lg hover:bg-white/10" data-match-id="${match.id}" title="Edit Pertandingan">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button class="delete-match-btn text-rose-400 hover:text-rose-300 transition p-2 rounded-lg hover:bg-white/10" data-match-id="${match.id}" title="Hapus Pertandingan">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
                matchesContent.appendChild(matchCard);
            });

            // Attach edit and delete handlers
            document.querySelectorAll('.edit-match-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const matchId = parseInt(this.getAttribute('data-match-id'));
                    editMatch(matchId);
                });
            });

            document.querySelectorAll('.delete-match-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const matchId = parseInt(this.getAttribute('data-match-id'));
                    deleteMatch(matchId);
                });
            });
        }

        // Load categories
        function loadCategories() {
            const categoriesList = document.getElementById('categories-list');
            categoriesList.innerHTML = '';

            if (!currentEventData || !currentEventData.categories || currentEventData.categories.length === 0) {
                categoriesList.innerHTML = '<p class="text-center text-emerald-100/70 py-8">Belum ada kategori tiket. Klik "Tambah Kategori" untuk menambahkan.</p>';
                return;
            }

            currentEventData.categories.forEach(category => {
                const categoryCard = document.createElement('div');
                categoryCard.className = 'p-5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition';
                categoryCard.innerHTML = `
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="text-lg font-semibold text-white">${category.name}</h4>
                                <span class="text-lg font-bold text-emerald-300">Rp ${formatCurrency(category.price)}</span>
                            </div>
                            <p class="text-sm text-emerald-100/70 mb-3">${category.description || '-'}</p>
                            <div class="flex flex-wrap gap-4 text-sm">
                                <div>
                                    <span class="text-emerald-100/70">Kapasitas: </span>
                                    <span class="font-medium text-white">${category.capacity}</span>
                                </div>
                                <div>
                                    <span class="text-emerald-100/70">Batas per User: </span>
                                    <span class="font-medium text-emerald-300">${category.max_purchase_per_user || 10}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <button class="edit-category-btn text-emerald-200 hover:text-white transition p-2 rounded-lg hover:bg-white/10" data-category-id="${category.id}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button class="delete-category-btn text-rose-400 hover:text-rose-300 transition p-2 rounded-lg hover:bg-white/10" data-category-id="${category.id}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
                categoriesList.appendChild(categoryCard);
            });

            // Attach edit and delete handlers
            document.querySelectorAll('.edit-category-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const categoryId = parseInt(this.getAttribute('data-category-id'));
                    editCategory(categoryId);
                });
            });

            document.querySelectorAll('.delete-category-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const categoryId = parseInt(this.getAttribute('data-category-id'));
                    deleteCategory(categoryId);
                });
            });
        }

        // Function to open add match modal
        function openAddMatchModal() {
            editingMatchId = null;
            document.getElementById('match-form-title').textContent = 'Tambah Pertandingan';
            document.getElementById('match-form').reset();
            document.getElementById('match-id').value = '';
            document.getElementById('match-status').value = 'scheduled';
            // Reset legacy hidden fields and new date range fields
            const matchStartDate = document.getElementById('match-start-date');
            const matchEndDate = document.getElementById('match-end-date');
            const kickoffDate = document.getElementById('kickoff-date');
            const kickoffTime = document.getElementById('kickoff-time');
            const legacyMatchDate = document.getElementById('match-date');
            const legacyStartTime = document.getElementById('match-start-time');
            const legacyEndTime = document.getElementById('match-end-time');
            if (matchStartDate) matchStartDate.value = '';
            if (matchEndDate) matchEndDate.value = '';
            if (kickoffDate) kickoffDate.value = '';
            if (kickoffTime) kickoffTime.value = '';
            if (legacyMatchDate) legacyMatchDate.value = '';
            if (legacyStartTime) legacyStartTime.value = '00:00';
            if (legacyEndTime) legacyEndTime.value = '';
            matchHomeLogoDefault = null;
            matchAwayLogoDefault = null;
            if (matchHomeLogoInput) {
                matchHomeLogoInput.value = '';
            }
            if (matchAwayLogoInput) {
                matchAwayLogoInput.value = '';
            }
            setMatchLogoPreview('home', null);
            setMatchLogoPreview('away', null);
            document.getElementById('match-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Add match button
        document.getElementById('add-match-btn').addEventListener('click', openAddMatchModal);

        // Add match from empty state button
        const addMatchEmptyBtn = document.getElementById('add-match-empty-btn');
        if (addMatchEmptyBtn) {
            addMatchEmptyBtn.addEventListener('click', openAddMatchModal);
        }

        // Retry load matches button
        const retryLoadMatchesBtn = document.getElementById('retry-load-matches-btn');
        if (retryLoadMatchesBtn) {
            retryLoadMatchesBtn.addEventListener('click', function() {
                if (currentEventId) {
                    loadMatches();
                }
            });
        }

        // Close match form modal
        document.getElementById('close-match-modal').addEventListener('click', closeMatchModal);
        document.getElementById('match-modal-backdrop').addEventListener('click', closeMatchModal);
        document.getElementById('cancel-match-btn').addEventListener('click', closeMatchModal);

        function closeMatchModal() {
            document.getElementById('match-form-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Edit match
        function editMatch(matchId) {
            const match = currentEventData.matches.find(m => m.id === matchId);
            if (!match) return;

            editingMatchId = matchId;
            document.getElementById('match-form-title').textContent = 'Edit Pertandingan';
            document.getElementById('match-id').value = matchId;
            document.getElementById('match-home-team').value = match.home_team;
            document.getElementById('match-away-team').value = match.away_team;
            // Populate date range: start date = existing match date, end date blank
            const matchStartDate = document.getElementById('match-start-date');
            const matchEndDate = document.getElementById('match-end-date');
            const kickoffDate = document.getElementById('kickoff-date');
            const kickoffTime = document.getElementById('kickoff-time');
            const legacyMatchDate = document.getElementById('match-date');
            const legacyStartTime = document.getElementById('match-start-time');
            const legacyEndTime = document.getElementById('match-end-time');
            const dateRaw = match.match_date_raw || match.match_date || '';
            const startTimeRaw = match.start_time_raw || match.start_time || '';
            if (matchStartDate) matchStartDate.value = dateRaw;
            if (matchEndDate) matchEndDate.value = '';
            if (kickoffDate) kickoffDate.value = dateRaw;
            if (kickoffTime) kickoffTime.value = startTimeRaw.replace(' WIB','');
            if (legacyMatchDate) legacyMatchDate.value = dateRaw;
            if (legacyStartTime) legacyStartTime.value = startTimeRaw ? startTimeRaw.replace(' WIB','') : '00:00';
            if (legacyEndTime) legacyEndTime.value = '';
            
            document.getElementById('match-venue').value = match.venue || '';
            document.getElementById('match-status').value = match.status;
            document.getElementById('match-description').value = match.description || '';
            matchHomeLogoDefault = match.home_team_logo_url || null;
            matchAwayLogoDefault = match.away_team_logo_url || null;
            if (matchHomeLogoInput) {
                matchHomeLogoInput.value = '';
            }
            if (matchAwayLogoInput) {
                matchAwayLogoInput.value = '';
            }
            setMatchLogoPreview('home', matchHomeLogoDefault);
            setMatchLogoPreview('away', matchAwayLogoDefault);
            document.getElementById('match-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Delete match
        function deleteMatch(matchId) {
            const match = currentEventData.matches.find(m => m.id === matchId);
            if (!match) return;

            if (!confirm(`Apakah Anda yakin ingin menghapus pertandingan "${match.home_team} vs ${match.away_team}"?`)) {
                return;
            }

            fetch(`/admin/events/${currentEventId}/matches/${matchId}`, {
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
                    alert('Error: ' + (data.message || 'Gagal menghapus pertandingan'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus pertandingan');
            });
        }

        // Match form submit
        document.getElementById('match-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!currentEventId) {
                alert('Event tidak ditemukan. Muat ulang halaman dan coba lagi.');
                return;
            }

            const matchId = document.getElementById('match-id').value;
            const formElement = document.getElementById('match-form');
            // Sync legacy fields: match_date from start date, times default
            const startDateEl = document.getElementById('match-start-date'); // ticket sales start (ke DB lain bila ada)
            const endDateEl = document.getElementById('match-end-date');     // ticket sales end (opsional)
            const kickoffDateEl = document.getElementById('kickoff-date');   // main: to match_date
            const kickoffTimeEl = document.getElementById('kickoff-time');   // main: to start_time
            const legacyMatchDateEl = document.getElementById('match-date');
            const legacyStartTimeEl = document.getElementById('match-start-time');
            const legacyEndTimeEl = document.getElementById('match-end-time');
            if (legacyMatchDateEl) legacyMatchDateEl.value = (kickoffDateEl?.value || '').trim();
            if (legacyStartTimeEl) legacyStartTimeEl.value = (kickoffTimeEl?.value || '00:00').trim();
            if (legacyEndTimeEl && !legacyEndTimeEl.value) {
                legacyEndTimeEl.value = '';
            }
            // Map ticket sales start/end to hidden fields for persistence
            const salesStartHidden = document.getElementById('match-sales-start-date');
            const salesEndHidden = document.getElementById('match-sales-end-date');
            if (salesStartHidden) salesStartHidden.value = (startDateEl?.value || '').trim();
            if (salesEndHidden) salesEndHidden.value = (endDateEl?.value || '').trim();
            const formData = new FormData(formElement);

            if (matchId) {
                formData.append('_method', 'PUT');
            }

            const url = matchId
                ? `/admin/events/${currentEventId}/matches/${matchId}`
                : `/admin/events/${currentEventId}/matches`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeMatchModal();
                    location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan pertandingan'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan pertandingan');
            });
        });

        // Add category button
        document.getElementById('add-category-btn').addEventListener('click', function() {
            editingCategoryId = null;
            document.getElementById('category-form-title').textContent = 'Tambah Kategori';
            document.getElementById('category-form').reset();
            document.getElementById('category-id').value = '';
            document.getElementById('category-max-purchase').value = 10; // Reset to default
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
        function editCategory(categoryId) {
            const category = currentEventData.categories.find(cat => cat.id === categoryId);
            if (!category) return;

            editingCategoryId = categoryId;
            document.getElementById('category-form-title').textContent = 'Edit Kategori';
            document.getElementById('category-id').value = categoryId;
            document.getElementById('category-name').value = category.name;
            document.getElementById('category-price').value = category.price;
            document.getElementById('category-capacity').value = category.capacity;
            document.getElementById('category-max-purchase').value = category.max_purchase_per_user || 10;
            document.getElementById('category-description').value = category.description || '';
            document.getElementById('category-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Delete category
        function deleteCategory(categoryId) {
            if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
                fetch(`/admin/events/${currentEventId}/categories/${categoryId}`, {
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
        }

        // Category form submit
        document.getElementById('category-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const categoryId = document.getElementById('category-id').value;
            const name = document.getElementById('category-name').value;
            const price = parseFloat(document.getElementById('category-price').value);
            const capacity = parseInt(document.getElementById('category-capacity').value);
            const maxPurchase = parseInt(document.getElementById('category-max-purchase').value);
            const description = document.getElementById('category-description').value;

            const formData = {
                    name: name,
                    price: price,
                    capacity: capacity,
                    max_purchase_per_user: maxPurchase,
                description: description,
            };

            const url = categoryId 
                ? `/admin/events/${currentEventId}/categories/${categoryId}`
                : `/admin/events/${currentEventId}/categories`;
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

        // Load staff
        function loadStaff() {
            const staffList = document.getElementById('staff-list');
            staffList.innerHTML = '';

            if (!currentEventData || !currentEventData.staff || currentEventData.staff.length === 0) {
                staffList.innerHTML = '<p class="text-center text-emerald-100/70 py-8">Belum ada petugas yang ditugaskan. Klik "Tambah Petugas" untuk menambahkan.</p>';
                const addBtn = document.getElementById('add-staff-btn');
                if (addBtn) {
                    addBtn.disabled = false;
                    addBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                return;
            }

            // Disable add button if already one staff assigned
            const addBtn = document.getElementById('add-staff-btn');
            if (addBtn) {
                addBtn.disabled = true;
                addBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }

            currentEventData.staff.forEach(staff => {
                const staffCard = document.createElement('div');
                staffCard.className = 'p-5 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition';
                staffCard.innerHTML = `
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h4 class="text-lg font-semibold text-white">${staff.name}</h4>
                                <span class="text-sm bg-emerald-500/20 text-emerald-200 px-3 py-1 rounded-full border border-emerald-400/30">${staff.role}</span>
                            </div>
                            <div class="space-y-2 text-sm text-emerald-100/70 mb-3">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <span>${staff.email}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    <span>${staff.phone}</span>
                                </div>
                                ${staff.notes ? `<p class="text-sm text-emerald-100/60 mt-2">${staff.notes}</p>` : ''}
                            </div>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <button class="edit-staff-btn text-emerald-200 hover:text-white transition p-2 rounded-lg hover:bg-white/10" data-staff-id="${staff.id}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button class="delete-staff-btn text-rose-400 hover:text-rose-300 transition p-2 rounded-lg hover:bg-white/10" data-staff-id="${staff.id}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                `;
                staffList.appendChild(staffCard);
            });

            // Attach edit and delete handlers
            document.querySelectorAll('.edit-staff-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const staffId = parseInt(this.getAttribute('data-staff-id'));
                    editStaff(staffId);
                });
            });

            document.querySelectorAll('.delete-staff-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const staffId = parseInt(this.getAttribute('data-staff-id'));
                    deleteStaff(staffId);
                });
            });
        }

        // Add staff button
        document.getElementById('add-staff-btn').addEventListener('click', function() {
            if (currentEventData && currentEventData.staff && currentEventData.staff.length >= 1) {
                alert('Setiap event hanya boleh memiliki satu petugas. Hapus petugas yang ada terlebih dahulu untuk menambahkan yang baru.');
                return;
            }
            editingStaffId = null;
            document.getElementById('staff-form-title').textContent = 'Tambah Petugas';
            document.getElementById('staff-form').reset();
            document.getElementById('staff-id').value = '';
            document.getElementById('staff-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });

        // Close staff form modal
        document.getElementById('close-staff-modal').addEventListener('click', closeStaffModal);
        document.getElementById('staff-modal-backdrop').addEventListener('click', closeStaffModal);
        document.getElementById('cancel-staff-btn').addEventListener('click', closeStaffModal);

        function closeStaffModal() {
            document.getElementById('staff-form-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Edit staff
        function editStaff(staffId) {
            const staff = currentEventData.staff.find(s => s.id === staffId);
            if (!staff) return;

            editingStaffId = staffId;
            document.getElementById('staff-form-title').textContent = 'Edit Staff';
            document.getElementById('staff-id').value = staffId;
            document.getElementById('staff-name').value = staff.name;
            document.getElementById('staff-email').value = staff.email;
            document.getElementById('staff-phone').value = staff.phone;
            document.getElementById('staff-role').value = staff.role;
            document.getElementById('staff-notes').value = staff.notes || '';
            document.getElementById('staff-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        // Delete staff
        function deleteStaff(staffId) {
            if (confirm('Apakah Anda yakin ingin menghapus staff ini dari event?')) {
                currentEventData.staff = currentEventData.staff.filter(s => s.id !== staffId);
                loadStaff();
            }
        }

        // Staff form submit
        document.getElementById('staff-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('staff-name').value.trim();
            const email = document.getElementById('staff-email').value.trim();
            const password = document.getElementById('staff-password')?.value || '';

            if (!name || !email || !password) {
                alert('Nama, email, dan password wajib diisi.');
                return;
            }

            fetch(`/admin/events/${currentEventId}/staff`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ name, email, password })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    location.reload();
            } else {
                    alert(data.message || 'Gagal menambahkan petugas');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan saat menambahkan petugas');
            });
        });

        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        }

        // Format date to Indonesian format
        function formatDate(dateString) {
            const date = new Date(dateString);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        }

        // Format time to WIB format
        function formatTime(timeString) {
            return timeString + ' WIB';
        }

        // Add Event Button - Removed

        // Close event form modal
        document.getElementById('close-event-modal').addEventListener('click', closeEventFormModal);
        document.getElementById('event-modal-backdrop').addEventListener('click', closeEventFormModal);
        document.getElementById('cancel-event-btn').addEventListener('click', closeEventFormModal);

        function closeEventFormModal() {
            document.getElementById('event-form-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Event form submit
        document.getElementById('event-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const eventId = document.getElementById('event-id').value;
            const formElement = document.getElementById('event-form');
            // Sync legacy date/time for backend compatibility
            const startDateInput = document.getElementById('event-start-date');
            const endDateInput = document.getElementById('event-end-date');
            const legacyDateInput = document.getElementById('event-date');
            const legacyTimeInput = document.getElementById('event-time');
            if (legacyDateInput && startDateInput) {
                legacyDateInput.value = startDateInput.value || '';
            }
            // Map end_date
            const legacyEndDateInput = document.getElementById('event-end-date-hidden');
            if (legacyEndDateInput) {
                legacyEndDateInput.value = endDateInput?.value || '';
            }
            if (legacyTimeInput) {
                // Backend still expects 'time' (HH:mm). Set default 00:00.
                legacyTimeInput.value = '00:00';
            }
            const formData = new FormData(formElement);

            if (eventId) {
                formData.append('_method', 'PUT');
            }

            const url = eventId 
                ? `/admin/events/${eventId}`
                : '/admin/events';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload to get fresh data
                } else {
                    alert('Error: ' + (data.message || 'Gagal menyimpan event'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan event');
            });
        });

        const eventStatusSelect = document.getElementById('modal-event-status-select');
        const updateEventStatusBtn = document.getElementById('update-event-status-btn');
        const editEventBtn = document.getElementById('edit-event-btn');

        if (updateEventStatusBtn) {
            updateEventStatusBtn.addEventListener('click', function() {
                updateCurrentEventStatus();
            });
        }

        if (editEventBtn) {
            editEventBtn.addEventListener('click', function() {
                openEditEventForm();
            });
        }

        function openCreateEventForm() {
            const form = document.getElementById('event-form');
            if (!form) return;
 
            document.getElementById('event-form-title').textContent = 'Tambah Event Baru';
            form.reset();
            document.getElementById('event-id').value = '';
            const formatField = document.getElementById('event-format');
            if (formatField) {
                formatField.value = '';
            }
            const statusField = document.getElementById('event-status');
            if (statusField) {
                statusField.value = 'aktif';
            }

            eventImageDefault = null;
            if (eventImageInput) {
                eventImageInput.value = '';
            }
            setEventImagePreview(null);
            // Clear date range fields
            const startDate = document.getElementById('event-start-date');
            const endDate = document.getElementById('event-end-date');
            const legacyDate = document.getElementById('event-date');
            const legacyTime = document.getElementById('event-time');
            if (startDate) startDate.value = '';
            if (endDate) endDate.value = '';
            if (legacyDate) legacyDate.value = '';
            if (legacyTime) legacyTime.value = '00:00';
 
            document.getElementById('event-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function openEditEventForm() {
            if (!currentEventData) {
                return;
            }
 
            closeEventModal();
 
            const form = document.getElementById('event-form');
            if (!form) return;
 
            form.reset();
 
            document.getElementById('event-form-title').textContent = 'Edit Event';
            document.getElementById('event-id').value = currentEventData.id || '';
            document.getElementById('event-name').value = currentEventData.name || '';
            document.getElementById('event-date').value = currentEventData.date_raw || '';
            // Populate date range (use current 'date' as start; end left blank)
            const startDateEdit = document.getElementById('event-start-date');
            const endDateEdit = document.getElementById('event-end-date');
            const legacyDateEdit = document.getElementById('event-date');
            const legacyTimeEdit = document.getElementById('event-time');
            const currentDateRaw = currentEventData.date_raw || '';
            const currentTimeRaw = currentEventData.time_raw || '00:00';
            if (startDateEdit) startDateEdit.value = currentDateRaw;
            if (endDateEdit) endDateEdit.value = currentEventData.end_date_raw || '';
            if (legacyDateEdit) legacyDateEdit.value = currentDateRaw;
            if (legacyTimeEdit) legacyTimeEdit.value = currentTimeRaw || '00:00';
            document.getElementById('event-location').value = currentEventData.location || '';
            document.getElementById('event-format').value = currentEventData.format || '';
            document.getElementById('event-status').value = currentEventData.status || 'draft';

            eventImageDefault = currentEventData.image_url || null;
            if (eventImageInput) {
                eventImageInput.value = '';
            }
            setEventImagePreview(eventImageDefault);
 
            document.getElementById('event-form-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function updateCurrentEventStatus() {
            if (!currentEventId || !currentEventData || !eventStatusSelect) {
                return;
            }

            const newStatus = eventStatusSelect.value;
            if (!newStatus) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const originalContent = updateEventStatusBtn.innerHTML;

            updateEventStatusBtn.disabled = true;
            updateEventStatusBtn.innerHTML = '<svg class="w-4 h-4 animate-spin text-emerald-950" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

            const payload = {
                name: currentEventData.name,
                date: currentEventData.date_raw || '',
                time: currentEventData.time_raw || '',
                location: currentEventData.location,
                format: currentEventData.format,
                status: newStatus,
                description: currentEventData.description || '',
            };

            if (!payload.name || !payload.date || !payload.time || !payload.location || !payload.format) {
                alert('Data event belum lengkap untuk memperbarui status. Silakan edit event terlebih dahulu.');
                updateEventStatusBtn.disabled = false;
                updateEventStatusBtn.innerHTML = originalContent;
                return;
            }

            fetch(`/admin/events/${currentEventId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Gagal memperbarui status event');
                }

                alert('Status event berhasil diperbarui!');
                location.reload();
            })
            .catch(error => {
                console.error('Error updating event status:', error);
                alert('Error: ' + error.message);
            })
            .finally(() => {
                updateEventStatusBtn.disabled = false;
                updateEventStatusBtn.innerHTML = originalContent;
            });
        }

        const modalEventImageContainer = document.getElementById('modal-event-image-container');
        const modalEventImage = document.getElementById('modal-event-image');

        const eventImageInput = document.getElementById('event-image');
        const eventImagePreview = document.getElementById('event-image-preview');
        const eventImagePlaceholder = document.getElementById('event-image-placeholder');

        const matchHomeLogoInput = document.getElementById('match-home-logo');
        const matchHomeLogoPreview = document.getElementById('match-home-logo-preview');
        const matchHomeLogoPlaceholder = document.getElementById('match-home-logo-placeholder');
        const matchAwayLogoInput = document.getElementById('match-away-logo');
        const matchAwayLogoPreview = document.getElementById('match-away-logo-preview');
        const matchAwayLogoPlaceholder = document.getElementById('match-away-logo-placeholder');

        if (eventImageInput) {
            eventImageInput.addEventListener('change', handleEventImageChange);
        }

        if (matchHomeLogoInput) {
            matchHomeLogoInput.addEventListener('change', (e) => handleMatchLogoChange(e, 'home'));
        }

        if (matchAwayLogoInput) {
            matchAwayLogoInput.addEventListener('change', (e) => handleMatchLogoChange(e, 'away'));
        }

        function setEventImagePreview(src) {
            if (!eventImagePreview || !eventImagePlaceholder) {
                return;
            }

            if (src) {
                eventImagePreview.src = src;
                eventImagePreview.classList.remove('hidden');
                eventImagePlaceholder.classList.add('hidden');
            } else {
                eventImagePreview.src = '';
                eventImagePreview.classList.add('hidden');
                eventImagePlaceholder.classList.remove('hidden');
            }
        }

        function handleEventImageChange(event) {
            const file = event.target.files?.[0];
            if (!file) {
                setEventImagePreview(eventImageDefault);
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                setEventImagePreview(e.target?.result || null);
            };
            reader.readAsDataURL(file);
        }

        function setMatchLogoPreview(type, src) {
            const preview = type === 'home' ? matchHomeLogoPreview : matchAwayLogoPreview;
            const placeholder = type === 'home' ? matchHomeLogoPlaceholder : matchAwayLogoPlaceholder;

            if (!preview || !placeholder) {
                return;
            }

            if (src) {
                preview.src = src;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                preview.src = '';
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }

        function handleMatchLogoChange(event, type) {
            const file = event.target.files?.[0];
            if (!file) {
                const defaultSrc = type === 'home' ? matchHomeLogoDefault : matchAwayLogoDefault;
                setMatchLogoPreview(type, defaultSrc);
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                setMatchLogoPreview(type, e.target?.result || null);
            };
            reader.readAsDataURL(file);
        }

        function getTeamInitials(name) {
            if (!name) {
                return '?';
            }

            const parts = name.trim().split(/\s+/).filter(Boolean);
            if (parts.length === 0) {
                return '?';
            }

            if (parts.length === 1) {
                return parts[0].substring(0, 2).toUpperCase();
            }

            return (parts[0][0] + parts[1][0]).toUpperCase();
        }

        function renderTeamLogo(logoUrl, teamName) {
            const fallback = () => {
                const initials = getTeamInitials(teamName);
                return `<div class="w-full h-full rounded-2xl border-2 border-dashed border-emerald-300/40 bg-gradient-to-br from-emerald-500/10 to-teal-500/10 flex items-center justify-center text-xl font-bold text-emerald-200 shadow-inner">
                    <span>${initials}</span>
                </div>`;
            };

            // Check if logoUrl is null, undefined, empty string, or the string 'null'
            if (!logoUrl || logoUrl === 'null' || logoUrl === '' || logoUrl === null || logoUrl === undefined) {
                return `<div class="w-full h-full">${fallback()}</div>`;
            }

            // Normalize the URL - Laravel Storage::url() returns paths like '/storage/team-logos/filename.jpg'
            let safeUrl = String(logoUrl).trim();
            
            // If it's a full URL (http/https), extract just the path
            if (safeUrl.startsWith('http://') || safeUrl.startsWith('https://')) {
                try {
                    const urlObj = new URL(safeUrl);
                    safeUrl = urlObj.pathname;
                } catch (e) {
                    // If URL parsing fails, try to extract path manually
                    const match = safeUrl.match(/\/storage\/.*/);
                    if (match) {
                        safeUrl = match[0];
                    }
                }
            }
            
            // Ensure it starts with /storage/
            if (!safeUrl.startsWith('/storage/')) {
                if (safeUrl.startsWith('/')) {
                    // If it starts with / but not /storage/, prepend /storage
                    safeUrl = '/storage' + safeUrl;
                } else {
                    // Relative path, prepend /storage/
                    safeUrl = `/storage/${safeUrl.replace(/^\/+/, '')}`;
                }
            }

            // Ensure the URL doesn't have double slashes (except after http:// or https://)
            safeUrl = safeUrl.replace(/([^:]\/)\/+/g, '$1');

            // Create a unique ID for error handling
            const logoId = `logo-${Date.now()}-${Math.random().toString(36).substr(2, 9)}`;
            const teamInitials = getTeamInitials(teamName);
            
            return `<div class="w-full h-full rounded-2xl overflow-hidden border-2 border-white/20 bg-white/5 shadow-lg shadow-emerald-900/40 relative">
                <img 
                    id="${logoId}"
                    src="${safeUrl}" 
                    alt="Logo ${teamName.replace(/"/g, '&quot;')}" 
                    class="w-full h-full object-cover"
                    onerror="
                        const parent = this.parentElement;
                        const fallback = document.createElement('div');
                        fallback.className = 'w-full h-full rounded-2xl border-2 border-dashed border-emerald-300/40 bg-gradient-to-br from-emerald-500/10 to-teal-500/10 flex items-center justify-center text-xl font-bold text-emerald-200 shadow-inner';
                        fallback.innerHTML = '<span>${teamInitials}</span>';
                        parent.replaceWith(fallback);
                    "
                    loading="lazy"
                >
            </div>`;
        }
    </script>
</body>
</html>

