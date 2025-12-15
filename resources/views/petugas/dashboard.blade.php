<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Petugas Dashboard</title>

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
                            <a href="{{ route('petugas.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"></path></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('petugas.scan') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1h2a1 1 0 011 1v2a1 1 0 01-1 1H9a1 1 0 01-1-1v-2a1 1 0 00-1-1H5z"></path></svg>
                                Scan Tiket
                            </a>
                            <a href="{{ route('petugas.tickets') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Dashboard Petugas</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Kelola validasi tiket dan pantau kehadiran pengunjung. Scan tiket QR Code atau masukkan ID tiket secara manual.
                                </p>
                            </div>
                        </div>

                        <!-- Quick Summary Cards -->
                        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mb-12">
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Total Tiket Terjual</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalTicketsSold, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Dalam 30 hari terakhir</p>
                            </div>
                            <div class="glass-card rounded-2xl p-7 space-y-4">
                                <p class="text-emerald-100/80 text-sm mb-3">Tiket Tervalidasi</p>
                                <div class="flex items-end gap-3">
                                    <span class="text-3xl font-semibold text-white">{{ number_format($totalValidated, 0, ',', '.') }}</span>
                                    <span class="text-xs text-emerald-200 bg-emerald-500/20 border border-emerald-400/30 px-2 py-0.5 rounded-full">{{ $validationRate }}%</span>
                                </div>
                                <p class="text-xs text-emerald-100/60 mt-2">Dari total tiket terjual</p>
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

                        <!-- Quick Actions -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Validasi Tiket</h2>
                                        <p class="text-sm text-emerald-100/70">Scan QR Code atau masukkan ID tiket</p>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <button id="scan-qr-btn" class="flex-1 bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-400/30 text-white py-4 rounded-xl font-semibold transition flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1h2a1 1 0 011 1v2a1 1 0 01-1 1H9a1 1 0 01-1-1v-2a1 1 0 00-1-1H5z"></path></svg>
                                        Scan QR Code
                                    </button>
                                    <button id="manual-entry-btn" class="flex-1 bg-white/10 hover:bg-white/15 border border-white/20 text-white py-4 rounded-xl font-semibold transition flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Masukkan ID Manual
                                    </button>
                                </div>
                            </div>

                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <h2 class="text-xl font-semibold text-white">Event Terdekat</h2>
                                        <p class="text-sm text-emerald-100/70">Jadwal validasi tiket hari ini</p>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    @forelse ($upcomingEvents as $event)
                                        <div class="flex items-center justify-between p-4 rounded-xl bg-white/5 border border-white/10">
                                            <div>
                                                <h3 class="font-semibold text-white">{{ $event['match'] }}</h3>
                                                <p class="text-xs text-emerald-100/70">{{ $event['venue'] }} • {{ $event['time'] }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm text-emerald-200">{{ number_format($event['total_tickets'], 0, ',', '.') }} tiket</p>
                                                <p class="text-xs text-emerald-100/60">{{ $event['validation_percentage'] }}% tervalidasi</p>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-emerald-100/60 text-sm text-center py-4">Tidak ada event terdekat</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="glass-card rounded-3xl p-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white">Aktivitas Terbaru</h2>
                                    <p class="text-sm text-emerald-100/70">Validasi tiket terakhir</p>
                                </div>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm text-emerald-100/80">
                                    <thead>
                                        <tr class="text-emerald-100/60 uppercase text-xs border-b border-white/10">
                                            <th class="py-3 pr-4">ID Tiket</th>
                                            <th class="py-3 pr-4">Event</th>
                                            <th class="py-3 pr-4">Waktu Validasi</th>
                                            <th class="py-3 pr-4">Status</th>
                                            <th class="py-3 pr-4">Petugas</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10">
                                        @forelse ($recentValidations as $validation)
                                            <tr class="hover:bg-white/5 transition">
                                                <td class="py-4 pr-4 font-mono text-xs">{{ $validation['ticket_code'] }}</td>
                                                <td class="py-4 pr-4">
                                                    <div class="font-medium text-white">{{ $validation['match'] }}</div>
                                                    <div class="text-xs text-emerald-100/60">{{ $validation['category'] }}</div>
                                                </td>
                                                <td class="py-4 pr-4">{{ $validation['scanned_at'] }}</td>
                                                <td class="py-4 pr-4">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $validation['status'] === 'Valid' ? 'bg-emerald-500/15 text-emerald-200 border border-emerald-400/30' : 'bg-rose-500/15 text-rose-200 border border-rose-400/30' }}">{{ $validation['status'] }}</span>
                                                </td>
                                                <td class="py-4 pr-4">{{ $validation['scanner'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="py-4 text-center text-emerald-100/60">Tidak ada aktivitas validasi terbaru</td>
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

        <footer class="px-6 sm:px-10 pb-8 text-center text-xs text-emerald-100/60">
            &copy; {{ date('Y') }} FootTicket. Hak cipta dilindungi.
        </footer>
    </div>

    <!-- Manual Entry Modal -->
    <div id="manual-entry-modal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-emerald-950/80 backdrop-blur-sm" id="modal-backdrop"></div>
            <div class="inline-block w-full max-w-md p-0 my-8 text-left align-middle transition-all transform bg-transparent shadow-xl rounded-3xl">
                <div class="glass-card rounded-3xl p-8 border border-white/20">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-white">Masukkan ID Tiket</h3>
                        <button id="close-modal" class="text-emerald-100/70 hover:text-white transition p-2 rounded-lg hover:bg-white/10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form id="manual-entry-form">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-emerald-100/80 text-sm font-medium mb-2">ID Tiket</label>
                                <input type="text" id="ticket-id" name="ticket_id" placeholder="Contoh: FT-2024-001245" class="w-full rounded-xl bg-white/10 border border-white/20 text-white placeholder:text-emerald-100/50 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:border-transparent" required>
                            </div>
                            <div class="flex gap-3 pt-4">
                                <button type="button" id="cancel-entry" class="flex-1 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/20 hover:bg-white/15 transition font-semibold">
                                    Batal
                                </button>
                                <button type="submit" class="flex-1 px-4 py-3 rounded-xl bg-emerald-400/90 text-emerald-950 hover:bg-emerald-300 transition font-semibold">
                                    Validasi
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

        // Manual entry modal
        const manualEntryBtn = document.getElementById('manual-entry-btn');
        const closeModal = document.getElementById('close-modal');
        const cancelEntry = document.getElementById('cancel-entry');
        const modalBackdrop = document.getElementById('modal-backdrop');
        const manualEntryModal = document.getElementById('manual-entry-modal');

        if (manualEntryBtn) {
            manualEntryBtn.addEventListener('click', function() {
                manualEntryModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            });
        }

        if (closeModal) {
            closeModal.addEventListener('click', function() {
                manualEntryModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            });
        }

        if (cancelEntry) {
            cancelEntry.addEventListener('click', function() {
                manualEntryModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            });
        }

        if (modalBackdrop) {
            modalBackdrop.addEventListener('click', function() {
                manualEntryModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            });
        }

        // Manual entry form submission
        const manualEntryForm = document.getElementById('manual-entry-form');
        if (manualEntryForm) {
            manualEntryForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const ticketId = document.getElementById('ticket-id').value;
                
                // In a real app, this would validate the ticket with the backend
                alert(`Memvalidasi tiket dengan ID: ${ticketId}`);
                
                // Close modal and reset form
                manualEntryModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
                manualEntryForm.reset();
            });
        }

        // Scan QR button (placeholder for now)
        const scanQrBtn = document.getElementById('scan-qr-btn');
        if (scanQrBtn) {
            scanQrBtn.addEventListener('click', function() {
                alert('Fitur scan QR akan membuka kamera untuk memindai kode QR tiket.');
            });
        }
    </script>
</body>
</html>