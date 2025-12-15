<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FootTicket | Scan Tiket</title>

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
                            <a href="{{ route('petugas.scan') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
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
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Scan Tiket</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Scan QR Code tiket pengunjung untuk validasi kehadiran. Pastikan kamera mengarah ke QR Code tiket.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <button id="toggle-flash" class="inline-flex items-center gap-2 bg-white/10 text-white px-5 py-2.5 rounded-lg font-semibold text-sm border border-white/20 hover:bg-white/15 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    Flash
                                </button>
                                <button id="manual-entry" class="inline-flex items-center gap-2 bg-emerald-500/25 text-emerald-50 px-5 py-2.5 rounded-lg font-semibold text-sm border border-emerald-400/30 hover:bg-emerald-500/35 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Masukkan ID Manual
                                </button>
                            </div>
                        </div>

                        <!-- Scanner Area -->
                        <div class="glass-card rounded-3xl p-8 mb-8">
                            <div class="flex flex-col items-center">
                                <div class="relative w-full max-w-md aspect-square bg-black/20 rounded-2xl overflow-hidden border-4 border-dashed border-emerald-400/50 flex items-center justify-center mb-8">
                                    <div id="scanner-placeholder" class="text-center p-6">
                                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-500/20 border-2 border-emerald-400/40 mb-4">
                                            <svg class="w-8 h-8 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 001 1h2a1 1 0 011 1v2a1 1 0 01-1 1H9a1 1 0 01-1-1v-2a1 1 0 00-1-1H5z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-semibold text-white mb-2">Arahkan Kamera ke QR Code</h3>
                                        <p class="text-emerald-100/70">Posisikan QR Code tiket di dalam kotak pemindai</p>
                                    </div>
                                    
                                    <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-emerald-500/10 to-teal-500/10">
                                        <button
                                            id="open-scanner"
                                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-500 text-emerald-950 font-semibold text-sm transition hover:bg-emerald-400 shadow-lg shadow-emerald-900/40"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7V5a1 1 0 011-1h2M4 17v2a1 1 0 001 1h2M18 4h2a1 1 0 011 1v2M18 20h2a1 1 0 001-1v-2M8 12a4 4 0 118 0 4 4 0 01-8 0z" />
                                            </svg>
                                            <span>Scan QR</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <p class="text-emerald-100/70 text-center max-w-md">
                                    Pastikan kamera tidak terhalang dan QR Code berada dalam jarak yang tepat untuk pemindaian yang optimal.
                                </p>
                            </div>
                        </div>

                        <!-- Recent Scans -->
                        <div class="glass-card rounded-3xl p-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                        Hasil Pemindaian Terbaru
                                    </h2>
                                    <p class="text-sm text-emerald-100/70">Tiket yang baru saja discan</p>
                                </div>
                            </div>
                            
                            <div class="overflow-hidden border border-white/10 rounded-2xl">
                                <table class="min-w-full text-left text-sm text-emerald-100/80">
                                    <thead class="bg-white/5">
                                        <tr class="text-emerald-100/60 uppercase text-xs">
                                            <th class="py-3 px-4">ID Tiket</th>
                                            <th class="py-3 px-4">Pemilik</th>
                                            <th class="py-3 px-4">Event / Pertandingan</th>
                                            <th class="py-3 px-4">Waktu Scan</th>
                                            <th class="py-3 px-4">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/10" id="scan-results"></tbody>
                                </table>
                                <div id="no-scan-data" class="py-6 text-center text-emerald-100/60 text-sm">
                                    Belum ada tiket yang discan. Mulai dengan menekan tombol <span class="text-emerald-300 font-semibold">Scan QR</span>.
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }

            const scanResultsBody = document.getElementById('scan-results');
            const noScanData = document.getElementById('no-scan-data');

            function prependScanResultRow(data, isSuccess = true) {
                if (noScanData) {
                    noScanData.classList.add('hidden');
                }

                const row = document.createElement('tr');
                row.className = 'hover:bg-white/5 transition';
                row.innerHTML = `
                    <td class="py-3 px-4 font-mono text-xs text-emerald-100">${data.ticket_code ?? '-'}</td>
                    <td class="py-3 px-4">
                        <div class="font-medium text-white">${data.ticket_owner ?? '-'}</div>
                        ${data.ticket_owner_email ? `<div class="text-xs text-emerald-100/60">${data.ticket_owner_email}</div>` : ''}
                    </td>
                    <td class="py-3 px-4">
                        <div class="font-medium text-white">${data.event ?? '-'}</div>
                        ${data.match ? `<div class="text-xs text-emerald-100/60">${data.match}</div>` : ''}
                    </td>
                    <td class="py-3 px-4">${new Date().toLocaleTimeString('id-ID')}</td>
                    <td class="py-3 px-4">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold ${
                            isSuccess ? 'bg-emerald-500/15 text-emerald-200 border border-emerald-400/30' : 'bg-rose-500/15 text-rose-200 border border-rose-400/30'
                        }">${isSuccess ? 'Valid' : 'Invalid'}</span>
                    </td>
                `;
                scanResultsBody.prepend(row);
            }

            const openScannerBtn = document.getElementById('open-scanner');
            if (openScannerBtn) {
                openScannerBtn.addEventListener('click', () => {
                    Swal.fire({
                        title: 'Scan QR Tiket',
                        html: `
                            <p class="text-sm text-emerald-100/80 mb-4">
                                Tempelkan QR code tiket di dalam kamera pemindai. Anda juga dapat memasukkan kode tiket secara manual.
                            </p>
                            <div class="flex flex-col gap-3">
                                <input id="swal-ticket-code" type="text" placeholder="Contoh: TKT-41-151-AF6F1051" class="swal2-input" style="margin:0;">
                                <button id="swal-submit-scan" class="swal2-confirm swal2-styled" style="background: rgb(16 185 129);">
                                    Validasi
                                </button>
                            </div>
                        `,
                        showConfirmButton: false,
                        showCancelButton: true,
                        cancelButtonText: 'Tutup',
                        customClass: {
                            popup: 'bg-emerald-950/90 backdrop-blur-xl border border-emerald-400/20 text-white rounded-3xl'
                        },
                        didOpen: () => {
                            const submitBtn = document.getElementById('swal-submit-scan');
                            const input = document.getElementById('swal-ticket-code');
                            submitBtn.addEventListener('click', () => {
                                const code = input.value.trim();
                                if (!code) {
                                    Swal.showValidationMessage('Masukkan kode tiket terlebih dahulu.');
                                    return;
                                }
                                validateTicket(code);
                            });
                        }
                    });
                });
            }

            function validateTicket(code) {
                fetch('{{ route('petugas.scan.validate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ ticket_code: code })
                })
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok || data.status !== 'success') {
                        throw data;
                    }
                    prependScanResultRow({
                        ticket_code: data.ticket_code ?? code,
                        ticket_owner: data.ticket_owner,
                        event: data.event,
                        match: data.match,
                    }, true);
                    Swal.fire({
                        icon: 'success',
                        title: 'Tiket Valid',
                        html: `
                            <div class="space-y-2 text-left">
                                <div><span class="text-emerald-100/70 text-xs uppercase tracking-[0.25em]">Pemilik</span><div class="text-white font-semibold">${data.ticket_owner}</div></div>
                                <div><span class="text-emerald-100/70 text-xs uppercase tracking-[0.25em]">Event</span><div class="text-white font-semibold">${data.event}</div></div>
                                <div><span class="text-emerald-100/70 text-xs uppercase tracking-[0.25em]">Pertandingan</span><div class="text-white font-semibold">${data.match}</div></div>
                                <div><span class="text-emerald-100/70 text-xs uppercase tracking-[0.25em]">Gate</span><div class="text-white font-semibold">${data.gate}</div></div>
                            </div>
                        `,
                        confirmButtonText: 'Selesai',
                        customClass: {
                            popup: 'bg-emerald-950/90 backdrop-blur-xl border border-emerald-400/20 text-white rounded-3xl'
                        }
                    });
                })
                .catch(err => {
                    prependScanResultRow({
                        ticket_code: code,
                    }, false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: err.message ?? 'Tiket tidak valid atau belum dibayar.',
                        customClass: {
                            popup: 'bg-emerald-950/90 backdrop-blur-xl border border-emerald-400/20 text-white rounded-3xl'
                        }
                    });
                });
            }

            // Manual entry modal remains as secondary fallback
        const manualEntryBtn = document.getElementById('manual-entry');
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

            function closeManualModal() {
                manualEntryModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            [closeModal, cancelEntry, modalBackdrop].forEach(el => {
                if (el) {
                    el.addEventListener('click', closeManualModal);
                }
            });

        const manualEntryForm = document.getElementById('manual-entry-form');
        if (manualEntryForm) {
            manualEntryForm.addEventListener('submit', function(e) {
                e.preventDefault();
                    const ticketId = document.getElementById('ticket-id').value.trim();
                    if (!ticketId) {
                        return;
                    }
                    closeManualModal();
                    validateTicket(ticketId);
                manualEntryForm.reset();
            });
        }

        const toggleFlash = document.getElementById('toggle-flash');
        if (toggleFlash) {
            toggleFlash.addEventListener('click', function() {
                    Swal.fire({
                        icon: 'info',
                        title: 'Fitur Flash',
                        text: 'Lampu kamera akan diaktifkan secara otomatis jika perangkat mendukung ketika proses pemindaian dimulai.',
                        confirmButtonText: 'Mengerti',
                        customClass: {
                            popup: 'bg-emerald-950/90 backdrop-blur-xl border border-emerald-400/20 text-white rounded-3xl'
                        }
                    });
                });
            }
        });
    </script>
</body>
</html>