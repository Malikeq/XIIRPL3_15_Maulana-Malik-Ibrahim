<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Admin Dashboard</title>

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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Dashboard Admin</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Kelola pertandingan, tiket, dan pengguna FootTicket dari satu tempat dengan tampilan data yang modern dan responsif.
                                </p>
                            </div>
                        </div>

                        <!-- Stats Overview -->
                        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 mb-12" id="penjualan">
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Total Penjualan</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalSales, 0, ',', '.') }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $salesChangePercent >= 0 ? '+' : '' }}{{ $salesChangePercent }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Dalam 30 hari terakhir</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Pengguna Aktif</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($activeUsers, 0, ',', '.') }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $activeUsersChangePercent >= 0 ? '+' : '' }}{{ $activeUsersChangePercent }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Pengguna aktif minggu ini</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Pertandingan Dijadwalkan</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $scheduledMatches }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $matchesChange >= 0 ? '+' : '' }}{{ $matchesChange }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Dalam bulan berjalan</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Pendapatan</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">
                                        @if($revenue >= 1000000000)
                                            Rp {{ number_format($revenue / 1000000000, 1, ',', '.') }} M
                                        @elseif($revenue >= 1000000)
                                            Rp {{ number_format($revenue / 1000000, 1, ',', '.') }} Jt
                                        @else
                                            Rp {{ number_format($revenue, 0, ',', '.') }}
                                        @endif
                                    </span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $revenueChangePercent >= 0 ? '+' : '' }}{{ $revenueChangePercent }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Revenue 30 hari terakhir</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Transaksi Tertunda</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $pendingTransactions }}</span>
                                    <span class="text-xs text-emerald-200 bg-amber-500/20 border border-amber-300/40 px-2 py-0.5 rounded-full">{{ $pendingChange >= 0 ? '+' : '' }}{{ $pendingChange }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Menunggu verifikasi pembayaran</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Refund Diproses</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ $refunded }}</span>
                                    <span class="text-xs text-emerald-200 bg-white/10 border border-white/20 px-2 py-0.5 rounded-full">{{ $refundChangePercent >= 0 ? '+' : '' }}{{ $refundChangePercent }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">24 jam terakhir</p>
                            </div>
                        </div>

                        <!-- Data visualisation -->
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12 mb-16">
                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Tren Penjualan</h2>
                                        <p class="text-sm text-emerald-100/70">Volume tiket terjual per hari dalam 14 hari terakhir.</p>
                                    </div>
                                    <select class="bg-white/10 border border-white/20 text-emerald-100/80 text-xs font-medium rounded-lg px-3 py-1 focus:outline-none focus:ring-emerald-400">
                                        <option class="bg-gray-900">14 hari</option>
                                        <option class="bg-gray-900">30 hari</option>
                                        <option class="bg-gray-900">90 hari</option>
                                    </select>
                                </div>
                                <div class="relative h-48 flex items-end gap-2">
                                    @foreach ($salesTrendPercentages as $height)
                                        <div class="flex-1">
                                            <div class="w-full bg-emerald-500/20 border border-emerald-400/30 rounded-t-xl transition hover:bg-emerald-400/30" style="height: {{ $height }}%;"></div>
                                        </div>
                                    @endforeach
                                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-900/40 via-transparent to-transparent pointer-events-none rounded-2xl"></div>
                                </div>
                            </div>

                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Top 5 Pertandingan</h2>
                                        <p class="text-sm text-emerald-100/70">Event dengan penjualan tertinggi bulan ini.</p>
                                    </div>
                                </div>
                                <ul class="space-y-4 text-sm text-emerald-100/80">
                                    @forelse ($topMatches as $event)
                                        <li class="flex items-center justify-between gap-3">
                                            <div>
                                                <p class="font-medium text-white">{{ $event['match'] }}</p>
                                                <p class="text-xs text-emerald-100/60">{{ $event['sales'] }}</p>
                                            </div>
                                            <span class="text-xs font-semibold text-emerald-200 bg-emerald-500/15 border border-emerald-400/30 px-3 py-1 rounded-full">{{ $event['badge'] }}</span>
                                        </li>
                                    @empty
                                        <li class="text-emerald-100/60 text-sm">Belum ada data penjualan</li>
                                    @endforelse
                                </ul>
                            </div>

                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Distribusi Tiket</h2>
                                        <p class="text-sm text-emerald-100/70">Komposisi kategori tiket yang terjual.</p>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    @forelse ($categoryDistribution as $segment)
                                        <div>
                                            <div class="flex items-center justify-between text-sm text-emerald-100/70">
                                                <span>{{ $segment['label'] }}</span>
                                                <span>{{ $segment['value'] }}%</span>
                                            </div>
                                            <div class="mt-2 h-2 rounded-full bg-white/10 overflow-hidden">
                                                <div class="h-full bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600" style="width: {{ $segment['value'] }}%"></div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-emerald-100/60 text-sm">Belum ada data distribusi tiket</p>
                                    @endforelse
                                </div>

                                <div class="mt-6 border-t border-white/10 pt-4">
                                    <h3 class="text-sm font-semibold text-white mb-2">Metode Pembayaran</h3>
                                    <ul class="text-sm text-emerald-100/80 space-y-2">
                                        @forelse ($paymentMethodDistribution as $method)
                                            <li class="flex justify-between"><span>{{ $method['method'] }}</span><span>{{ $method['percentage'] }}%</span></li>
                                        @empty
                                            <li class="text-emerald-100/60 text-sm">Belum ada data pembayaran</li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12 mt-16">
                            <!-- Upcoming Matches Table -->
                            <div class="glass-card rounded-3xl p-8 xl:col-span-2 space-y-6">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Pertandingan Mendatang</h2>
                                        <p class="text-sm text-emerald-100/70">Kelola jadwal pertandingan yang belum berlangsung.</p>
                                    </div>
                                    <a href="#" class="text-sm text-emerald-200 hover:text-white transition">Lihat Semua</a>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-left text-sm text-emerald-100/80">
                                        <thead>
                                            <tr class="text-emerald-100/60 uppercase text-xs">
                                                <th class="py-3 pr-4">Tanggal</th>
                                                <th class="py-3 pr-4">Pertandingan</th>
                                                <th class="py-3 pr-4">Lokasi</th>
                                                <th class="py-3 pr-4">Status</th>
                                                <th class="py-3 pr-4 text-right">Penjualan</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/10">
                                            @forelse ($upcomingMatches as $match)
                                                <tr class="hover:bg-white/5 transition">
                                                    <td class="py-4 pr-4">{{ $match['date'] }}</td>
                                                    <td class="py-4 pr-4 text-white font-medium">{{ $match['match'] }}</td>
                                                    <td class="py-4 pr-4">{{ $match['venue'] }}</td>
                                                    <td class="py-4 pr-4">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $match['status_class'] }}">{{ $match['status'] }}</span>
                                                    </td>
                                                    <td class="py-4 pr-4 text-right">{{ $match['sales'] }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="py-4 text-center text-emerald-100/60">Tidak ada pertandingan mendatang</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Operational Panel -->
                            <div class="glass-card rounded-3xl p-8 flex flex-col gap-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white">Ringkasan Aktivitas</h2>
                                    <p class="text-sm text-emerald-100/70">Monitor perubahan terbaru di platform FootTicket.</p>
                                </div>

                                <div class="space-y-4 text-sm text-emerald-100/80">
                                    @forelse ($activities as $index => $activity)
                                        <div class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-full {{ $activity['badge_class'] }}">{{ $index + 1 }}</span>
                                            <div>
                                                <p class="text-white font-medium">{{ $activity['title'] }}</p>
                                                <p class="text-emerald-100/60">{{ $activity['message'] }}</p>
                                                <span class="text-xs text-emerald-100/50">{{ $activity['time'] }}</span>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-emerald-100/60 text-sm">Tidak ada aktivitas terbaru</p>
                                    @endforelse
                                </div>

                                <div class="border-t border-white/10 pt-6">
                                    <h3 class="text-white font-semibold mb-2">Bantuan Cepat</h3>
                                    <div class="flex flex-col gap-3 text-sm">
                                        <a class="inline-flex items-center gap-2 text-emerald-200 hover:text-white transition" href="#">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 1.78-2 3.272-2 1.931 0 3.5 1.343 3.5 3 0 1.657-1.569 3-3.5 3-.088 0-.176-.003-.263-.01m-2.964 3.01h6.014"></path>
                                            </svg>
                                            Panduan Admin
                                        </a>
                                        <a class="inline-flex items-center gap-2 text-emerald-200 hover:text-white transition" href="#">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l9-4 9 4-9 4-9-4z M21 10l-9 4-9-4"></path>
                                            </svg>
                                            Laporan Penjualan
                                        </a>
                                        <a class="inline-flex items-center gap-2 text-emerald-200 hover:text-white transition" href="#">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                                            </svg>
                                            Impor/ Ekspor Data
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Operational Tables -->
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12 mt-16" id="operasional">
                            <div class="glass-card rounded-3xl p-8 xl:col-span-2 space-y-6">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Transaksi Terbaru</h2>
                                        <p class="text-sm text-emerald-100/70">5 transaksi terakhir termasuk status dan metode pembayaran.</p>
                                    </div>
                                    <a href="#" class="text-sm text-emerald-200 hover:text-white transition">Unduh CSV</a>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-left text-sm text-emerald-100/80">
                                        <thead>
                                            <tr class="text-emerald-100/60 uppercase text-xs">
                                                <th class="py-3 pr-4">ID Transaksi</th>
                                                <th class="py-3 pr-4">Pengguna</th>
                                                <th class="py-3 pr-4">Pertandingan</th>
                                                <th class="py-3 pr-4">Metode</th>
                                                <th class="py-3 pr-4">Total</th>
                                                <th class="py-3 pr-4 text-right">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/10">
                                            @forelse ($recentTransactions as $tx)
                                                <tr class="hover:bg-white/5 transition">
                                                    <td class="py-4 pr-4 text-white font-medium">{{ $tx['id'] }}</td>
                                                    <td class="py-4 pr-4">{{ $tx['user'] }}</td>
                                                    <td class="py-4 pr-4">{{ $tx['match'] }}</td>
                                                    <td class="py-4 pr-4">{{ $tx['method'] }}</td>
                                                    <td class="py-4 pr-4">{{ $tx['total'] }}</td>
                                                    <td class="py-4 pr-4 text-right">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $tx['status_class'] }}">{{ $tx['status'] }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="py-4 text-center text-emerald-100/60">Tidak ada transaksi terbaru</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Peringatan</h2>
                                        <p class="text-sm text-emerald-100/70">Notifikasi prioritas tinggi untuk admin.</p>
                                    </div>
                                    
                                </div>
                                <ul class="space-y-4 text-sm text-emerald-100/80">
                                    @forelse ($alerts as $alert)
                                        <li class="flex items-start gap-3">
                                            <span class="mt-1 inline-flex h-8 w-8 items-center justify-center rounded-full 
                                                @if($alert['type'] === 'error') bg-rose-500/20 border border-rose-300/40 text-rose-200
                                                @elseif($alert['type'] === 'warning') bg-amber-500/20 border border-amber-300/40 text-amber-200
                                                @else bg-emerald-500/20 border border-emerald-400/30 text-emerald-200
                                                @endif">
                                                @if($alert['icon'] === 'warning')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M4.93 4.93l14.14 14.14M9.17 3h5.66a2 2 0 011.789 1.106l4.708 9.417a2 2 0 01-.179 2.041l-5.495 7.326A2 2 0 0113.83 24H10.17a2 2 0 01-1.763-.987L2.912 14.564a2 2 0 01-.177-2.049l4.687-9.419A2 2 0 019.17 3z"></path>
                                                    </svg>
                                                @elseif($alert['icon'] === 'info')
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z"></path>
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5-5 5M6 7h4a2 2 0 012 2v6a2 2 0 01-2 2H6"></path>
                                                    </svg>
                                                @endif
                                            </span>
                                            <div>
                                                <p class="text-white font-medium">{{ $alert['title'] }}</p>
                                                <p class="text-emerald-100/60">{{ $alert['message'] }}</p>
                                                <span class="text-xs text-emerald-100/50">{{ $alert['time'] }}</span>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="text-emerald-100/60 text-sm">Tidak ada peringatan</li>
                                    @endforelse
                                </ul>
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
