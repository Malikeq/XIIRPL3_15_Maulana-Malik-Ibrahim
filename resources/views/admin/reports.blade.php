<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FootTicket | Reports</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .preview-badge {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.05) 100%);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .search-result-item:hover {
            background: rgba(16, 185, 129, 0.15);
        }
    </style>
</head>

<body class="antialiased selection:bg-emerald-500 selection:text-white">
    @php
        $loginUrl = Route::has('login') ? route('login') : url('/login');
        $registerUrl = Route::has('register') ? route('register') : url('/register');
    @endphp

    <div class="min-h-screen flex flex-col">
        @include('partials.navbar', ['isAdmin' => true])

        <aside id="admin-sidebar"
            class="fixed top-16 left-0 z-40 h-[calc(100vh-4rem)] w-64 bg-white/5 backdrop-blur-2xl border-r border-white/10">
            <div class="h-full flex flex-col justify-between py-8 px-6">
                <div class="space-y-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-emerald-100/60 mb-3">Navigasi</p>
                        <nav class="space-y-2 text-sm font-medium text-emerald-100/80">
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6">
                                    </path>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('admin.event') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                Event Management
                            </a>
                            <a href="{{ route('admin.users') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-emerald-500/15 border border-transparent hover:border-emerald-400/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                User Management
                            </a>
                            <a href="{{ route('admin.reports') }}"
                                class="flex items-center gap-3 px-3 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/20 text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                                Reports
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </aside>

        <main id="admin-content"
            class="flex-1 px-4 sm:px-6 lg:px-10 py-12 mt-24 transition-all duration-300 md:ml-64 md:mt-16">
            <div class="max-w-7xl mx-auto">
                <div class="hero-gradient hero-section ticket-pattern px-6 sm:px-10 py-10 lg:py-12 shadow-2xl">
                    <div class="blur-ball blur-ball--emerald -top-16 -left-16 hidden lg:block"></div>
                    <div class="blur-ball blur-ball--cyan bottom-0 -right-16 hidden md:block"></div>

                    <div class="hero-content relative z-10">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-bold text-white">Sales Reports</h1>
                                <p class="mt-3 text-emerald-100/80 max-w-2xl">
                                    Generate detailed sales reports for specific matches or events. Search and export
                                    reports as PDF for analysis and record keeping.
                                </p>
                            </div>
                        </div>

                        <!-- Report Selection Cards -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                            <!-- Match Sales Report Card -->
                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-start justify-between mb-6">
                                    <div>
                                        <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                                            <div
                                                class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-cyan-500/20 border border-emerald-400/30 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            Match Report
                                        </h2>
                                        <p class="text-sm text-emerald-100/70 mt-2">Search and generate sales report for
                                            a specific match</p>
                                    </div>
                                </div>

                                <!-- Match Search -->
                                <div class="space-y-4">
                                    <div class="relative">
                                        <label for="match-search"
                                            class="block text-sm font-semibold text-emerald-100/90 mb-2">
                                            Search Match
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="match-search" placeholder="Type to search matches..."
                                                autocomplete="off"
                                                class="w-full px-4 py-3 pr-10 bg-white/10 border border-white/20 rounded-xl text-white placeholder-emerald-100/40 focus:outline-none focus:ring-2 focus:ring-emerald-400/50 focus:border-emerald-400/50 transition">
                                            <svg class="w-5 h-5 absolute right-3 top-1/2 -translate-y-1/2 text-emerald-400/60 pointer-events-none"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>

                                        <!-- Dropdown Results -->
                                        <div id="match-results"
                                            class="hidden absolute z-50 w-full mt-2 bg-slate-800 border border-emerald-400/30 rounded-xl shadow-2xl max-h-64 overflow-y-auto">
                                            @foreach($matches as $match)
                                                <div class="search-result-item match-option px-4 py-3 hover:bg-emerald-500/20 cursor-pointer border-b border-white/5 transition"
                                                    data-id="{{ $match->id }}" data-home="{{ $match->home_team }}"
                                                    data-away="{{ $match->away_team }}"
                                                    data-venue="{{ $match->venue ?? $match->event->location }}"
                                                    data-date="{{ $match->match_date->format('d M Y') }}"
                                                    data-event="{{ $match->event->name }}"
                                                    data-search="{{ strtolower($match->home_team . ' ' . $match->away_team . ' ' . $match->event->name . ' ' . $match->match_date->format('d M Y')) }}">
                                                    <div class="flex justify-between items-center">
                                                        <div>
                                                            <div class="text-white font-semibold">{{ $match->home_team }} vs
                                                                {{ $match->away_team }}</div>
                                                            <div class="text-emerald-300/70 text-xs mt-1">
                                                                {{ $match->event->name }} •
                                                                {{ $match->match_date->format('d M Y') }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <input type="hidden" id="match-id" value="">
                                    </div>

                                    <!-- Match Preview -->
                                    <div id="match-preview" class="hidden">
                                        <div class="preview-badge rounded-xl p-5 space-y-3">
                                            <div class="flex items-center justify-between">
                                                <span
                                                    class="text-xs font-semibold text-emerald-300 uppercase tracking-wider">Selected
                                                    Match</span>
                                                <span
                                                    class="px-2 py-1 bg-emerald-500/20 border border-emerald-400/30 rounded-full text-xs font-bold text-emerald-300"
                                                    id="match-date-badge"></span>
                                            </div>
                                            <h3 class="text-xl font-bold text-white" id="match-teams"></h3>
                                            <div class="flex flex-wrap gap-3 text-sm text-emerald-100/80">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-emerald-400" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                    </svg>
                                                    <span id="match-venue"></span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-emerald-400" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                        </path>
                                                    </svg>
                                                    <span id="match-event"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Export Button -->
                                    <button id="export-match-btn" disabled
                                        class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500/20 to-cyan-500/20 text-emerald-100/50 px-6 py-4 rounded-xl font-bold text-sm border border-emerald-400/20 transition-all duration-300 disabled:cursor-not-allowed">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10">
                                            </path>
                                        </svg>
                                        Export Match Report (PDF)
                                    </button>
                                </div>
                            </div>

                            <!-- Event Sales Report Card -->
                            <div class="glass-card rounded-3xl p-8">
                                <div class="flex items-start justify-between mb-6">
                                    <div>
                                        <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                                            <div
                                                class="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 border border-cyan-400/30 flex items-center justify-center">
                                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            Event Report
                                        </h2>
                                        <p class="text-sm text-emerald-100/70 mt-2">Search and generate sales report for
                                            an entire event</p>
                                    </div>
                                </div>

                                <!-- Event Search -->
                                <div class="space-y-4">
                                    <div class="relative">
                                        <label for="event-search"
                                            class="block text-sm font-semibold text-emerald-100/90 mb-2">
                                            Search Event
                                        </label>
                                        <div class="relative">
                                            <input type="text" id="event-search" placeholder="Type to search events..."
                                                autocomplete="off"
                                                class="w-full px-4 py-3 pr-10 bg-white/10 border border-white/20 rounded-xl text-white placeholder-emerald-100/40 focus:outline-none focus:ring-2 focus:ring-cyan-400/50 focus:border-cyan-400/50 transition">
                                            <svg class="w-5 h-5 absolute right-3 top-1/2 -translate-y-1/2 text-cyan-400/60 pointer-events-none"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>

                                        <!-- Dropdown Results -->
                                        <div id="event-results"
                                            class="hidden absolute z-50 w-full mt-2 bg-slate-800 border border-cyan-400/30 rounded-xl shadow-2xl max-h-64 overflow-y-auto">
                                            @foreach($events as $event)
                                                <div class="search-result-item event-option px-4 py-3 hover:bg-cyan-500/20 cursor-pointer border-b border-white/5 transition"
                                                    data-id="{{ $event->id }}" data-name="{{ $event->name }}"
                                                    data-format="{{ $event->format }}"
                                                    data-location="{{ $event->location }}"
                                                    data-date="{{ $event->date->format('d M Y') }}"
                                                    data-enddate="{{ $event->end_date ? $event->end_date->format('d M Y') : '' }}"
                                                    data-matches="{{ $event->matches->count() }}"
                                                    data-search="{{ strtolower($event->name . ' ' . $event->format . ' ' . $event->location . ' ' . $event->date->format('d M Y')) }}">
                                                    <div class="flex justify-between items-center">
                                                        <div>
                                                            <div class="text-white font-semibold">{{ $event->name }}</div>
                                                            <div class="text-cyan-300/70 text-xs mt-1">
                                                                {{ $event->format }} • {{ $event->location }}
                                                                @if($event->end_date)
                                                                    • {{ $event->date->format('d M') }} -
                                                                    {{ $event->end_date->format('d M Y') }}
                                                                @else
                                                                    • {{ $event->date->format('d M Y') }}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <input type="hidden" id="event-id" value="">
                                    </div>

                                    <!-- Event Preview -->
                                    <div id="event-preview" class="hidden">
                                        <div class="preview-badge rounded-xl p-5 space-y-3">
                                            <div class="flex items-center justify-between">
                                                <span
                                                    class="text-xs font-semibold text-cyan-300 uppercase tracking-wider">Selected
                                                    Event</span>
                                                <span
                                                    class="px-2 py-1 bg-cyan-500/20 border border-cyan-400/30 rounded-full text-xs font-bold text-cyan-300"
                                                    id="event-format-badge"></span>
                                            </div>
                                            <h3 class="text-xl font-bold text-white" id="event-name"></h3>
                                            <div class="flex flex-wrap gap-3 text-sm text-emerald-100/80">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                    </svg>
                                                    <span id="event-location"></span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                        </path>
                                                    </svg>
                                                    <span id="event-dates"></span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                                        </path>
                                                    </svg>
                                                    <span id="event-matches"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Export Button -->
                                    <button id="export-event-btn" disabled
                                        class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-cyan-500/20 to-blue-500/20 text-cyan-100/50 px-6 py-4 rounded-xl font-bold text-sm border border-cyan-400/20 transition-all duration-300 disabled:cursor-not-allowed">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10">
                                            </path>
                                        </svg>
                                        Export Event Report (PDF)
                                    </button>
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

    <script>
        // Match search functionality
        const matchSearch = document.getElementById('match-search');
        const matchResults = document.getElementById('match-results');
        const matchPreview = document.getElementById('match-preview');
        const exportMatchBtn = document.getElementById('export-match-btn');
        const matchId = document.getElementById('match-id');
        const matchOptions = document.querySelectorAll('.match-option');

        matchSearch.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            let hasResults = false;

            matchOptions.forEach(option => {
                const searchData = option.dataset.search;
                if (searchData.includes(searchTerm)) {
                    option.style.display = 'block';
                    hasResults = true;
                } else {
                    option.style.display = 'none';
                }
            });

            matchResults.classList.toggle('hidden', !hasResults || searchTerm === '');
        });

        matchOptions.forEach(option => {
            option.addEventListener('click', function () {
                const id = this.dataset.id;
                const home = this.dataset.home;
                const away = this.dataset.away;
                const venue = this.dataset.venue;
                const date = this.dataset.date;
                const event = this.dataset.event;

                matchSearch.value = `${home} vs ${away}`;
                matchId.value = id;
                matchResults.classList.add('hidden');

                // Show preview
                matchPreview.classList.remove('hidden');
                document.getElementById('match-teams').textContent = `${home} vs ${away}`;
                document.getElementById('match-venue').textContent = venue;
                document.getElementById('match-event').textContent = event;
                document.getElementById('match-date-badge').textContent = date;

                // Enable export button
                exportMatchBtn.disabled = false;
                exportMatchBtn.classList.remove('text-emerald-100/50', 'border-emerald-400/20');
                exportMatchBtn.classList.add('text-white', 'border-emerald-400/40', 'hover:bg-emerald-500/30', 'hover:border-emerald-400/60', 'hover:shadow-lg', 'hover:shadow-emerald-500/20', 'cursor-pointer');
            });
        });

        // Event search functionality
        const eventSearch = document.getElementById('event-search');
        const eventResults = document.getElementById('event-results');
        const eventPreview = document.getElementById('event-preview');
        const exportEventBtn = document.getElementById('export-event-btn');
        const eventId = document.getElementById('event-id');
        const eventOptions = document.querySelectorAll('.event-option');

        eventSearch.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            let hasResults = false;

            eventOptions.forEach(option => {
                const searchData = option.dataset.search;
                if (searchData.includes(searchTerm)) {
                    option.style.display = 'block';
                    hasResults = true;
                } else {
                    option.style.display = 'none';
                }
            });

            eventResults.classList.toggle('hidden', !hasResults || searchTerm === '');
        });

        eventOptions.forEach(option => {
            option.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const format = this.dataset.format;
                const location = this.dataset.location;
                const date = this.dataset.date;
                const enddate = this.dataset.enddate;
                const matches = this.dataset.matches;

                eventSearch.value = name;
                eventId.value = id;
                eventResults.classList.add('hidden');

                // Show preview
                eventPreview.classList.remove('hidden');
                document.getElementById('event-name').textContent = name;
                document.getElementById('event-location').textContent = location;
                document.getElementById('event-format-badge').textContent = format;

                const dates = enddate ? `${date} - ${enddate}` : date;
                document.getElementById('event-dates').textContent = dates;
                document.getElementById('event-matches').textContent = `${matches} matches`;

                // Enable export button
                exportEventBtn.disabled = false;
                exportEventBtn.classList.remove('text-cyan-100/50', 'border-cyan-400/20');
                exportEventBtn.classList.add('text-white', 'border-cyan-400/40', 'hover:bg-cyan-500/30', 'hover:border-cyan-400/60', 'hover:shadow-lg', 'hover:shadow-cyan-500/20', 'cursor-pointer');
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function (e) {
            if (!matchSearch.contains(e.target) && !matchResults.contains(e.target)) {
                matchResults.classList.add('hidden');
            }
            if (!eventSearch.contains(e.target) && !eventResults.contains(e.target)) {
                eventResults.classList.add('hidden');
            }
        });

        // Export button click handlers
        exportMatchBtn.addEventListener('click', function () {
            if (!this.disabled) {
                const id = matchId.value;
                const originalContent = this.innerHTML;

                // Show loading state
                this.disabled = true;
                this.classList.add('opacity-50');
                this.innerHTML = `
                    <svg class="animate-spin w-5 h-5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Generating PDF...
                `;

                // Create form for POST request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/reports/match/${id}/export`;
                form.target = '_blank';
                form.style.display = 'none';

                // Add CSRF token
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
                form.appendChild(csrf);

                // Submit form
                document.body.appendChild(form);
                form.submit();

                // Clean up and reset
                setTimeout(() => {
                    document.body.removeChild(form);
                    this.disabled = false;
                    this.classList.remove('opacity-50');
                    this.innerHTML = originalContent;
                }, 2000);
            }
        });

        exportEventBtn.addEventListener('click', function () {
            if (!this.disabled) {
                const id = eventId.value;

                // Disable button and show loading state
                this.disabled = true;
                const originalHTML = this.innerHTML;
                this.innerHTML = `
                    <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Generating PDF...</span>
                `;

                // Create a temporary form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/reports/event/${id}/export`;
                form.style.display = 'none';

                // Add CSRF token
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);

                // Add form to body and submit
                document.body.appendChild(form);
                form.submit();

                // Reset button state after a delay
                setTimeout(() => {
                    this.disabled = false;
                    this.innerHTML = originalHTML;
                    document.body.removeChild(form);
                }, 2000);
            }
        });
    </script>
</body>

</html>