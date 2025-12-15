<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Payment Report</title>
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Report Transaksi (Payment Report)</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Laporan transaksi lengkap: status pembayaran, metode pembayaran, rekonsiliasi Midtrans, dan waktu pembayaran rata-rata.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="GET" action="{{ route('admin.reports.payment-report') }}" class="flex gap-3">
                                    <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}" class="rounded-xl bg-white/10 border border-white/20 text-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400">
                                    <button type="submit" class="bg-emerald-500/25 text-emerald-50 px-5 py-2 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                        Filter
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            @foreach($statusStats as $stat)
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">{{ ucfirst($stat['status']) }}</p>
                                <p class="text-3xl font-semibold text-white">{{ number_format($stat['count'], 0, ',', '.') }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Rp {{ number_format($stat['total_amount'], 0, ',', '.') }}</p>
                            </div>
                            @endforeach
                            <div class="glass-card rounded-2xl p-6">
                                <p class="text-emerald-100/80 text-sm mb-2">Average Payment Time</p>
                                <p class="text-3xl font-semibold text-emerald-300">{{ $averagePaymentTimeFormatted }}</p>
                                <p class="text-xs text-emerald-100/60 mt-2">Waktu rata-rata pembayaran</p>
                            </div>
                        </div>

                        <!-- Payment Method Statistics -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Statistik per Metode Pembayaran</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @forelse($paymentMethodStats as $method)
                                <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-semibold text-white">{{ $method['method'] }}</span>
                                        <span class="text-xs text-emerald-100/60">{{ $method['count'] }} transaksi</span>
                                    </div>
                                    <p class="text-lg font-bold text-emerald-300">Rp {{ number_format($method['total_amount'], 0, ',', '.') }}</p>
                                </div>
                                @empty
                                <div class="col-span-full text-center py-4 text-emerald-100/60">
                                    Tidak ada data metode pembayaran
                                </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Midtrans Reconciliation -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <h3 class="text-xl font-semibold text-white mb-6">Rekonsiliasi dengan Midtrans (Settlement Report)</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-4 pr-6">Transaction Code</th>
                                            <th class="py-4 pr-6">Midtrans Order ID</th>
                                            <th class="py-4 pr-6">Midtrans Transaction ID</th>
                                            <th class="py-4 pr-6">Payment Type</th>
                                            <th class="py-4 pr-6">Amount</th>
                                            <th class="py-4 pr-6">Paid At</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($midtransSettlements->take(20) as $settlement)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="py-4 pr-6 text-white font-mono text-xs">{{ $settlement['transaction_code'] }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80 font-mono text-xs">{{ $settlement['midtrans_order_id'] }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80 font-mono text-xs">{{ $settlement['midtrans_transaction_id'] ?? 'N/A' }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $settlement['payment_type'] ?? 'N/A' }}</td>
                                            <td class="py-4 pr-6 font-semibold text-emerald-300">Rp {{ number_format($settlement['amount'], 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $settlement['paid_at'] }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-emerald-100/60">
                                                Tidak ada data settlement
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- All Transactions -->
                        <div class="glass-card rounded-3xl p-8">
                            <h3 class="text-xl font-semibold text-white mb-6">List Transaksi Lengkap</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-4 pr-6">Transaction Code</th>
                                            <th class="py-4 pr-6">User</th>
                                            <th class="py-4 pr-6">Match</th>
                                            <th class="py-4 pr-6">Amount</th>
                                            <th class="py-4 pr-6">Payment Method</th>
                                            <th class="py-4 pr-6">Status</th>
                                            <th class="py-4 pr-6">Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($transactions->take(50) as $transaction)
                                        <tr class="hover:bg-white/5 transition">
                                            <td class="py-4 pr-6 text-white font-mono text-xs">{{ $transaction->transaction_code }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $transaction->user->name ?? 'N/A' }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">
                                                @php
                                                    $match = $transaction->match;
                                                    $matchName = $match ? ($match->home_team . ' vs ' . $match->away_team) : ($transaction->match?->event?->name ?? 'N/A');
                                                @endphp
                                                {{ $matchName }}
                                            </td>
                                            <td class="py-4 pr-6 font-semibold text-emerald-300">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $transaction->midtrans_payment_type ?? $transaction->payment_method ?? 'N/A' }}</td>
                                            <td class="py-4 pr-6">
                                                @php
                                                    $statusColors = [
                                                        'success' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/30',
                                                        'pending' => 'bg-amber-500/15 text-amber-200 border-amber-400/30',
                                                        'failed' => 'bg-rose-500/15 text-rose-200 border-rose-400/30',
                                                        'expired' => 'bg-gray-500/15 text-gray-200 border-gray-400/30',
                                                        'cancelled' => 'bg-red-500/15 text-red-200 border-red-400/30',
                                                    ];
                                                    $statusColor = $statusColors[$transaction->status] ?? 'bg-gray-500/15 text-gray-200 border-gray-400/30';
                                                @endphp
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border {{ $statusColor }}">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </td>
                                            <td class="py-4 pr-6 text-emerald-100/80">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="py-8 text-center text-emerald-100/60">
                                                Tidak ada data transaksi untuk periode yang dipilih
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

