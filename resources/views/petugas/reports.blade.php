<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Laporan Petugas</title>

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
        @include('partials.navbar', ['isPetugas' => true])

        <aside id="petugas-sidebar"
            class="fixed top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 bg-white/5 backdrop-blur-2xl border-r border-white/10">
            <div class="h-full flex flex-col justify-between py-8 px-6">
                <div class="space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-100/60 mb-3">Navigasi</p>
                        <nav class="space-y-2 text-sm font-medium text-emerald-100/80">
                            <a href="{{ route('petugas.dashboard') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6">
                                    </path>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('petugas.scan') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1h2a1 1 0 011 1v2a1 1 0 01-1 1H9a1 1 0 01-1-1v-2a1 1 0 00-1-1H5z">
                                    </path>
                                </svg>
                                Scan Tiket
                            </a>
                            <a href="{{ route('petugas.tickets') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                    </path>
                                </svg>
                                Daftar Tiket
                            </a>
                            <a href="{{ route('petugas.reports') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                                Laporan
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </aside>

        <main id="petugas-content"
            class="flex-1 px-4 sm:px-6 lg:px-10 py-12 mt-24 transition-all duration-300 md:ml-64 md:mt-16">
            <div class="max-w-7xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-12 shadow-2xl">
                    <div class="blur-ball blur-ball--emerald -top-16 -left-16 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-16 hidden md:block"></div>

                    <div class="hero-content relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Laporan Validasi Tiket</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Lihat statistik tiket tervalidasi dan belum tervalidasi untuk event yang Anda
                                    tangani.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form action="{{ route('petugas.reports.export') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                                            </path>
                                        </svg>
                                        Export PDF
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Summary Statistics -->
                        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-4 mb-12">
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Total Tiket</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($totalTickets, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Semua tiket yang ditugaskan</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Tiket Tervalidasi</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($totalScanned, 0, ',', '.') }}</span>
                                    <span
                                        class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ number_format($scanPercentage, 1) }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Sudah discanning</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Belum Tervalidasi</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($totalUnscanned, 0, ',', '.') }}</span>
                                    <span
                                        class="text-xs text-amber-200 bg-amber-500/20 border border-amber-400/30 px-2 py-0.5 rounded-full">{{ number_format(100 - $scanPercentage, 1) }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Belum discanning</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Progress</p>
                                <div class="flex items-end gap-3">
                                    <span
                                        class="text-3xl font-semibold text-white">{{ number_format($scanPercentage, 1) }}%</span>
                                </div>
                                <div class="mt-3">
                                    <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600"
                                            style="width: {{ $scanPercentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Scanned Tickets Table -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white">Tiket Tervalidasi</h2>
                                    <p class="text-sm text-emerald-100/70">Daftar tiket yang sudah discanning
                                        ({{ number_format($totalScanned, 0, ',', '.') }} tiket)</p>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm text-emerald-100/80">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-3 pr-4">Kode Tiket</th>
                                            <th class="py-3 pr-4">Pemilik</th>
                                            <th class="py-3 pr-4">Event/Match</th>
                                            <th class="py-3 pr-4">Kategori</th>
                                            <th class="py-3 pr-4">Waktu Validasi</th>
                                            <th class="py-3 pr-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($scannedTickets->take(10) as $ticket)
                                            <tr class="hover:bg-white/5 transition">
                                                <td class="py-4 pr-4 font-mono text-xs">{{ $ticket->ticket_code }}</td>
                                                <td class="py-4 pr-4">
                                                    <div class="font-medium text-white">
                                                        {{ $ticket->transaction->user->name ?? '-' }}</div>
                                                    <div class="text-xs text-emerald-100/60">
                                                        {{ $ticket->transaction->transaction_code }}</div>
                                                </td>
                                                <td class="py-4 pr-4">
                                                    @if($ticket->transaction->match)
                                                        <div class="font-medium text-white">
                                                            {{ $ticket->transaction->match->home_team }} vs
                                                            {{ $ticket->transaction->match->away_team }}</div>
                                                        <div class="text-xs text-emerald-100/60">
                                                            {{ $ticket->transaction->match->match_date->format('d M Y') }}</div>
                                                    @else
                                                        <div class="font-medium text-white">
                                                            {{ $ticket->ticketCategory->event->name ?? '-' }}</div>
                                                    @endif
                                                </td>
                                                <td class="py-4 pr-4">{{ $ticket->ticketCategory->name ?? '-' }}</td>
                                                <td class="py-4 pr-4">
                                                    {{ $ticket->scanned_at ? $ticket->scanned_at->format('d/m/Y H:i') : '-' }}
                                                </td>
                                                <td class="py-4 pr-4">
                                                    <span
                                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-200 border border-emerald-400/30">Tervalidasi</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-12 text-center text-emerald-100/60 italic">Belum
                                                    ada tiket yang tervalidasi</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @if($totalScanned > 10)
                                    <div class="mt-4 text-center text-sm text-emerald-100/60">
                                        Menampilkan 10 dari {{ number_format($totalScanned, 0, ',', '.') }} tiket. Export
                                        PDF untuk melihat semua data.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Unscanned Tickets Table -->
                        <div class="glass-card rounded-3xl p-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white">Tiket Belum Tervalidasi</h2>
                                    <p class="text-sm text-emerald-100/70">Daftar tiket yang belum discanning
                                        ({{ number_format($totalUnscanned, 0, ',', '.') }} tiket)</p>
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm text-emerald-100/80">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-3 pr-4">Kode Tiket</th>
                                            <th class="py-3 pr-4">Pemilik</th>
                                            <th class="py-3 pr-4">Event/Match</th>
                                            <th class="py-3 pr-4">Kategori</th>
                                            <th class="py-3 pr-4">Tanggal Pembelian</th>
                                            <th class="py-3 pr-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse($unscannedTickets->take(10) as $ticket)
                                            <tr class="hover:bg-white/5 transition">
                                                <td class="py-4 pr-4 font-mono text-xs">{{ $ticket->ticket_code }}</td>
                                                <td class="py-4 pr-4">
                                                    <div class="font-medium text-white">
                                                        {{ $ticket->transaction->user->name ?? '-' }}</div>
                                                    <div class="text-xs text-emerald-100/60">
                                                        {{ $ticket->transaction->transaction_code }}</div>
                                                </td>
                                                <td class="py-4 pr-4">
                                                    @if($ticket->transaction->match)
                                                        <div class="font-medium text-white">
                                                            {{ $ticket->transaction->match->home_team }} vs
                                                            {{ $ticket->transaction->match->away_team }}</div>
                                                        <div class="text-xs text-emerald-100/60">
                                                            {{ $ticket->transaction->match->match_date->format('d M Y') }}</div>
                                                    @else
                                                        <div class="font-medium text-white">
                                                            {{ $ticket->ticketCategory->event->name ?? '-' }}</div>
                                                    @endif
                                                </td>
                                                <td class="py-4 pr-4">{{ $ticket->ticketCategory->name ?? '-' }}</td>
                                                <td class="py-4 pr-4">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                                                <td class="py-4 pr-4">
                                                    <span
                                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-200 border border-amber-400/30">Belum
                                                        Scan</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="py-12 text-center text-emerald-100/60 italic">Semua
                                                    tiket sudah tervalidasi</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                @if($totalUnscanned > 10)
                                    <div class="mt-4 text-center text-sm text-emerald-100/60">
                                        Menampilkan 10 dari {{ number_format($totalUnscanned, 0, ',', '.') }} tiket. Export
                                        PDF untuk melihat semua data.
                                    </div>
                                @endif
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