<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Financial Summary Report</title>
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Report Keuangan Bulanan</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Laporan keuangan lengkap: total income, fee Midtrans, net income, dan laporan pajak (PPN, PPh).
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="GET" action="{{ route('admin.reports.financial-summary') }}" class="flex gap-3">
                                    <input type="month" name="month" value="{{ request('month', $month->format('Y-m')) }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <button type="submit" class="bg-emerald-500/25 text-emerald-50 px-5 py-2 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                        Filter
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Financial Summary Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Total Income</p>
                                <p class="text-3xl font-semibold text-white">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Gross Revenue</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Midtrans Fee</p>
                                <p class="text-3xl font-semibold text-amber-300">Rp {{ number_format($midtransFee, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">1.5% dari Total Income</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Net Income</p>
                                <p class="text-3xl font-semibold text-emerald-300">Rp {{ number_format($netIncome, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Setelah Fee Midtrans</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">PPN (11%)</p>
                                <p class="text-3xl font-semibold text-blue-300">Rp {{ number_format($ppn, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Pajak Pertambahan Nilai</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">PPh Vendor (2%)</p>
                                <p class="text-3xl font-semibold text-purple-300">Rp {{ number_format($pph, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Pajak Penghasilan</p>
                            </div>
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Net Income After Tax</p>
                                <p class="text-3xl font-semibold text-green-300">Rp {{ number_format($netIncomeAfterTax, 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Final Income</p>
                            </div>
                        </div>

                        <!-- Financial Breakdown -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Rincian Keuangan</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-4 rounded-xl bg-white/5 border border-white/10">
                                    <span class="text-emerald-100/80">Total Income (Gross Revenue)</span>
                                    <span class="font-semibold text-white">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center p-4 rounded-xl bg-white/5 border border-white/10">
                                    <span class="text-emerald-100/80">Midtrans Fee (1.5%)</span>
                                    <span class="font-semibold text-amber-300">- Rp {{ number_format($midtransFee, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center p-4 rounded-xl bg-emerald-500/10 border border-emerald-400/20">
                                    <span class="text-emerald-100 font-semibold">Net Income</span>
                                    <span class="font-bold text-emerald-300">Rp {{ number_format($netIncome, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center p-4 rounded-xl bg-white/5 border border-white/10">
                                    <span class="text-emerald-100/80">PPN (11%)</span>
                                    <span class="font-semibold text-blue-300">- Rp {{ number_format($ppn, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center p-4 rounded-xl bg-white/5 border border-white/10">
                                    <span class="text-emerald-100/80">PPh Vendor (2%)</span>
                                    <span class="font-semibold text-purple-300">- Rp {{ number_format($pph, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center p-4 rounded-xl bg-green-500/10 border border-green-400/20">
                                    <span class="text-green-100 font-bold text-lg">Net Income After Tax</span>
                                    <span class="font-bold text-green-300 text-xl">Rp {{ number_format($netIncomeAfterTax, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Financial per Event -->
                        <div class="glass-card rounded-3xl p-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Laporan Keuangan per Event</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-4 pr-6">Event</th>
                                            <th class="py-4 pr-6">Total Income</th>
                                            <th class="py-4 pr-6">Midtrans Fee</th>
                                            <th class="py-4 pr-6">Net Income</th>
                                            <th class="py-4 pr-6">PPN</th>
                                            <th class="py-4 pr-6">PPh</th>
                                            <th class="py-4 pr-6">Net After Tax</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($eventFinancials as $event)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="py-4 pr-6">
                                                <div class="font-semibold text-white">{{ $event['event_name'] }}</div>
                                                <div class="text-xs text-emerald-100/60">{{ $event['event_format'] }}</div>
                                            </td>
                                            <td class="py-4 pr-6 text-white">Rp {{ number_format($event['total_income'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-amber-300">Rp {{ number_format($event['midtrans_fee'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-emerald-300">Rp {{ number_format($event['net_income'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-blue-300">Rp {{ number_format($event['ppn'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-purple-300">Rp {{ number_format($event['pph'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6">
                                                <span class="font-semibold text-green-300">Rp {{ number_format($event['net_after_tax'], 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="py-8 text-center text-emerald-100/60">
                                                Tidak ada data keuangan untuk bulan yang dipilih
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

