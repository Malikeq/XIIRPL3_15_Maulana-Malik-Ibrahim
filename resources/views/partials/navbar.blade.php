@php
    $loginUrl = $loginUrl ?? (Route::has('login') ? route('login') : url('/login'));
    $registerUrl = $registerUrl ?? (Route::has('register') ? route('register') : url('/register'));
    $isAdminContext = $isAdmin ?? request()->routeIs('admin.*');
    $isOrganizerContext = $isOrganizer ?? request()->routeIs('organizer.*');
    $isPetugasContext = $isPetugas ?? request()->routeIs('petugas.*');
    $isUserContext = $isUser ?? request()->routeIs('user.*');
    $isAdminOrOrganizer = $isAdminContext || $isOrganizerContext || $isPetugasContext || $isUserContext;
@endphp

<nav class="fixed w-full top-0 z-50 bg-white/10 backdrop-blur-2xl border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <svg class="h-9 w-9 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <a href="{{ url('/') }}" class="ml-3 text-2xl font-bold text-white tracking-wide">FootTicket</a>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    @if (!$isAdminOrOrganizer)
                        <a href="{{ url('/matches') }}" class="text-emerald-100/80 hover:text-white px-3 py-2 rounded-md text-sm font-semibold tracking-wide transition">Pertandingan</a>
                        <a href="{{ url('/') }}#how-it-works" class="text-emerald-100/80 hover:text-white px-3 py-2 rounded-md text-sm font-semibold tracking-wide transition">Cara Kerja</a>
                        <a href="{{ url('/') }}#about" class="text-emerald-100/80 hover:text-white px-3 py-2 rounded-md text-sm font-semibold tracking-wide transition">Tentang</a>
                        @auth
                            <a href="{{ route('user.transactions') }}" class="text-emerald-100/80 hover:text-white px-3 py-2 rounded-md text-sm font-semibold tracking-wide transition">Riwayat</a>
                        @endauth
                    @endif
                </div>
            </div>

            <div class="hidden md:flex items-center ml-auto">
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 bg-white/95 text-emerald-900 px-5 py-2.5 rounded-lg text-sm font-semibold shadow-lg shadow-emerald-900/30 hover:bg-white transition">
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ $loginUrl }}" class="inline-flex items-center gap-2 bg-white/95 text-emerald-900 px-5 py-2.5 rounded-lg text-sm font-semibold shadow-lg shadow-emerald-900/30 hover:bg-white transition">
                        <span>Login</span>
                    </a>
                @endauth
            </div>
            <div class="md:hidden">
                <button type="button" class="text-emerald-100 hover:text-white" id="mobile-menu-button">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div class="md:hidden hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            @if (!$isAdminContext && !$isPetugasContext)
                <a href="{{ url('/matches') }}" class="text-emerald-100/80 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Pertandingan</a>
                <a href="{{ url('/') }}#how-it-works" class="text-emerald-100/80 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Cara Kerja</a>
                <a href="{{ url('/') }}#about" class="text-emerald-100/80 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Tentang</a>
                @auth
                    <a href="{{ route('user.transactions') }}" class="text-emerald-100/80 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Riwayat</a>
                @endauth
            @endif
            @auth
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="w-full bg-emerald-400/90 text-white px-3 py-2 rounded-md text-base font-medium hover:bg-emerald-300 text-left">Logout</button>
                </form>
            @else
                <a href="{{ $loginUrl }}" class="bg-emerald-400/90 text-white block px-3 py-2 rounded-md text-base font-medium hover:bg-emerald-300">Login</a>
                @if (Route::has('register'))
                    <a href="{{ $registerUrl }}" class="bg-emerald-400/90 text-white block px-3 py-2 rounded-md text-base font-medium hover:bg-emerald-300 mt-1">Daftar</a>
                @endif
            @endauth
        </div>
    </div>
</nav>