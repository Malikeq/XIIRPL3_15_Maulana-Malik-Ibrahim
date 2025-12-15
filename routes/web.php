<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TicketController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // Fetch upcoming matches for the welcome page
    $today = Carbon::now('Asia/Jakarta')->toDateString();

    $upcomingMatches = \App\Models\EventMatch::with(['event.ticketCategories'])
        ->whereHas('event', function ($q) {
            $q->where('status', 'aktif');
        })
        ->where(function ($q) use ($today) {
            // Only show matches where sales have started (sales_start_date is null or <= today)
            $q->whereNull('sales_start_date')
                ->orWhereDate('sales_start_date', '<=', $today);
        })
        ->whereDate('match_date', '>=', $today)
        ->orderBy('match_date', 'asc')
        ->orderBy('start_time', 'asc')
        ->limit(3)
        ->get()
        ->map(function ($match) {
            $match->min_price = $match->event->ticketCategories->min('price') ?? 0;
            $match->is_sales_active = $match->isSalesActive();
            $match->sales_status_message = $match->getSalesStatusMessage();
            return $match;
        });

    return view('welcome', compact('upcomingMatches'));
});

Route::get('/matches', [App\Http\Controllers\MatchController::class, 'index'])->name('matches');

// Booking routes (using web middleware for session auth)
Route::prefix('api')->middleware('auth')->group(function () {
    Route::post('/bookings', [App\Http\Controllers\BookingController::class, 'store'])->name('api.bookings.store');
    Route::get('/bookings/{transactionCode}', [App\Http\Controllers\BookingController::class, 'show'])->name('api.bookings.show');
    Route::post('/bookings/{transactionCode}/check-status', [App\Http\Controllers\BookingController::class, 'checkTransactionStatus'])->name('api.bookings.check-status');
    Route::post('/bookings/{transactionCode}/cancel', [App\Http\Controllers\BookingController::class, 'cancelTransaction'])->name('api.bookings.cancel');
    Route::post('/tickets/validate', [App\Http\Controllers\TicketController::class, 'validateTicket'])->name('api.tickets.validate');
    Route::get('/tickets/{ticketCode}', [App\Http\Controllers\TicketController::class, 'show'])->name('api.tickets.show');
});

// Payment notification (public, but should be secured in production)
Route::post('/api/payment/notification', [App\Http\Controllers\BookingController::class, 'paymentNotification'])->name('api.payment.notification');

// Development payment routes (only in local environment)
if (config('app.env') === 'local' || config('app.debug')) {
    Route::post('/dev/payment/complete/{transactionCode}', [App\Http\Controllers\BookingController::class, 'completePayment'])->name('dev.payment.complete');
}

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::redirect('/user/dashboard', '/')->name('user.dashboard');

Route::get('/user/transactions', [BookingController::class, 'history'])
    ->middleware('auth')
    ->name('user.transactions');

Route::get('/user/tickets/{ticket}/qr', [TicketController::class, 'downloadQr'])
    ->middleware('auth')
    ->name('user.tickets.qr.download');

Route::get('/user/matches', function () {
    return view('user.matches');
})->name('user.matches');

// Admin routes - protected by admin middleware
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/event', [EventController::class, 'calendar'])->name('admin.event');
    Route::get('/admin/match', [EventController::class, 'index'])->name('admin.match');
    Route::get('/admin/users', function () {
        $buyers = \App\Models\User::where('role', 'user')->orderBy('created_at', 'desc')->get();

        // Get staff users with their assigned events
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        $staffUsers = \App\Models\User::where('role', 'petugas')
            ->with('assignedEvents')
            ->orderBy('created_at', 'desc')
            ->get();

        // Map staff users with their assigned events (filter expired events)
        $staff = $staffUsers->map(function ($user) use ($today) {
            // Get events assigned to this staff and filter out expired ones
            $assignedEvents = $user->assignedEvents->filter(function ($event) use ($today) {
                // Check if event is expired
                // Use end_date if available, otherwise use date
                $eventEndDate = $event->end_date ?? $event->date;
                // Convert to date string for comparison
                $eventEndDateString = $eventEndDate instanceof \Carbon\Carbon
                    ? $eventEndDate->toDateString()
                    : (is_string($eventEndDate) ? $eventEndDate : $eventEndDate->format('Y-m-d'));
                return $eventEndDateString >= $today;
            });

            // Add filtered assigned events to user object
            $user->assignedEvents = $assignedEvents;

            return $user;
        });

        // Calculate statistics
        $totalUsers = \App\Models\User::where('role', 'user')->count();

        // Active users: users who have transactions in the last 30 days
        $activeUsers = DB::table('users')
            ->join('transactions', 'users.id', '=', 'transactions.user_id')
            ->where('users.role', 'user')
            ->where('transactions.created_at', '>=', now()->subDays(30))
            ->distinct('users.id')
            ->count('users.id');

        // New registrations this month
        $newRegistrations = \App\Models\User::where('role', 'user')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        // Total purchases: count successful transactions
        $totalPurchases = DB::table('transactions')
            ->where('status', 'success')
            ->count();

        // Calculate percentage changes (compared to previous period)
        // Total Users: compare total users now vs last month
        $lastMonthTotalUsers = \App\Models\User::where('role', 'user')
            ->where('created_at', '<', now()->startOfMonth())
            ->count();
        $usersChangePercent = $lastMonthTotalUsers > 0
            ? round((($totalUsers - $lastMonthTotalUsers) / $lastMonthTotalUsers) * 100)
            : ($totalUsers > 0 ? 100 : 0);

        // Active Users: compare with previous 30 days period
        $previousActiveUsers = DB::table('users')
            ->join('transactions', 'users.id', '=', 'transactions.user_id')
            ->where('users.role', 'user')
            ->whereBetween('transactions.created_at', [now()->subDays(60), now()->subDays(30)])
            ->distinct('users.id')
            ->count('users.id');
        $activeUsersChangePercent = $previousActiveUsers > 0
            ? round((($activeUsers - $previousActiveUsers) / $previousActiveUsers) * 100)
            : 0;

        // Total Purchases: compare this month with last month
        $thisMonthPurchases = DB::table('transactions')
            ->where('status', 'success')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $previousMonthPurchases = DB::table('transactions')
            ->where('status', 'success')
            ->whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();
        $purchasesChangePercent = $previousMonthPurchases > 0
            ? round((($thisMonthPurchases - $previousMonthPurchases) / $previousMonthPurchases) * 100)
            : ($thisMonthPurchases > 0 ? 100 : 0);

        $stats = [
            'totalUsers' => $totalUsers,
            'usersChangePercent' => $usersChangePercent,
            'activeUsers' => $activeUsers,
            'activeUsersChangePercent' => $activeUsersChangePercent,
            'newRegistrations' => $newRegistrations,
            'totalPurchases' => $totalPurchases,
            'purchasesChangePercent' => $purchasesChangePercent,
        ];

        // Get all events for assignment
        $events = \App\Models\Event::orderBy('name', 'asc')->get();

        return view('admin.users', compact('buyers', 'staff', 'stats', 'events'));
    })->name('admin.users');
    Route::get('/admin/reports', [App\Http\Controllers\AdminReportsController::class, 'index'])->name('admin.reports');
    Route::post('/admin/reports/match/{match}/export', [App\Http\Controllers\AdminReportsController::class, 'exportMatchPdf'])->name('admin.reports.match.export');
    Route::post('/admin/reports/event/{event}/export', [App\Http\Controllers\AdminReportsController::class, 'exportEventPdf'])->name('admin.reports.event.export');
    Route::get('/admin/reports/export', [App\Http\Controllers\AdminReportsController::class, 'exportPdf'])->name('admin.reports.export');
    Route::get('/admin/reports/event-performance', [App\Http\Controllers\AdminReportsController::class, 'eventPerformance'])->name('admin.reports.event-performance');
    Route::get('/admin/reports/financial-summary', [App\Http\Controllers\AdminReportsController::class, 'financialSummary'])->name('admin.reports.financial-summary');
    Route::get('/admin/reports/gate-activity', [App\Http\Controllers\AdminReportsController::class, 'gateActivity'])->name('admin.reports.gate-activity');
    Route::get('/admin/reports/payment-report', [App\Http\Controllers\AdminReportsController::class, 'paymentReport'])->name('admin.reports.payment-report');
    Route::get('/admin/reports/customer-analytics', [App\Http\Controllers\AdminReportsController::class, 'customerAnalytics'])->name('admin.reports.customer-analytics');

    // Event API routes
    Route::post('/admin/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::put('/admin/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');
    Route::post('/admin/events/{event}/categories', [EventController::class, 'storeCategory'])->name('admin.events.categories.store');
    Route::put('/admin/events/{event}/categories/{category}', [EventController::class, 'updateCategory'])->name('admin.events.categories.update');
    Route::delete('/admin/events/{event}/categories/{category}', [EventController::class, 'destroyCategory'])->name('admin.events.categories.destroy');

    // Match routes
    Route::post('/admin/events/{event}/matches', [EventController::class, 'storeMatch'])->name('admin.events.matches.store');
    Route::put('/admin/events/{event}/matches/{match}', [EventController::class, 'updateMatch'])->name('admin.events.matches.update');
    Route::delete('/admin/events/{event}/matches/{match}', [EventController::class, 'destroyMatch'])->name('admin.events.matches.destroy');

    // Staff routes
    Route::post('/admin/events/{event}/staff', [EventController::class, 'storeStaff'])->name('admin.events.staff.store');
});

// Petugas/Staff routes - protected by petugas middleware
Route::middleware(['auth', 'petugas'])->group(function () {
    Route::get('/petugas/dashboard', [App\Http\Controllers\PetugasDashboardController::class, 'index'])->name('petugas.dashboard');
    Route::view('/petugas/scan', 'petugas.scan')->name('petugas.scan');
    Route::get('/petugas/tickets', [App\Http\Controllers\PetugasTicketsController::class, 'index'])->name('petugas.tickets');
    Route::get('/petugas/reports', [App\Http\Controllers\PetugasReportsController::class, 'index'])->name('petugas.reports');
    Route::post('/petugas/reports/export', [App\Http\Controllers\PetugasReportsController::class, 'exportPdf'])->name('petugas.reports.export');

    Route::post('/petugas/scan', [TicketController::class, 'validateTicket'])->name('petugas.scan.validate');
});