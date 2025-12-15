<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FootTicket | Riwayat Transaksi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative antialiased selection:bg-emerald-500 selection:text-white">
    @php
        $loginUrl = Route::has('login') ? route('login') : url('/login');
        $registerUrl = Route::has('register') ? route('register') : url('/register');
    @endphp

    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-emerald-950 via-slate-950 to-slate-900"></div>
    @include('partials.navbar', ['isUser' => false, 'loginUrl' => $loginUrl, 'registerUrl' => $registerUrl])

    <main class="pt-24 pb-20 px-4 sm:px-6 lg:px-10">
        <section class="relative">
            <div class="max-w-6xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-14 border border-white/10 rounded-3xl shadow-xl shadow-emerald-900/40">
                    <div class="blur-ball blur-ball--emerald -top-20 -left-16 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-12 hidden lg:block"></div>

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 relative z-10">
                        <div class="space-y-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/30 text-emerald-200/90 text-xs font-semibold uppercase tracking-[0.35em]">
                                Riwayat
                            </span>
                            <div>
                                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight">Riwayat Transaksi Anda</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl text-base sm:text-lg">
                                    Pantau status pembayaran, jumlah tiket, dan detail setiap pemesanan yang sudah Anda lakukan di FootTicket.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('matches') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-400 text-emerald-950 font-semibold text-sm shadow-lg shadow-emerald-900/30 hover:bg-emerald-300 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                    Cari Pertandingan
                                </a>
                                <a href="{{ route('matches') }}#how-it-works" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-white/20 text-white font-semibold text-sm hover:bg-white/10 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 18a6 6 0 100-12 6 6 0 000 12z" />
                                    </svg>
                                    Bantuan
                                </a>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-xl border border-white/15 rounded-3xl px-6 py-6 shadow-lg shadow-emerald-900/30 w-full max-w-xs">
                            <p class="text-xs uppercase tracking-[0.4em] text-emerald-100/70 mb-2">Total Pengeluaran</p>
                            <p class="text-4xl font-bold text-white">
                                Rp{{ number_format($summary['totalSpent'] ?? 0, 0, ',', '.') }}
                            </p>
                            <p class="mt-4 text-sm text-emerald-100/70">
                                Dari seluruh transaksi yang berstatus <span class="text-emerald-300 font-semibold">berhasil</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-6xl mx-auto mt-12 space-y-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="glass-card rounded-2xl px-6 py-7 border border-white/15 bg-gradient-to-br from-white/10 to-white/5">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-sm font-semibold text-emerald-100/80 uppercase tracking-[0.25em]">Total Tiket</h2>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-400/30">
                            <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6-4L4.447 5.724A1 1 0 003 6.618v10.764a1 1 0 001.447.894L9 16m0-6l6 4m-6-4v6m6-2v2" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-white leading-tight">
                        {{ $summary['totalTickets'] ?? 0 }}
                        <span class="text-lg font-medium text-emerald-200/70 ml-1">tiket</span>
                    </p>
                    <p class="mt-3 text-sm text-emerald-100/70">Akumulasi dari semua transaksi Anda.</p>
                </div>
                <div class="glass-card rounded-2xl px-6 py-7 border border-white/15 bg-gradient-to-br from-white/10 to-white/5">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-sm font-semibold text-emerald-100/80 uppercase tracking-[0.25em]">Menunggu Pembayaran</h2>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-400/30">
                            <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-4xl font-bold text-white leading-tight">
                        {{ $summary['pendingCount'] ?? 0 }}
                        <span class="text-lg font-medium text-emerald-200/70 ml-1">transaksi</span>
                    </p>
                    <p class="mt-3 text-sm text-emerald-100/70">Segera selesaikan sebelum batas waktu pembayaran.</p>
                </div>
                <div class="glass-card rounded-2xl px-6 py-7 border border-white/15 bg-gradient-to-br from-white/10 to-white/5">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-sm font-semibold text-emerald-100/80 uppercase tracking-[0.25em]">Pembelian Terakhir</h2>
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-cyan-500/15 border border-cyan-400/30">
                            <svg class="w-5 h-5 text-cyan-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                            </svg>
                        </span>
                    </div>
                    <div class="space-y-2 text-emerald-100/80">
                        @if(!empty($summary['lastPurchase']))
                            <p class="text-2xl font-semibold text-white">{{ $summary['lastPurchase']->format('d M Y') }}</p>
                            <p class="text-sm">pukul {{ $summary['lastPurchase']->format('H:i') }} WIB</p>
                        @else
                            <p class="text-lg font-medium text-emerald-100/70">Belum ada pembelian</p>
                        @endif
                        <p class="text-sm text-emerald-100/60">Transaksi sukses terbaru yang berhasil Anda lakukan.</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <header class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-semibold text-white">Detail Riwayat Transaksi</h2>
                        <p class="text-sm text-emerald-100/70">Telusuri status, jadwal pertandingan, dan rincian tiket Anda.</p>
                    </div>
                    <a href="{{ route('matches') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 border border-white/20 text-sm font-semibold text-emerald-50 hover:bg-white/15 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke Pertandingan
                    </a>
                </header>

                @if($transactions->isEmpty())
                    <div class="section-shell ticket-pattern border border-dashed border-emerald-400/40 rounded-3xl px-8 py-12 text-center">
                        <div class="mx-auto w-20 h-20 rounded-full bg-emerald-500/10 border border-emerald-300/40 flex items-center justify-center mb-5">
                            <svg class="w-10 h-10 text-emerald-200/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 1.1-.9 2-2 2H7v3h10v-3h-3a2 2 0 01-2-2V7h2a2 2 0 012 2h2a4 4 0 00-4-4h-2a2 2 0 00-2 2v4z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-white mb-2">Belum ada transaksi</h3>
                        <p class="text-emerald-100/70 max-w-xl mx-auto">
                            Mulai jelajahi pertandingan favorit Anda dan amankan tiket sekarang. Riwayat transaksi akan muncul setelah Anda melakukan pembelian.
                        </p>
                        <a href="{{ route('matches') }}" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-emerald-500 text-emerald-950 font-semibold rounded-xl shadow-lg shadow-emerald-500/30 hover:bg-emerald-400 transition">
                            Jelajahi Pertandingan
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div class="space-y-5">
                        @foreach($transactions as $transaction)
                            @php
                                $match = $transaction->match;
                                $event = $match?->event ?? optional($transaction->tickets->first())->ticketCategory->event;
                                $ticketGroups = $transaction->tickets->groupBy(function ($ticket) {
                                    return $ticket->ticketCategory->name;
                                });
                                $statusStyles = [
                                    'success' => 'bg-emerald-500/15 text-emerald-200 border border-emerald-400/40',
                                    'pending' => 'bg-amber-500/15 text-amber-200 border border-amber-400/40',
                                    'failed' => 'bg-rose-500/15 text-rose-200 border border-rose-400/40',
                                    'cancelled' => 'bg-slate-500/15 text-slate-200 border border-slate-400/40',
                                    'expired' => 'bg-slate-500/15 text-slate-200 border border-slate-400/40',
                                ];
                                $statusLabel = [
                                    'success' => 'Berhasil',
                                    'pending' => 'Menunggu Pembayaran',
                                    'failed' => 'Gagal',
                                    'cancelled' => 'Dibatalkan',
                                    'expired' => 'Kedaluwarsa',
                                ][$transaction->status] ?? ucfirst($transaction->status);
                                $matchDate = $match?->match_date ? \Carbon\Carbon::parse($match->match_date)->format('d M Y') : null;
                                $matchTime = $match?->start_time ? \Carbon\Carbon::parse($match->start_time)->format('H:i') . ' WIB' : null;
                            @endphp

                            <div class="bg-white/5 border border-white/10 rounded-2xl p-6 backdrop-blur-md hover:border-emerald-400/40 transition duration-300">
                                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center shadow-inner shadow-emerald-900/30">
                                            <svg class="w-6 h-6 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a4 4 0 014-4h10a4 4 0 014 4v10a4 4 0 01-4 4H7a4 4 0 01-4-4V7z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h4M10 15h4M8 7h.01M16 7h.01" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="flex flex-wrap items-center gap-3 mb-2">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wide {{ $statusStyles[$transaction->status] ?? 'bg-slate-500/15 text-slate-200 border border-slate-400/40' }}">
                                                    {{ $statusLabel }}
                                                </span>
                                                <span class="text-sm text-emerald-100/60">Kode:
                                                    <span class="font-semibold text-emerald-100">{{ $transaction->transaction_code }}</span>
                                                </span>
                                            </div>
                                            <h3 class="text-lg font-semibold text-white">
                                                @if($match)
                                                    {{ $match->home_team }} vs {{ $match->away_team }}
                                                @elseif($event)
                                                    {{ $event->name }}
                                                @else
                                                    Pertandingan Tanpa Nama
                                                @endif
                                            </h3>
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-emerald-100/70 mt-2">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    <span>{{ $transaction->created_at->format('d M Y, H:i') }} WIB</span>
                                                </div>
                                                @if($matchDate)
                                                    <div class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-3.314 0-6 2.239-6 5s2.686 5 6 5 6-2.239 6-5-2.686-5-6-5zm0 0V4m0 14v2m5.657-3.657l1.414 1.414M6.929 6.929L5.515 5.515m12.728 0l-1.414 1.414M6.929 17.071l-1.414 1.414" />
                                                        </svg>
                                                        <span>{{ $matchDate }} @if($matchTime) • {{ $matchTime }} @endif</span>
                                                    </div>
                                                @endif
                                                @if($event)
                                                    <div class="flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A1 1 0 004 18.618V21h2.382a1 1 0 00.814-.607l.294-.735m.631-1.57l2.219-5.548a1 1 0 00-.553-1.296L5 9.882m4.836 2.548l2.292 2.292a1 1 0 001.414 0l6.707-6.707a1 1 0 000-1.414l-2.121-2.121a1 1 0 00-1.414 0l-6.707 6.707a1 1 0 000 1.414l2.993 2.993" />
                                                        </svg>
                                                        <span>{{ $event->name }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-left lg:text-right">
                                        <p class="text-sm text-emerald-100/70">Total Pembayaran</p>
                                        <p class="text-2xl font-bold text-emerald-300 leading-snug">Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}</p>
                                        <p class="text-sm text-emerald-100/60 mt-1">{{ $transaction->tickets->count() }} tiket</p>
                                    </div>
                                </div>

                                <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-4 space-y-4">
                                    <div class="flex flex-wrap gap-4">
                                        @foreach($ticketGroups as $categoryName => $tickets)
                                            <div class="flex-1 min-w-[180px]">
                                                <p class="text-sm font-semibold text-white">{{ $categoryName }}</p>
                                                <p class="text-sm text-emerald-100/70 mt-1">
                                                    {{ $tickets->count() }} tiket • Rp{{ number_format($tickets->first()->price, 0, ',', '.') }} / tiket
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if($transaction->tickets->isNotEmpty())
                                        <div class="border-t border-white/10 pt-4">
                                            <h4 class="text-sm font-semibold text-emerald-200/80 uppercase tracking-[0.3em] mb-3">Daftar Tiket</h4>
                                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                                                @foreach($transaction->tickets as $ticket)
                                                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-4 flex flex-col gap-3">
                                                        <div>
                                                            <p class="text-xs uppercase tracking-[0.25em] text-emerald-100/60">Kode Tiket</p>
                                                            <p class="text-lg font-semibold text-white">{{ $ticket->ticket_code }}</p>
                                                        </div>
                                                        <div class="text-sm text-emerald-100/70 flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <span>{{ ucfirst($ticket->status) }}</span>
                                                        </div>
                                                        <div class="mt-auto flex flex-wrap items-center gap-2">
                                                            @if($transaction->status === 'success')
                                                                <button
                                                                    type="button"
                                                                    class="view-ticket-qr inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-500/80 text-emerald-950 text-sm font-semibold hover:bg-emerald-400 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 focus:ring-offset-slate-900"
                                                                    data-ticket-code="{{ $ticket->ticket_code }}"
                                                                    data-ticket-category="{{ optional($ticket->ticketCategory)->name }}"
                                                                    data-ticket-status="{{ $ticket->status }}"
                                                                    data-ticket-qr="{{ $ticket->qr_code_inline }}"
                                                                    data-ticket-event="{{ optional($ticket->ticketCategory?->event)->name }}"
                                                                    data-ticket-download="{{ route('user.tickets.qr.download', $ticket) }}"
                                                                >
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h4v4H3V3zm14 0h4v4h-4V3zM3 17h4v4H3v-4zm14 0h4v4h-4v-4zM9 3h2v2H9V3zm4 0h2v2h-2V3zM9 7h2v2H9V7zm4 0h2v2h-2V7zM9 11h2v2H9v-2zm4 0h2v2h-2v-2zM9 15h2v2H9v-2zm4 0h2v2h-2v-2z" />
                                                                    </svg>
                                                                    <span>Lihat QR</span>
                                                                </button>
                                                                <a
                                                                    href="{{ route('user.tickets.qr.download', $ticket) }}"
                                                                    class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-white/10 text-white text-sm font-semibold hover:bg-white/15 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 focus:ring-offset-slate-900"
                                                                >
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                                    </svg>
                                                                    <span>Unduh</span>
                                                                </a>
                                                            @else
                                                                <span class="text-xs text-emerald-100/60">
                                                                    QR Code tersedia setelah pembayaran berhasil.
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @if($transaction->status === 'pending')
                                    <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div class="flex items-center gap-2 text-sm text-amber-200/80">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Pembayaran belum diselesaikan. Klik tombol di bawah untuk melanjutkan atau membatalkan.</span>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            <button 
                                                type="button"
                                                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-500 text-emerald-950 font-semibold text-sm hover:bg-emerald-400 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 focus:ring-offset-slate-900"
                                                data-transaction="{{ $transaction->transaction_code }}"
                                                onclick="window.location.href='{{ route('matches', ['resume' => $transaction->transaction_code]) }}'">
                                                Lanjutkan Pembayaran
                                            </button>
                                            <button 
                                                type="button"
                                                class="cancel-transaction-btn inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-rose-500/80 text-white font-semibold text-sm hover:bg-rose-500 transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 focus:ring-offset-slate-900"
                                                data-transaction-code="{{ $transaction->transaction_code }}"
                                                data-transaction-amount="Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Batalkan
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        @if($transactions->hasPages())
                            <div class="pt-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white/5 border border-white/10 rounded-2xl px-5 py-4">
                                    <div class="text-sm text-emerald-100/70">
                                        Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                                    </div>
                                    <div class="text-center sm:text-right">
                                        {{ $transactions->links() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </main>

    <!-- Ticket QR Modal -->
    <div id="ticket-qr-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-emerald-950/80 backdrop-blur-sm"></div>
        <div class="relative min-h-screen flex items-center justify-center px-4 py-6">
            <div class="bg-white/10 border border-white/15 rounded-3xl shadow-2xl shadow-emerald-900/40 max-w-lg w-full p-8 backdrop-blur-xl">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-100/60 mb-2">QR Code</p>
                        <h3 class="text-2xl font-semibold text-white" id="ticket-qr-title"></h3>
                        <p class="text-sm text-emerald-100/70 mt-2 flex items-center gap-2" id="ticket-qr-meta"></p>
                    </div>
                    <button id="ticket-qr-close" class="text-emerald-100/70 hover:text-white transition p-2 rounded-xl hover:bg-white/10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="bg-white/10 border border-white/10 rounded-2xl p-6 flex items-center justify-center">
                    <img id="ticket-qr-image" src="" alt="QR Code" class="w-64 h-64 object-contain hidden">
                    <div id="ticket-qr-placeholder" class="text-emerald-100/70 text-sm text-center leading-relaxed">
                        QR Code belum tersedia. Silakan coba lagi setelah pembayaran berhasil.
                    </div>
                </div>
                <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <a id="ticket-qr-download" href="#" download class="hidden inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 text-emerald-950 font-semibold text-sm hover:bg-emerald-400 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                        </svg>
                        <span>Unduh QR</span>
                    </a>
                    <p class="text-xs text-emerald-100/60 sm:text-right">
                        Tunjukkan QR code ini saat proses check-in di venue.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('ticket-qr-modal');
            const modalImage = document.getElementById('ticket-qr-image');
            const modalTitle = document.getElementById('ticket-qr-title');
            const modalMeta = document.getElementById('ticket-qr-meta');
            const modalDownload = document.getElementById('ticket-qr-download');
            const closeBtn = document.getElementById('ticket-qr-close');
            const placeholder = document.getElementById('ticket-qr-placeholder');

            function openQrModal({ code, category, status, qr, eventName, downloadUrl }) {
                modalTitle.textContent = code;
                modalMeta.innerHTML = `
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white/10 border border-white/10 text-xs font-medium">
                        ${category ?? 'Kategori tidak diketahui'}
                    </span>
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white/10 border border-white/10 text-xs font-medium capitalize">
                        Status: ${status}
                    </span>
                    ${eventName ? `<span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white/10 border border-white/10 text-xs font-medium">${eventName}</span>` : ''}
                `;

                if (qr) {
                    modalImage.src = qr;
                    modalImage.alt = `QR Code ${code}`;
                    modalImage.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    if (downloadUrl) {
                        modalDownload.href = downloadUrl;
                        modalDownload.setAttribute('download', `${code}.svg`);
                        modalDownload.classList.remove('hidden');
                    } else {
                        modalDownload.classList.add('hidden');
                    }
                } else {
                    modalImage.src = '';
                    modalImage.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                    modalDownload.classList.add('hidden');
                }

                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeQrModal() {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.view-ticket-qr').forEach(button => {
                button.addEventListener('click', () => {
                    openQrModal({
                        code: button.dataset.ticketCode,
                        category: button.dataset.ticketCategory,
                        status: button.dataset.ticketStatus,
                        qr: button.dataset.ticketQr,
                        eventName: button.dataset.ticketEvent,
                        downloadUrl: button.dataset.ticketDownload,
                    });
                });
            });

            closeBtn.addEventListener('click', closeQrModal);
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeQrModal();
                }
            });

            // Cancel transaction functionality
            const cancelButtons = document.querySelectorAll('.cancel-transaction-btn');
            cancelButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const transactionCode = this.dataset.transactionCode;
                    const transactionAmount = this.dataset.transactionAmount;
                    
                    // Show confirmation dialog
                    if (confirm(`Apakah Anda yakin ingin membatalkan transaksi ${transactionCode}?\n\nTotal: ${transactionAmount}\n\nTransaksi yang dibatalkan tidak dapat dikembalikan.`)) {
                        // Disable button and show loading state
                        this.disabled = true;
                        const originalText = this.innerHTML;
                        this.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Membatalkan...';
                        
                        // Get CSRF token
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        
                        // Call cancel endpoint
                        fetch(`/api/bookings/${transactionCode}/cancel`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            credentials: 'same-origin',
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                // Show success message and reload page
                                alert('Transaksi berhasil dibatalkan.');
                                window.location.reload();
                            } else {
                                // Show error message
                                alert('Gagal membatalkan transaksi: ' + (data.message || 'Terjadi kesalahan'));
                                this.disabled = false;
                                this.innerHTML = originalText;
                            }
                        })
                        .catch(error => {
                            console.error('Error membatalkan transaksi:', error);
                            alert('Terjadi kesalahan saat membatalkan transaksi. Silakan coba lagi.');
                            this.disabled = false;
                            this.innerHTML = originalText;
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>

