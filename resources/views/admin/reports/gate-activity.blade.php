<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Gate Activity Report</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">
    <div class="min-h-screen flex flex-col">
        @include('partials.navbar', ['isAdmin' => true])
        @include('admin.partials.sidebar')

        <main id="admin-content" class="flex-1 px-4 sm:px-6 lg:px-10 py-12 mt-24 transition-all duration-300 md:ml-64 md:mt-16">
            <div class="max-w-7xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-12 shadow-2xl">
                    <div class="hero-content relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Report Check-in / Gate Activity</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Aktivitas check-in hari H: tiket yang sudah scan, belum scan, aktivitas gate, dan waktu check-in terbanyak.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="GET" action="{{ route('admin.reports.gate-activity') }}" class="flex gap-3">
                                    <input type="date" name="date" value="{{ request('date', $date->format('Y-m-d')) }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <button type="submit" class="bg-emerald-500/25 text-emerald-50 px-5 py-2 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                        Filter
                                    </button>
                                </form>
                            </div>
                        </div>

                        @forelse($gateActivity as $activity)
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="text-xl font-semibold text-white">{{ $activity['match_name'] }}</h3>
                                    <p class="text-sm text-emerald-100/70">{{ $activity['event_name'] }} • {{ $activity['match_date'] }} • {{ $activity['venue'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-emerald-100/70">Peak Check-in</p>
                                    <p class="text-lg font-semibold text-emerald-300">{{ $activity['peak_checkin_hour'] }}</p>
                                </div>
                            </div>

                            <!-- Summary Cards -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                <div class="glass-card rounded-xl p-6">
                                    <p class="text-emerald-100/80 text-sm mb-2">Total Tiket</p>
                                    <p class="text-3xl font-semibold text-white">{{ number_format($activity['total_tickets'], 0, ',', '.') }}</p>
                                </div>
                                <div class="glass-card rounded-xl p-6 bg-emerald-500/10 border-emerald-400/20">
                                    <p class="text-emerald-100/80 text-sm mb-2">Sudah Scan</p>
                                    <p class="text-3xl font-semibold text-emerald-300">{{ number_format($activity['scanned_tickets'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-emerald-100/60 mt-2">{{ $activity['scan_rate'] }}% dari total</p>
                                </div>
                                <div class="glass-card rounded-xl p-6 bg-amber-500/10 border-amber-400/20">
                                    <p class="text-emerald-100/80 text-sm mb-2">Belum Scan</p>
                                    <p class="text-3xl font-semibold text-amber-300">{{ number_format($activity['not_scanned_tickets'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-emerald-100/60 mt-2">{{ 100 - $activity['scan_rate'] }}% dari total</p>
                                </div>
                            </div>

                            <!-- Gate Statistics -->
                            <div>
                                <h4 class="text-lg font-semibold text-white mb-4">Aktivitas per Gate</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @forelse($activity['gate_stats'] as $gate)
                                    <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="font-semibold text-white">{{ $gate['gate'] }}</span>
                                            <span class="text-xs text-emerald-100/60">{{ $gate['total'] }} tiket</span>
                                        </div>
                                        <div class="space-y-2">
                                            <div class="flex justify-between text-sm">
                                                <span class="text-emerald-100/70">Sudah Scan</span>
                                                <span class="font-semibold text-emerald-300">{{ $gate['scanned'] }}</span>
                                            </div>
                                            <div class="flex justify-between text-sm">
                                                <span class="text-emerald-100/70">Belum Scan</span>
                                                <span class="font-semibold text-amber-300">{{ $gate['not_scanned'] }}</span>
                                            </div>
                                            <div class="mt-2 bg-white/10 rounded-full h-2">
                                                @php
                                                    $scanRate = $gate['total'] > 0 ? round(($gate['scanned'] / $gate['total']) * 100, 1) : 0;
                                                @endphp
                                                <div class="bg-emerald-400 rounded-full h-2" style="width: {{ $scanRate }}%"></div>
                                            </div>
                                            <p class="text-xs text-emerald-100/60 text-center">{{ $scanRate }}% scan rate</p>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="col-span-full text-center py-4 text-emerald-100/60">
                                        Tidak ada data gate untuk match ini
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="glass-card rounded-3xl p-8 text-center">
                            <svg class="w-16 h-16 text-emerald-300/50 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="text-xl font-semibold text-white mb-2">Tidak Ada Data</h3>
                            <p class="text-emerald-100/70">Tidak ada pertandingan pada tanggal yang dipilih</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

