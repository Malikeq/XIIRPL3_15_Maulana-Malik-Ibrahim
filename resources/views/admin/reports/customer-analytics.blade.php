<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Customer Analytics Report</title>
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Report Customer (User Analytics)</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Analitik pengguna: pengguna baru, user aktif, total pembelian per user, dan segmentasi user.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="GET" action="{{ route('admin.reports.customer-analytics') }}" class="flex gap-3">
                                    <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <button type="submit" class="bg-emerald-500/25 text-emerald-50 px-5 py-2 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                        Filter
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Summary Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Total Users</p>
                                <p class="text-3xl font-semibold text-white">{{ number_format($totalUsers, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Semua pengguna terdaftar</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">New Users</p>
                                <p class="text-3xl font-semibold text-emerald-300">{{ number_format($newUsers, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Periode terpilih</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Active Users (Daily)</p>
                                <p class="text-3xl font-semibold text-blue-300">{{ number_format($dailyActiveUsers, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Hari ini</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Active Users (Weekly)</p>
                                <p class="text-3xl font-semibold text-purple-300">{{ number_format($weeklyActiveUsers, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">7 hari terakhir</p>
                            </div>
                        </div>

                        <!-- User Segmentation -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Segmentasi User</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-400/20">
                                    <p class="text-sm text-emerald-100/70 mb-2">Frequent Buyers</p>
                                    <p class="text-2xl font-bold text-emerald-300">{{ number_format($userSegmentation['frequent'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-emerald-100/60 mt-2">≥ 5 pembelian</p>
                                </div>
                                <div class="p-4 rounded-xl bg-blue-500/10 border border-blue-400/20">
                                    <p class="text-sm text-emerald-100/70 mb-2">Regular Buyers</p>
                                    <p class="text-2xl font-bold text-blue-300">{{ number_format($userSegmentation['regular'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-emerald-100/60 mt-2">2-4 pembelian</p>
                                </div>
                                <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-400/20">
                                    <p class="text-sm text-emerald-100/70 mb-2">One-time Buyers</p>
                                    <p class="text-2xl font-bold text-amber-300">{{ number_format($userSegmentation['one_time'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-emerald-100/60 mt-2">1 pembelian</p>
                                </div>
                                <div class="p-4 rounded-xl bg-gray-500/10 border border-gray-400/20">
                                    <p class="text-sm text-emerald-100/70 mb-2">Non-buyers</p>
                                    <p class="text-2xl font-bold text-gray-300">{{ number_format($userSegmentation['non_buyer'], 0, ',', '.') }}</p>
                                    <p class="text-xs text-emerald-100/60 mt-2">Belum pernah beli</p>
                                </div>
                            </div>
                        </div>

                        <!-- Top Customers -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Top Customers (Berdasarkan Total Pembelian)</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-4 pr-6">Rank</th>
                                            <th class="py-4 pr-6">Nama</th>
                                            <th class="py-4 pr-6">Email</th>
                                            <th class="py-4 pr-6">Total Pembelian</th>
                                            <th class="py-4 pr-6">Total Amount</th>
                                            <th class="py-4 pr-6">Last Purchase</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($topCustomers as $index => $customer)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="py-4 pr-6">
                                                @if($index < 3)
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-300 font-bold">
                                                        {{ $index + 1 }}
                                                    </span>
                                                @else
                                                    <span class="text-emerald-100/80">{{ $index + 1 }}</span>
                                                @endif
                                            </td>
                                            <td class="py-4 pr-6 text-white font-semibold">{{ $customer->name }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $customer->email }}</td>
                                            <td class="py-4 pr-6 text-emerald-300 font-semibold">{{ $customer->total_purchases }}</td>
                                            <td class="py-4 pr-6 font-semibold text-emerald-300">Rp {{ number_format($customer->total_amount, 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $customer->last_purchase ? $customer->last_purchase->format('d M Y') : 'N/A' }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-emerald-100/60">
                                                Tidak ada data customer
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- User Growth Chart Data (for potential chart integration) -->
                        <div class="glass-card rounded-3xl p-8">
                            <h3 class="text-xl font-semibold text-white mb-6">User Growth (Periode Terpilih)</h3>
                            <div class="space-y-3">
                                @forelse($userGrowth as $growth)
                                <div class="flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/10">
                                    <div>
                                        <p class="font-semibold text-white">{{ $growth['date'] }}</p>
                                        <p class="text-sm text-emerald-100/70">{{ $growth['count'] }} pengguna baru</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-lg font-bold text-emerald-300">{{ $growth['count'] }}</p>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-8 text-emerald-100/60">
                                    Tidak ada data pertumbuhan user untuk periode yang dipilih
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

