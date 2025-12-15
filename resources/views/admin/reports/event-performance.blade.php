<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Event Performance Report</title>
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Event / Match Performance Report</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Analisis performa setiap pertandingan: penjualan, okupansi stadion, kategori tiket terlaris, dan traffic pembelian.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="GET" action="{{ route('admin.reports.event-performance') }}" class="flex gap-3">
                                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <button type="submit" class="bg-emerald-500/25 text-emerald-50 px-5 py-2 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                        Filter
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Best Selling Category -->
                        @if($bestSellingCategory)
                        <div class="glass-card rounded-2xl p-6 mb-8">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-emerald-100/80 text-sm mb-2">Kategori Tiket Paling Laku</p>
                                    <h2 class="text-2xl font-bold text-white">{{ $bestSellingCategory['name'] }}</h2>
                                    <p class="text-sm text-emerald-100/70 mt-1">{{ number_format($bestSellingCategory['total_sold'], 0, ',', '.') }} tiket terjual</p>
                                </div>
                                <div class="text-right">
                                    <div class="w-20 h-20 rounded-full bg-emerald-500/20 border-2 border-emerald-400/30 flex items-center justify-center">
                                        <svg class="w-10 h-10 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Peak Sales Time -->
                        @if($peakSalesTimes->count() > 0)
                        <div class="glass-card rounded-2xl p-6 mb-8">
                            <h3 class="text-lg font-semibold text-white mb-4">Traffic Pembelian Berdasarkan Waktu</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                @foreach($peakSalesTimes->take(6) as $peak)
                                <div class="text-center p-4 rounded-xl bg-white/5 border border-white/10">
                                    <p class="text-2xl font-bold text-emerald-300">{{ $peak['hour'] }}</p>
                                    <p class="text-sm text-emerald-100/70 mt-1">{{ $peak['transaction_count'] }} transaksi</p>
                                    <p class="text-xs text-emerald-100/60">Rp {{ number_format($peak['total_revenue'], 0, ',', '.') }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Matches Performance Table -->
                        <div class="glass-card rounded-3xl p-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Daftar Match & Penjualan</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-4 pr-6">Match</th>
                                            <th class="py-4 pr-6">Event</th>
                                            <th class="py-4 pr-6">Tanggal</th>
                                            <th class="py-4 pr-6">Tiket Terjual</th>
                                            <th class="py-4 pr-6">Kapasitas</th>
                                            <th class="py-4 pr-6">Okupansi</th>
                                            <th class="py-4 pr-6">Revenue</th>
                                            <th class="py-4 pr-6">Peak Sales</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($matches as $match)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="py-4 pr-6">
                                                <div class="font-semibold text-white">{{ $match['match_name'] }}</div>
                                                <div class="text-xs text-emerald-100/60">{{ $match['venue'] }}</div>
                                            </td>
                                            <td class="py-4 pr-6">
                                                <div class="text-white">{{ $match['event_name'] }}</div>
                                                <div class="text-xs text-emerald-100/60">{{ $match['event_format'] }}</div>
                                            </td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $match['match_date'] }}</td>
                                            <td class="py-4 pr-6">
                                                <span class="font-semibold text-white">{{ number_format($match['sold_tickets'], 0, ',', '.') }}</span>
                                            </td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ number_format($match['total_capacity'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6">
                                                <div class="flex items-center gap-2">
                                                    <div class="flex-1 bg-white/10 rounded-full h-2">
                                                        <div class="bg-emerald-400 rounded-full h-2" style="width: {{ min($match['occupancy_rate'], 100) }}%"></div>
                                                    </div>
                                                    <span class="text-sm font-semibold text-white">{{ $match['occupancy_rate'] }}%</span>
                                                </div>
                                            </td>
                                            <td class="py-4 pr-6">
                                                <span class="font-semibold text-emerald-300">Rp {{ number_format($match['revenue'], 0, ',', '.') }}</span>
                                            </td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $match['peak_sales_hour'] }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="py-8 text-center text-emerald-100/60">
                                                Tidak ada data match untuk periode yang dipilih
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Category Sales Detail -->
                        @if($matches->count() > 0)
                        <div class="glass-card rounded-3xl p-8 mt-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Detail Penjualan per Kategori</h3>
                            <div class="space-y-6">
                                @foreach($matches as $match)
                                @if($match['category_sales']->count() > 0)
                                <div class="border-b border-white/10 pb-6 last:border-0 last:pb-0">
                                    <h4 class="font-semibold text-white mb-4">{{ $match['match_name'] }}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        @foreach($match['category_sales'] as $category)
                                        <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="font-medium text-white">{{ $category['name'] }}</span>
                                                <span class="text-xs text-emerald-100/60">{{ $category['percentage'] }}%</span>
                                            </div>
                                            <div class="text-sm text-emerald-100/70">
                                                {{ number_format($category['sold'], 0, ',', '.') }} / {{ number_format($category['capacity'], 0, ',', '.') }} tiket
                                            </div>
                                            <div class="mt-2 bg-white/10 rounded-full h-1.5">
                                                <div class="bg-emerald-400 rounded-full h-1.5" style="width: {{ min($category['percentage'], 100) }}%"></div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

