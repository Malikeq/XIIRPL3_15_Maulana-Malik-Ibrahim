<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | User Management</title>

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

    <div class="min-h-screen flex flex-col">
        @include('partials.navbar', ['isAdmin' => true])

        <aside id="admin-sidebar"
            class="fixed top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 bg-white/5 backdrop-blur-2xl border-r border-white/10">
            <div class="h-full flex flex-col justify-between py-8 px-6">
                <div class="space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-100/60 mb-3">Navigasi</p>
                        <nav class="space-y-2 text-sm font-medium text-emerald-100/80">
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6">
                                    </path>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('admin.event') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                Event Management
                            </a>
                            <a href="{{ route('admin.users') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                User Management
                            </a>
                            <a href="{{ route('admin.reports') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                                Reports
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </aside>

        <main id="admin-content"
            class="flex-1 px-4 sm:px-6 lg:px-10 py-12 mt-24 transition-all duration-300 md:ml-64 md:mt-16">
            <div class="max-w-7xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-12 shadow-2xl">
                    <div class="blur-ball blur-ball--emerald -top-16 -left-16 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-16 hidden md:block"></div>

                    <div class="hero-content relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">User Management</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Kelola informasi pengguna, riwayat pembelian, dan reset password secara manual untuk
                                    akun yang tidak dapat direset via email.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <button
                                    class="inline-flex items-center gap-2 bg-white/10 text-white px-5 py-2.5 rounded-lg font-semibold text-sm border border-white/20 hover:bg-white/15 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                    Ekspor Data
                                </button>
                                <button
                                    class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Refresh
                                </button>
                            </div>
                        </div>

                        <!-- User Overview Cards -->
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Total Users</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($stats['totalUsers'] ?? 0, 0, ',', '.') }}</span>
                                    @if(isset($stats['usersChangePercent']) && $stats['usersChangePercent'] != 0)
                                        <span
                                            class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full {{ $stats['usersChangePercent'] < 0 ? 'bg-rose-500/20 text-rose-200 border-rose-400/30' : '' }}">
                                            {{ $stats['usersChangePercent'] > 0 ? '+' : '' }}{{ $stats['usersChangePercent'] }}%
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Pengguna terdaftar</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Active Users</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($stats['activeUsers'] ?? 0, 0, ',', '.') }}</span>
                                    @if(isset($stats['activeUsersChangePercent']) && $stats['activeUsersChangePercent'] != 0)
                                        <span
                                            class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full {{ $stats['activeUsersChangePercent'] < 0 ? 'bg-rose-500/20 text-rose-200 border-rose-400/30' : '' }}">
                                            {{ $stats['activeUsersChangePercent'] > 0 ? '+' : '' }}{{ $stats['activeUsersChangePercent'] }}%
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Aktif dalam 30 hari</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">New Registrations</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($stats['newRegistrations'] ?? 0, 0, ',', '.') }}</span>
                                    <span
                                        class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">Bulan
                                        ini</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Registrasi bulan ini</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Total Purchases</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($stats['totalPurchases'] ?? 0, 0, ',', '.') }}</span>
                                    @if(isset($stats['purchasesChangePercent']) && $stats['purchasesChangePercent'] != 0)
                                        <span
                                            class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full {{ $stats['purchasesChangePercent'] < 0 ? 'bg-rose-500/20 text-rose-200 border-rose-400/30' : '' }}">
                                            {{ $stats['purchasesChangePercent'] > 0 ? '+' : '' }}{{ $stats['purchasesChangePercent'] }}%
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Total pembelian tiket</p>
                            </div>
                        </div>

                        <!-- Tab Navigation -->
                        <div class="flex items-center gap-4 mb-6 border-b border-white/10">
                            <button data-tab="buyers"
                                class="tab-button px-4 py-3 text-sm font-semibold text-white border-b-2 border-emerald-400 transition">
                                Pembeli
                            </button>
                            <button data-tab="admins"
                                class="tab-button px-4 py-3 text-sm font-medium text-emerald-100/70 hover:text-white transition">
                                Petugas Event
                            </button>
                        </div>

                        <!-- Buyer Users Section -->
                        <div data-tab-content="buyers" class="tab-content">
                            <div class="glass-card rounded-3xl p-8 mt-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                </path>
                                            </svg>
                                            Daftar Pembeli
                                        </h2>
                                        <p class="text-sm text-emerald-100/70">Informasi pembeli, tanggal registrasi,
                                            dan riwayat pembelian</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <input type="text" id="search-users" placeholder="Cari pengguna..."
                                            class="rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent">
                                    </div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-left text-sm">
                                        <thead>
                                            <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                                <th class="py-4 pr-6">Pengguna</th>
                                                <th class="py-4 pr-6">Email</th>
                                                <th class="py-4 pr-6">Tanggal Registrasi</th>
                                                <th class="py-4 pr-6">Total Pembelian</th>
                                                <th class="py-4 pr-6">Status</th>
                                                <th class="py-4 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="users-table-body" class="divide-y divide-white/10">
                                            <!-- Users will be dynamically rendered here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Admin/Staff Users Section -->
                        <div data-tab-content="admins" class="tab-content hidden">
                            <div class="glass-card rounded-3xl p-8 mt-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                                </path>
                                            </svg>
                                            Daftar Petugas Event
                                        </h2>
                                        <p class="text-sm text-emerald-100/70">Kelola akun administrator dan staff yang
                                            dapat mengelola event tertentu</p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button id="add-admin-btn"
                                            class="inline-flex items-center gap-2 bg-emerald-400/90 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-emerald-300 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4"></path>
                                            </svg>
                                            Tambah Petugas Event
                                        </button>
                                        <input type="text" id="search-admins" placeholder="Cari admin/staff..."
                                            class="rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent">
                                    </div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-left text-sm">
                                        <thead>
                                            <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                                <th class="py-4 pr-6">Petugas Event</th>
                                                <th class="py-4 pr-6">Email</th>
                                                <th class="py-4 pr-6">Role</th>
                                                <th class="py-4 pr-6">Event yang Dikelola</th>
                                                <th class="py-4 pr-6">Status</th>
                                                <th class="py-4 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="admins-table-body" class="divide-y divide-white/10">
                                            <!-- Admin/Staff users will be dynamically rendered here -->
                                        </tbody>
                                    </table>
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

    <!-- User Detail Modal -->
    <div id="user-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="user-modal-backdrop">
            </div>
            <div
                class="inline-block w-full max-w-4xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-white" id="modal-user-name">User Detail</h2>
                            <p class="text-sm text-emerald-100/70 mt-1" id="modal-user-email"></p>
                        </div>
                        <button id="close-user-modal"
                            class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- User Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="glass-card rounded-xl p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Informasi Pengguna</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Nama Lengkap</p>
                                    <p class="text-sm font-medium text-white" id="detail-user-name">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Email</p>
                                    <p class="text-sm font-medium text-white" id="detail-user-email">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Tanggal Registrasi</p>
                                    <p class="text-sm font-medium text-white" id="detail-user-reg-date">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Status Akun</p>
                                    <p class="text-sm" id="detail-user-status">-</p>
                                </div>
                            </div>
                        </div>
                        <div class="glass-card rounded-xl p-6">
                            <h3 class="text-lg font-semibold text-white mb-4">Statistik Pembelian</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Total Pembelian</p>
                                    <p class="text-sm font-medium text-white" id="detail-user-total-purchases">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Total Pengeluaran</p>
                                    <p class="text-sm font-medium text-white" id="detail-user-total-spent">-</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-100/60 mb-1">Pembelian Terakhir</p>
                                    <p class="text-sm font-medium text-white" id="detail-user-last-purchase">-</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase History -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Riwayat Pembelian</h3>
                        <div id="purchase-history-list" class="space-y-3">
                            <!-- Purchase history will be loaded here -->
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-4 border-t border-white/10">
                        <button id="reset-password-btn"
                            class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                            Reset Password
                        </button>
                        <button id="close-user-detail-btn"
                            class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit User Modal -->
    <div id="add-user-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm"
                id="add-user-modal-backdrop"></div>
            <div
                class="inline-block w-full max-w-2xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="add-user-form-title">Tambah User Baru</h3>
                        <button id="close-add-user-modal"
                            class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="add-user-form">
                        <input type="hidden" id="user-id" name="user_id">
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama
                                        Lengkap</label>
                                    <input type="text" id="user-name" name="user_name"
                                        placeholder="Contoh: Ahmad Rizki Pratama"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Email</label>
                                    <input type="email" id="user-email" name="user_email"
                                        placeholder="Contoh: ahmad.rizki@example.com"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Password</label>
                                    <input type="password" id="user-password" name="user_password"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                    <p class="text-xs text-emerald-100/60 mt-1">Minimal 8 karakter</p>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Konfirmasi
                                        Password</label>
                                    <input type="password" id="user-password-confirm" name="user_password_confirm"
                                        placeholder="Konfirmasi password"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Tanggal
                                    Registrasi</label>
                                <input type="date" id="user-registration-date" name="user_registration_date"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                    required>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Status</label>
                                <select id="user-status" name="user_status"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                    required>
                                    <option value="Active" class="bg-gray-900" selected>Aktif</option>
                                    <option value="Inactive" class="bg-gray-900">Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-add-user-btn"
                                    class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                                    Simpan User
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Admin/Staff Modal -->
    <div id="add-admin-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm"
                id="add-admin-modal-backdrop"></div>
            <div
                class="inline-block w-full max-w-2xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white" id="add-admin-form-title">Tambah Admin/Staff Baru</h3>
                        <button id="close-add-admin-modal"
                            class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="add-admin-form">
                        <input type="hidden" id="admin-id" name="admin_id">
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Nama
                                        Lengkap</label>
                                    <input type="text" id="admin-name" name="admin_name"
                                        placeholder="Contoh: Admin Event"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Email</label>
                                    <input type="email" id="admin-email" name="admin_email"
                                        placeholder="Contoh: admin@example.com"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Password</label>
                                    <input type="password" id="admin-password" name="admin_password"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                    <p class="text-xs text-emerald-100/60 mt-1">Minimal 8 karakter</p>
                                </div>
                                <div>
                                    <label class="block text-emerald-100/80 text-sm font-medium mb-2">Role</label>
                                    <select id="admin-role" name="admin_role"
                                        class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                        required>
                                        <option value="Admin" class="bg-gray-900">Admin</option>
                                        <option value="Staff" class="bg-gray-900" selected>Staff</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Status</label>
                                <select id="admin-status" name="admin_status"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                    required>
                                    <option value="Active" class="bg-gray-900" selected>Aktif</option>
                                    <option value="Inactive" class="bg-gray-900">Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-add-admin-btn"
                                    class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                                    Simpan Admin/Staff
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign Events Modal -->
    <div id="assign-events-modal" class="fixed inset-0 z-[70] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm"
                id="assign-events-modal-backdrop"></div>
            <div
                class="inline-block w-full max-w-3xl p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-white" id="assign-events-title">Assign Event</h3>
                            <p class="text-sm text-emerald-100/70 mt-1" id="assign-events-subtitle"></p>
                        </div>
                        <button id="close-assign-events-modal"
                            class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="mb-6">
                        <p class="text-sm text-emerald-100/80 mb-4">Pilih event yang akan dikelola oleh admin/staff ini:
                        </p>
                        <div id="events-checkbox-list" class="space-y-3 max-h-96 overflow-y-auto">
                            <!-- Event checkboxes will be dynamically rendered here -->
                        </div>
                    </div>
                    <div class="flex gap-3 pt-4 border-t border-white/10">
                        <button type="button" id="cancel-assign-events-btn"
                            class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                            Batal
                        </button>
                        <button type="button" id="save-assign-events-btn"
                            class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                            Simpan Assignment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div id="reset-password-modal" class="fixed inset-0 z-[80] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="reset-modal-backdrop">
            </div>
            <div
                class="inline-block w-full max-w-md p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white">Reset Password</h3>
                        <button id="close-reset-modal"
                            class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <form id="reset-password-form">
                        <input type="hidden" id="reset-user-id">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Pengguna</label>
                                <input type="text" id="reset-user-name"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 text-white px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                    readonly>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Password Baru</label>
                                <input type="password" id="new-password" name="new_password"
                                    placeholder="Masukkan password baru"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                    required>
                                <p class="text-xs text-emerald-100/60 mt-1">Minimal 8 karakter</p>
                            </div>
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">Konfirmasi
                                    Password</label>
                                <input type="password" id="confirm-password" name="confirm_password"
                                    placeholder="Konfirmasi password baru"
                                    class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent"
                                    required>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-reset-btn"
                                    class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                                    Reset Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        @php
            $buyersArray = [];
            foreach (($buyers ?? []) as $u) {
                $buyersArray[] = [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'registrationDate' => $u->created_at ? $u->created_at->timezone(config('app.timezone', 'UTC'))->format('d M Y') : '-',
                    'totalPurchases' => 0,
                    'totalSpent' => 0,
                    'lastPurchase' => '-',
                    'status' => $u->email_verified_at ? 'Active' : 'Active',
                ];
            }
            $adminsArray = [];
            $today = \Carbon\Carbon::now('Asia/Jakarta')->toDateString();
            foreach (($staff ?? []) as $s) {
                // Get assigned events IDs and names (filter out expired events)
                $assignedEvents = [];
                if (isset($s->assignedEvents) && $s->assignedEvents) {
                    foreach ($s->assignedEvents as $event) {
                        // Check if event is expired - use end_date if available, otherwise use date
                        $eventEndDate = $event->end_date ?? $event->date;
                        // Convert to date string for comparison
                        $eventEndDateString = $eventEndDate instanceof \Carbon\Carbon
                            ? $eventEndDate->toDateString()
                            : (is_string($eventEndDate) ? $eventEndDate : $eventEndDate->format('Y-m-d'));

                        // Only include non-expired events
                        if ($eventEndDateString >= $today) {
                            $assignedEvents[] = [
                                'id' => $event->id,
                                'name' => $event->name,
                            ];
                        }
                    }
                }

                $adminsArray[] = [
                    'id' => $s->id,
                    'name' => $s->name,
                    'email' => $s->email,
                    'role' => 'Staff',
                    'status' => 'Active',
                    'assignedEvents' => $assignedEvents,
                ];
            }
        @endphp
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Users data from backend (buyers tab)
        const usersData = @json($buyersArray);

        let currentUserId = null;
        let filteredUsers = [...usersData];
        let nextUserId = (usersData.reduce((max, u) => Math.max(max, u.id), 0) || 0) + 1; // Starting ID for new users

        // Render users table
        function renderUsers() {
            const tbody = document.getElementById('users-table-body');
            tbody.innerHTML = '';

            filteredUsers.forEach(user => {
                const statusBadge = user.status === 'Active'
                    ? '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-200 border border-emerald-400/30">Aktif</span>'
                    : '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-gray-500/15 text-gray-200 border border-gray-400/30">Tidak Aktif</span>';

                const row = document.createElement('tr');
                row.className = 'hover:bg-white/5 transition';
                row.innerHTML = `
                    <td class="py-4 pr-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center">
                                <span class="text-emerald-300 font-semibold">${user.name.charAt(0)}</span>
                            </div>
                            <div>
                                <div class="font-medium text-white">${user.name}</div>
                                <div class="text-xs text-emerald-100/60">ID: ${user.id}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 pr-6 text-emerald-100/80">${user.email}</td>
                    <td class="py-4 pr-6 text-emerald-100/80">${user.registrationDate}</td>
                    <td class="py-4 pr-6">
                        <div class="font-medium text-white">${user.totalPurchases} pembelian</div>
                        <div class="text-xs text-emerald-100/60">Rp ${formatCurrency(user.totalSpent)}</div>
                    </td>
                    <td class="py-4 pr-6">${statusBadge}</td>
                    <td class="py-4 text-right">
                        <button onclick="viewUserDetail(${user.id})" class="text-emerald-200 hover:text-white transition px-3 py-1.5 rounded-lg hover:bg-white/10 text-sm font-medium">
                            Lihat Detail
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        }

        // View user detail
        window.viewUserDetail = function (userId) {
            const user = usersData.find(u => u.id === userId);
            if (!user) return;

            currentUserId = userId;

            document.getElementById('modal-user-name').textContent = user.name;
            document.getElementById('modal-user-email').textContent = user.email;
            document.getElementById('detail-user-name').textContent = user.name;
            document.getElementById('detail-user-email').textContent = user.email;
            document.getElementById('detail-user-reg-date').textContent = user.registrationDate;
            document.getElementById('detail-user-status').innerHTML = user.status === 'Active'
                ? '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-200 border border-emerald-400/30">Aktif</span>'
                : '<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-gray-500/15 text-gray-200 border border-gray-400/30">Tidak Aktif</span>';
            document.getElementById('detail-user-total-purchases').textContent = `${user.totalPurchases} pembelian`;
            document.getElementById('detail-user-total-spent').textContent = `Rp ${formatCurrency(user.totalSpent)}`;
            document.getElementById('detail-user-last-purchase').textContent = user.lastPurchase;

            // Load purchase history
            const historyList = document.getElementById('purchase-history-list');
            historyList.innerHTML = '';

            if (user.purchaseHistory && user.purchaseHistory.length > 0) {
                user.purchaseHistory.forEach(purchase => {
                    const historyItem = document.createElement('div');
                    historyItem.className = 'glass-card rounded-xl p-4';
                    historyItem.innerHTML = `
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold text-white mb-1">${purchase.event}</h4>
                                <div class="flex items-center gap-4 text-sm text-emerald-100/70">
                                    <span>${purchase.date}</span>
                                    <span>${purchase.tickets} tiket</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-emerald-300">Rp ${formatCurrency(purchase.amount)}</p>
                            </div>
                        </div>
                    `;
                    historyList.appendChild(historyItem);
                });
            } else {
                historyList.innerHTML = '<p class="text-emerald-100/60 text-center py-4">Belum ada riwayat pembelian</p>';
            }

            document.getElementById('user-detail-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        // Close user detail modal
        document.getElementById('close-user-modal').addEventListener('click', closeUserModal);
        document.getElementById('user-modal-backdrop').addEventListener('click', closeUserModal);
        document.getElementById('close-user-detail-btn').addEventListener('click', closeUserModal);

        function closeUserModal() {
            document.getElementById('user-detail-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Reset password button
        document.getElementById('reset-password-btn').addEventListener('click', function () {
            const user = usersData.find(u => u.id === currentUserId);
            if (!user) return;

            document.getElementById('reset-user-id').value = user.id;
            document.getElementById('reset-user-name').value = user.name;
            document.getElementById('reset-password-form').reset();
            document.getElementById('reset-password-modal').classList.remove('hidden');
        });

        // Close reset password modal
        document.getElementById('close-reset-modal').addEventListener('click', closeResetModal);
        document.getElementById('reset-modal-backdrop').addEventListener('click', closeResetModal);
        document.getElementById('cancel-reset-btn').addEventListener('click', closeResetModal);

        function closeResetModal() {
            document.getElementById('reset-password-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Reset password form submit
        document.getElementById('reset-password-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            if (newPassword.length < 8) {
                alert('Password minimal 8 karakter');
                return;
            }

            if (newPassword !== confirmPassword) {
                alert('Password dan konfirmasi password tidak cocok');
                return;
            }

            // In real app, this would make an API call to reset the password
            alert('Password berhasil direset!');
            closeResetModal();
            closeUserModal();
        });

        // Search users
        document.getElementById('search-users').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            filteredUsers = usersData.filter(user =>
                user.name.toLowerCase().includes(searchTerm) ||
                user.email.toLowerCase().includes(searchTerm)
            );
            renderUsers();
        });

        // Format date to Indonesian format
        function formatDateToID(dateString) {
            const date = new Date(dateString);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        }

        // Get current date in YYYY-MM-DD format
        function getCurrentDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Add User Button - Removed

        // Close add user modal
        document.getElementById('close-add-user-modal').addEventListener('click', closeAddUserModal);
        document.getElementById('add-user-modal-backdrop').addEventListener('click', closeAddUserModal);
        document.getElementById('cancel-add-user-btn').addEventListener('click', closeAddUserModal);

        function closeAddUserModal() {
            document.getElementById('add-user-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Add user form submit
        document.getElementById('add-user-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const userName = document.getElementById('user-name').value;
            const userEmail = document.getElementById('user-email').value;
            const userPassword = document.getElementById('user-password').value;
            const userPasswordConfirm = document.getElementById('user-password-confirm').value;
            const userRegistrationDate = document.getElementById('user-registration-date').value;
            const userStatus = document.getElementById('user-status').value;

            // Validate password
            if (userPassword.length < 8) {
                alert('Password minimal 8 karakter');
                return;
            }

            if (userPassword !== userPasswordConfirm) {
                alert('Password dan konfirmasi password tidak cocok');
                return;
            }

            // Check if email already exists
            if (usersData.some(user => user.email === userEmail)) {
                alert('Email sudah terdaftar');
                return;
            }

            // Create new user
            const newUser = {
                id: nextUserId++,
                name: userName,
                email: userEmail,
                registrationDate: formatDateToID(userRegistrationDate),
                totalPurchases: 0,
                totalSpent: 0,
                lastPurchase: "-",
                status: userStatus,
                purchaseHistory: []
            };

            usersData.push(newUser);
            filteredUsers = [...usersData];
            renderUsers();

            // Update overview cards
            updateOverviewCards();

            closeAddUserModal();
            alert('User berhasil ditambahkan!');
        });

        // Update overview cards
        function updateOverviewCards() {
            const totalUsers = usersData.length;
            const activeUsers = usersData.filter(user => user.status === 'Active').length;
            const thisMonth = new Date().getMonth();
            const thisYear = new Date().getFullYear();

            // Parse date string format "15 Jan 2024"
            const monthMap = {
                'Jan': 0, 'Feb': 1, 'Mar': 2, 'Apr': 3, 'Mei': 4, 'Jun': 5,
                'Jul': 6, 'Agu': 7, 'Sep': 8, 'Okt': 9, 'Nov': 10, 'Des': 11
            };

            const newRegistrations = usersData.filter(user => {
                const parts = user.registrationDate.split(' ');
                if (parts.length === 3) {
                    const month = monthMap[parts[1]];
                    const year = parseInt(parts[2]);
                    return month === thisMonth && year === thisYear;
                }
                return false;
            }).length;

            const totalPurchases = usersData.reduce((sum, user) => sum + user.totalPurchases, 0);

            // Update card displays (you can make these cards dynamic by adding IDs)
            // For now, the static values remain, but in production this would update
        }

        // Tab Navigation
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('[data-tab]');
            const tabContents = document.querySelectorAll('[data-tab-content]');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active class from all tabs
                    tabs.forEach(t => {
                        t.classList.remove('text-white', 'border-emerald-400', 'font-semibold', 'border-b-2');
                        t.classList.add('text-emerald-100/70', 'font-medium');
                    });

                    // Add active class to clicked tab
                    tab.classList.remove('text-emerald-100/70', 'font-medium');
                    tab.classList.add('text-white', 'border-emerald-400', 'font-semibold', 'border-b-2');

                    // Hide all tab contents
                    tabContents.forEach(content => content.classList.add('hidden'));

                    // Show corresponding content
                    const target = tab.getAttribute('data-tab');
                    const targetContent = document.querySelector(`[data-tab-content="${target}"]`);
                    if (targetContent) {
                        targetContent.classList.remove('hidden');

        function closeAssignEventsModal() {
            document.getElementById('assign-events-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Add Admin Button
        document.getElementById('add-admin-btn').addEventListener('click', function () {
            document.getElementById('add-admin-form-title').textContent = 'Tambah Admin/Staff Baru';
            document.getElementById('add-admin-form').reset();
            document.getElementById('admin-id').value = '';
            document.getElementById('admin-role').value = 'Staff';
            document.getElementById('admin-status').value = 'Active';
            editingAdminId = null;
            document.getElementById('add-admin-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });

        // Close Add Admin Modal
        document.getElementById('close-add-admin-modal').addEventListener('click', closeAddAdminModal);
        document.getElementById('add-admin-modal-backdrop').addEventListener('click', closeAddAdminModal);
        document.getElementById('cancel-add-admin-btn').addEventListener('click', closeAddAdminModal);

        function closeAddAdminModal() {
            document.getElementById('add-admin-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Edit Admin
        window.editAdmin = function (adminId) {
            const admin = adminsData.find(a => a.id === adminId);
            if (!admin) return;

            editingAdminId = adminId;
            document.getElementById('add-admin-form-title').textContent = 'Edit Pengelola Event';
            document.getElementById('admin-id').value = admin.id;
            document.getElementById('admin-name').value = admin.name;
            document.getElementById('admin-email').value = admin.email;
            document.getElementById('admin-role').value = admin.role;
            document.getElementById('admin-status').value = admin.status;
            document.getElementById('admin-password').value = '';
            document.getElementById('admin-password').required = false;
            document.getElementById('add-admin-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        };

        // Delete Admin
        window.deleteAdmin = function (adminId) {
            if (confirm('Apakah Anda yakin ingin menghapus admin/staff ini?')) {
                adminsData.splice(adminsData.findIndex(a => a.id === adminId), 1);
                filteredAdmins = [...adminsData];
                renderAdmins();
            }
        };

        // Add Admin Form Submit
        document.getElementById('add-admin-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const adminName = document.getElementById('admin-name').value;
            const adminEmail = document.getElementById('admin-email').value;
            const adminPassword = document.getElementById('admin-password').value;
            const adminRole = document.getElementById('admin-role').value;
            const adminStatus = document.getElementById('admin-status').value;

            // Validate password (only for new admins)
            if (!editingAdminId && adminPassword.length < 8) {
                alert('Password minimal 8 karakter');
                return;
            }

            // Check if email already exists (only for new admins)
            if (!editingAdminId && adminsData.some(a => a.email === adminEmail)) {
                alert('Email sudah terdaftar');
                return;
            }

            if (editingAdminId) {
                // Update existing admin
                const admin = adminsData.find(a => a.id === editingAdminId);
                if (admin) {
                    admin.name = adminName;
                    admin.email = adminEmail;
                    admin.role = adminRole;
                    admin.status = adminStatus;
                    if (adminPassword) {
                        // In real app, this would hash the password
                    }
                }
            } else {
                // Create new admin
                const newAdmin = {
                    id: nextAdminId++,
                    name: adminName,
                    email: adminEmail,
                    role: adminRole,
                    status: adminStatus,
                    assignedEvents: []
                };
                adminsData.push(newAdmin);
            }

            filteredAdmins = [...adminsData];
            renderAdmins();
            closeAddAdminModal();
            alert(editingAdminId ? 'Admin/Staff berhasil diperbarui!' : 'Admin/Staff berhasil ditambahkan!');
        });

        // Search Admins
        document.getElementById('search-admins').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            filteredAdmins = adminsData.filter(admin =>
                admin.name.toLowerCase().includes(searchTerm) ||
                admin.email.toLowerCase().includes(searchTerm) ||
                admin.role.toLowerCase().includes(searchTerm)
            );
            renderAdmins();
        });

        // Initial render
        renderUsers();
        renderAdmins();
    </script>
</body>

</html>