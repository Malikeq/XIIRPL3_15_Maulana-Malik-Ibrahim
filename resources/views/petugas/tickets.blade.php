<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Daftar Tiket</title>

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

        <aside id="petugas-sidebar" class="fixed top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 bg-white/5 backdrop-blur-2xl border-r border-white/10">
            <div class="h-full flex flex-col justify-between py-8 px-6">
                <div class="space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-100/60 mb-3">Navigasi</p>
                        <nav class="space-y-2 text-sm font-medium text-emerald-100/80">
                            <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"></path></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('petugas.scan') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1h2a1 1 0 011 1v2a1 1 0 01-1 1H9a1 1 0 01-1-1v-2a1 1 0 00-1-1H5z"></path></svg>
                                Scan Tiket
                            </a>
                            <a href="{{ route('petugas.tickets') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                Daftar Tiket
                            </a>
                            <a href="{{ route('petugas.reports') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                Laporan
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </aside>

        <main id="petugas-content" class="flex-1 px-4 sm:px-6 lg:px-10 py-12 mt-24 transition-all duration-300 md:ml-64 md:mt-16">
            <div class="max-w-7xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-12 shadow-2xl">
                    <div class="blur-ball blur-ball--emerald -top-16 -left-16 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-16 hidden md:block"></div>

                    <div class="hero-content relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Daftar Tiket</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Kelola dan pantau semua tiket yang telah terjual dan divalidasi. Cari berdasarkan ID tiket, event, atau kategori.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <form method="GET" action="{{ route('petugas.tickets') }}" class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tiket..." class="bg-white/10 border border-white/20 text-white rounded-lg pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent w-64" onkeypress="if(event.key === 'Enter') this.form.submit()">
                                    <svg class="w-5 h-5 text-emerald-100/60 absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    @if(request('status'))
                                        <input type="hidden" name="status" value="{{ request('status') }}">
                                    @endif
                                </form>
                                <div class="flex gap-2">
                                    <a href="{{ route('petugas.tickets', ['status' => 'validated']) }}" class="inline-flex items-center gap-2 {{ request('status') === 'validated' ? 'bg-emerald-500/25 text-emerald-50' : 'bg-white/10 text-white' }} px-5 py-2.5 rounded-lg font-semibold text-sm border {{ request('status') === 'validated' ? 'border-emerald-400/30' : 'border-white/20' }} hover:bg-emerald-500/35 transition">
                                        Valid
                                    </a>
                                    <a href="{{ route('petugas.tickets', ['status' => 'pending']) }}" class="inline-flex items-center gap-2 {{ request('status') === 'pending' ? 'bg-amber-500/25 text-amber-50' : 'bg-white/10 text-white' }} px-5 py-2.5 rounded-lg font-semibold text-sm border {{ request('status') === 'pending' ? 'border-amber-400/30' : 'border-white/20' }} hover:bg-amber-500/35 transition">
                                        Pending
                                    </a>
                                    <a href="{{ route('petugas.tickets', ['status' => 'invalid']) }}" class="inline-flex items-center gap-2 {{ request('status') === 'invalid' ? 'bg-rose-500/25 text-rose-50' : 'bg-white/10 text-white' }} px-5 py-2.5 rounded-lg font-semibold text-sm border {{ request('status') === 'invalid' ? 'border-rose-400/30' : 'border-white/20' }} hover:bg-rose-500/35 transition">
                                        Invalid
                                    </a>
                                    @if(request('status') || request('search'))
                                        <a href="{{ route('petugas.tickets') }}" class="inline-flex items-center gap-2 bg-white/10 text-white px-5 py-2.5 rounded-lg font-semibold text-sm border border-white/20 hover:bg-white/15 transition">
                                            Reset
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Ticket Statistics -->
                        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-4 mb-12">
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Total Tiket Terjual</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalTicketsSold, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Semua event</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Tiket Tervalidasi</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalValidated, 0, ',', '.') }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $validationRate }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Dari total tiket</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Tiket Pending</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalPending, 0, ',', '.') }}</span>
                                    <span class="text-xs text-amber-200 bg-amber-500/20 border border-amber-300/40 px-2 py-0.5 rounded-full">{{ $pendingRate }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Belum divalidasi</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Tiket Invalid</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalInvalid, 0, ',', '.') }}</span>
                                    <span class="text-xs text-rose-200 bg-rose-500/20 border border-rose-300/40 px-2 py-0.5 rounded-full">{{ $invalidRate }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Tiket duplikat/gagal</p>
                            </div>
                        </div>

                        <!-- Tickets Table -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                        Daftar Tiket
                                    </h2>
                                    <p class="text-sm text-emerald-100/70">Semua tiket yang telah terjual</p>
                                </div>
                                <div class="text-sm text-emerald-100/70">
                                    Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ number_format($tickets->total(), 0, ',', '.') }} tiket
                                </div>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm text-emerald-100/80">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-3 pr-4">ID Tiket</th>
                                            <th class="py-3 pr-4">Pemilik</th>
                                            <th class="py-3 pr-4">Event</th>
                                            <th class="py-3 pr-4">Kategori</th>
                                            <th class="py-3 pr-4">Tanggal Pembelian</th>
                                            <th class="py-3 pr-4">Status Validasi</th>
                                            <th class="py-3 pr-4">Petugas</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse ($tickets as $ticket)
                                            <tr class="hover:bg-white/5 transition">
                                                <td class="py-4 pr-4 font-mono text-xs">{{ $ticket['ticket_code'] }}</td>
                                                <td class="py-4 pr-4">
                                                    <div class="font-medium text-white">{{ $ticket['user_name'] }}</div>
                                                    <div class="text-xs text-emerald-100/60">{{ $ticket['user_email'] }}</div>
                                                </td>
                                                <td class="py-4 pr-4">
                                                    <div class="font-medium text-white">{{ $ticket['match'] }}</div>
                                                    <div class="text-xs text-emerald-100/60">{{ $ticket['venue'] }}</div>
                                                </td>
                                                <td class="py-4 pr-4">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border {{ $ticket['category_class'] }}">{{ $ticket['category'] }}</span>
                                                </td>
                                                <td class="py-4 pr-4">{{ $ticket['purchase_date'] }} • {{ $ticket['purchase_time'] }}</td>
                                                <td class="py-4 pr-4">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border {{ $ticket['status_class'] }}">{{ $ticket['status'] }}</span>
                                                </td>
                                                <td class="py-4 pr-4">{{ $ticket['scanner'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="py-4 text-center text-emerald-100/60">Tidak ada tiket ditemukan</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <div class="flex items-center justify-between mt-8">
                                <div class="text-sm text-emerald-100/70">
                                    Menampilkan {{ $tickets->firstItem() ?? 0 }}-{{ $tickets->lastItem() ?? 0 }} dari {{ number_format($tickets->total(), 0, ',', '.') }} tiket
                                </div>
                                <div class="flex items-center gap-2">
                                    @if ($tickets->onFirstPage())
                                        <span class="px-3 py-1.5 rounded-lg bg-white/5 text-white/50 border border-white/10 cursor-not-allowed text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                        </span>
                                    @else
                                        <a href="{{ $tickets->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-white/10 text-white border border-white/20 hover:bg-white/15 transition text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                        </a>
                                    @endif
                                    
                                    @foreach ($tickets->getUrlRange(1, min(5, $tickets->lastPage())) as $page)
                                        @if ($page == $tickets->currentPage())
                                            <span class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-white border border-emerald-400/30 transition text-sm">{{ $page }}</span>
                                        @else
                                            <a href="{{ $tickets->url($page) }}" class="px-3 py-1.5 rounded-lg bg-white/10 text-white border border-white/20 hover:bg-white/15 transition text-sm">{{ $page }}</a>
                                        @endif
                                    @endforeach
                                    
                                    @if ($tickets->hasMorePages())
                                        <span class="px-3 py-1.5 rounded-lg bg-white/10 text-white border border-white/20 text-sm">...</span>
                                    @endif
                                    
                                    @if ($tickets->hasMorePages())
                                        <a href="{{ $tickets->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-white/10 text-white border border-white/20 hover:bg-white/15 transition text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    @else
                                        <span class="px-3 py-1.5 rounded-lg bg-white/5 text-white/50 border border-white/10 cursor-not-allowed text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Validation Summary by Event -->
                        <div class="glass-card rounded-3xl p-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white">Ringkasan Validasi per Event</h2>
                                    <p class="text-sm text-emerald-100/70">Statistik validasi tiket berdasarkan event</p>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @forelse ($eventSummaries as $summary)
                                    <div class="p-5 rounded-2xl bg-white/5 border border-white/10">
                                        <div class="flex justify-between items-start mb-4">
                                            <div>
                                                <h3 class="font-semibold text-white">{{ $summary['match'] }}</h3>
                                                <p class="text-sm text-emerald-100/70">{{ $summary['venue'] }} • {{ $summary['date'] }}</p>
                                            </div>
                                            <span class="text-xs font-semibold text-emerald-200 bg-emerald-500/15 border border-emerald-400/30 px-2 py-1 rounded-full">{{ $summary['validation_percentage'] }}% Valid</span>
                                        </div>
                                        <div class="space-y-3">
                                            <div>
                                                <div class="flex justify-between text-sm mb-1">
                                                    <span class="text-emerald-100/80">Tiket Terjual</span>
                                                    <span class="text-white font-medium">{{ number_format($summary['total_tickets'], 0, ',', '.') }}</span>
                                                </div>
                                                <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                                                    <div class="h-full bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600 w-full"></div>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="flex justify-between text-sm mb-1">
                                                    <span class="text-emerald-100/80">Tiket Tervalidasi</span>
                                                    <span class="text-white font-medium">{{ number_format($summary['validated_tickets'], 0, ',', '.') }} ({{ $summary['validation_percentage'] }}%)</span>
                                                </div>
                                                <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                                                    <div class="h-full bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600" style="width: {{ $summary['validation_percentage'] }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-span-2 text-center py-8 text-emerald-100/60">
                                        <p>Tidak ada data ringkasan event</p>
                                    </div>
                                @endforelse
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