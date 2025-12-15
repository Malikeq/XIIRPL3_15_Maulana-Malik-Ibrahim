<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Event;
use App\Models\EventMatch;
use App\Models\TicketCategory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $timezone = 'Asia/Jakarta';
        $now = Carbon::now($timezone);
        
        // Stats Overview
        // Total Penjualan (tickets sold in last 30 days)
        $last30Days = $now->copy()->subDays(30);
        $totalSales = Ticket::whereIn('status', ['sold', 'used'])
            ->whereHas('transaction', function ($q) use ($last30Days) {
                $q->where('created_at', '>=', $last30Days);
            })
            ->count();
        
        $previous30Days = $now->copy()->subDays(60)->startOfDay();
        $previousSales = Ticket::whereIn('status', ['sold', 'used'])
            ->whereHas('transaction', function ($q) use ($previous30Days, $last30Days) {
                $q->whereBetween('created_at', [$previous30Days, $last30Days]);
            })
            ->count();
        $salesChangePercent = $previousSales > 0 
            ? round((($totalSales - $previousSales) / $previousSales) * 100, 0)
            : ($totalSales > 0 ? 100 : 0);

        // Pengguna Aktif (active users this week)
        $thisWeekStart = $now->copy()->startOfWeek();
        $activeUsers = User::where('role', 'user')
            ->whereHas('transactions', function ($q) use ($thisWeekStart) {
                $q->where('created_at', '>=', $thisWeekStart);
            })
            ->distinct()
            ->count();
        
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek();
        $lastWeekEnd = $now->copy()->subWeek()->endOfWeek();
        $previousActiveUsers = User::where('role', 'user')
            ->whereHas('transactions', function ($q) use ($lastWeekStart, $lastWeekEnd) {
                $q->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd]);
            })
            ->distinct()
            ->count();
        $activeUsersChangePercent = $previousActiveUsers > 0
            ? round((($activeUsers - $previousActiveUsers) / $previousActiveUsers) * 100, 0)
            : ($activeUsers > 0 ? 100 : 0);

        // Pertandingan Dijadwalkan (matches scheduled this month)
        $thisMonthStart = $now->copy()->startOfMonth();
        $thisMonthEnd = $now->copy()->endOfMonth();
        $scheduledMatches = EventMatch::whereBetween('match_date', [$thisMonthStart, $thisMonthEnd])
            ->count();
        
        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonth()->endOfMonth();
        $previousScheduledMatches = EventMatch::whereBetween('match_date', [$lastMonthStart, $lastMonthEnd])
            ->count();
        $matchesChange = $scheduledMatches - $previousScheduledMatches;

        // Pendapatan (revenue in last 30 days)
        $revenue = Transaction::where('status', 'success')
            ->where('created_at', '>=', $last30Days)
            ->sum('total_amount');
        
        $previousRevenue = Transaction::where('status', 'success')
            ->whereBetween('created_at', [$previous30Days, $last30Days])
            ->sum('total_amount');
        $revenueChangePercent = $previousRevenue > 0
            ? round((($revenue - $previousRevenue) / $previousRevenue) * 100, 0)
            : ($revenue > 0 ? 100 : 0);

        // Transaksi Tertunda (pending transactions)
        $pendingTransactions = Transaction::where('status', 'pending')->count();
        $previousPending = Transaction::where('status', 'pending')
            ->where('created_at', '<', $now->copy()->subDay())
            ->count();
        $pendingChange = $pendingTransactions - $previousPending;

        // Refund Diproses (refunded in last 24 hours)
        $last24Hours = $now->copy()->subHours(24);
        $refunded = Transaction::where('status', 'refunded')
            ->where('updated_at', '>=', $last24Hours)
            ->count();
        
        $previous24Hours = $now->copy()->subHours(48);
        $previousRefunded = Transaction::where('status', 'refunded')
            ->whereBetween('updated_at', [$previous24Hours, $last24Hours])
            ->count();
        $refundChangePercent = $previousRefunded > 0
            ? round((($refunded - $previousRefunded) / $previousRefunded) * 100, 0)
            : ($refunded > 0 ? 100 : ($previousRefunded > 0 ? -100 : 0));

        // Sales Trend (last 14 days)
        $salesTrend = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i)->startOfDay();
            $nextDate = $date->copy()->addDay();
            $count = Ticket::whereIn('status', ['sold', 'used'])
                ->whereHas('transaction', function ($q) use ($date, $nextDate) {
                    $q->whereBetween('created_at', [$date, $nextDate]);
                })
                ->count();
            $salesTrend[] = $count;
        }
        $maxSales = max($salesTrend) > 0 ? max($salesTrend) : 100;
        $salesTrendPercentages = array_map(function ($val) use ($maxSales) {
            return round(($val / $maxSales) * 100, 0);
        }, $salesTrend);

        // Top 5 Pertandingan (by ticket sales this month)
        $topMatches = EventMatch::with(['event.ticketCategories'])
            ->whereHas('event', function ($q) {
                $q->where('status', 'aktif');
            })
            ->get()
            ->map(function ($match) use ($thisMonthStart) {
                $totalTickets = $match->event->ticketCategories->sum('capacity');
                $soldTickets = Ticket::whereIn('status', ['sold', 'used'])
                    ->whereHas('transaction', function ($q) use ($match, $thisMonthStart) {
                        $q->where('match_id', $match->id)
                          ->where('created_at', '>=', $thisMonthStart);
                    })
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->count();
                
                $percentage = $totalTickets > 0 ? round(($soldTickets / $totalTickets) * 100, 0) : 0;
                
                // Calculate growth (compare with previous month)
                $previousMonthStart = $thisMonthStart->copy()->subMonth();
                $previousMonthEnd = $thisMonthStart->copy()->subDay();
                $previousSold = Ticket::whereIn('status', ['sold', 'used'])
                    ->whereHas('transaction', function ($q) use ($match, $previousMonthStart, $previousMonthEnd) {
                        $q->where('match_id', $match->id)
                          ->whereBetween('created_at', [$previousMonthStart, $previousMonthEnd]);
                    })
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->count();
                
                $growth = $previousSold > 0 
                    ? round((($soldTickets - $previousSold) / $previousSold) * 100, 0)
                    : ($soldTickets > 0 ? 100 : 0);
                
                return [
                    'match' => $match->home_team . ' vs ' . $match->away_team,
                    'sales' => $percentage . '% tiket',
                    'badge' => ($growth >= 0 ? '+' : '') . $growth . '%',
                    'sold_tickets' => $soldTickets,
                ];
            })
            ->filter(function ($match) {
                return $match['sold_tickets'] > 0;
            })
            ->sortByDesc('sold_tickets')
            ->take(5)
            ->values()
            ->map(function ($match) {
                unset($match['sold_tickets']);
                return $match;
            });

        // Distribusi Tiket (by category)
        $categoryDistribution = TicketCategory::withCount(['tickets as sold_count' => function ($q) {
            $q->whereIn('status', ['sold', 'used']);
        }])
        ->get()
        ->groupBy('name')
        ->map(function ($categories) {
            return $categories->sum('sold_count');
        })
        ->sortDesc()
        ->take(4)
        ->map(function ($count, $name) {
            return [
                'label' => $name,
                'value' => $count,
            ];
        })
        ->values();
        
        $totalSoldTickets = $categoryDistribution->sum('value');
        $categoryDistribution = $categoryDistribution->map(function ($item) use ($totalSoldTickets) {
            $percentage = $totalSoldTickets > 0 ? round(($item['value'] / $totalSoldTickets) * 100, 0) : 0;
            return [
                'label' => $item['label'],
                'value' => $percentage,
            ];
        });

        // Metode Pembayaran
        $paymentMethods = Transaction::where('status', 'success')
            ->select('payment_method', DB::raw('count(*) as count'))
            ->groupBy('payment_method')
            ->get()
            ->map(function ($item) {
                $methodMap = [
                    'bank_transfer' => 'Transfer Bank',
                    'credit_card' => 'Kartu Kredit',
                    'e_wallet' => 'E-wallet',
                    'qris' => 'QRIS',
                    'midtrans' => 'E-wallet',
                ];
                return [
                    'method' => $methodMap[$item->payment_method] ?? $item->payment_method,
                    'count' => $item->count,
                ];
            });
        
        $totalPaymentTransactions = $paymentMethods->sum('count');
        $paymentMethodDistribution = $paymentMethods->map(function ($item) use ($totalPaymentTransactions) {
            $percentage = $totalPaymentTransactions > 0 ? round(($item['count'] / $totalPaymentTransactions) * 100, 0) : 0;
            return [
                'method' => $item['method'],
                'percentage' => $percentage,
            ];
        });

        // Pertandingan Mendatang (upcoming matches)
        $upcomingMatches = EventMatch::with(['event'])
            ->whereHas('event', function ($q) {
                $q->where('status', 'aktif');
            })
            ->where('match_date', '>=', $now->startOfDay())
            ->orderBy('match_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->limit(4)
            ->get()
            ->map(function ($match) use ($timezone, $now) {
                $totalTickets = $match->event->ticketCategories->sum('capacity');
                $soldTickets = Ticket::whereIn('status', ['sold', 'used'])
                    ->whereHas('transaction', function ($q) use ($match) {
                        $q->where('match_id', $match->id);
                    })
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->count();
                
                $percentage = $totalTickets > 0 ? round(($soldTickets / $totalTickets) * 100, 0) : 0;
                
                $salesStartDate = $match->sales_start_date 
                    ? Carbon::parse($match->sales_start_date, $timezone)->startOfDay() 
                    : null;
                $status = match (true) {
                    $percentage >= 90 => 'Tiket Terbatas',
                    $percentage >= 50 => 'Tiket Terbatas',
                    $salesStartDate && $now->lt($salesStartDate) => 'Pre-sale',
                    default => 'Tersedia',
                };
                
                $statusClass = match ($status) {
                    'Tiket Terbatas' => 'bg-emerald-500/15 text-emerald-200 border-emerald-400/30',
                    'Pre-sale' => 'bg-white/10 text-white border-white/20',
                    default => 'bg-blue-500/15 text-blue-200 border-blue-400/30',
                };
                
                return [
                    'date' => $match->match_date->format('d M Y'),
                    'match' => $match->home_team . ' vs ' . $match->away_team,
                    'venue' => $match->venue ?? $match->event->location,
                    'status' => $status,
                    'status_class' => $statusClass,
                    'sales' => $percentage . '%',
                ];
            });

        // Transaksi Terbaru (recent transactions)
        $recentTransactions = Transaction::with(['user', 'match.event'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($transaction) {
                $methodMap = [
                    'bank_transfer' => 'Transfer Bank',
                    'credit_card' => 'Kartu Kredit',
                    'e_wallet' => 'E-Wallet',
                    'qris' => 'QRIS',
                    'midtrans' => 'E-Wallet',
                ];
                
                $statusMap = [
                    'success' => 'Berhasil',
                    'pending' => 'Menunggu',
                    'failed' => 'Gagal',
                    'expired' => 'Kadaluarsa',
                    'cancelled' => 'Dibatalkan',
                    'refunded' => 'Refund',
                ];
                
                $statusClassMap = [
                    'success' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/40',
                    'pending' => 'bg-amber-500/20 text-amber-200 border-amber-300/40',
                    'failed' => 'bg-rose-500/20 text-rose-200 border-rose-300/40',
                    'expired' => 'bg-rose-500/20 text-rose-200 border-rose-300/40',
                    'cancelled' => 'bg-gray-500/20 text-gray-200 border-gray-300/40',
                    'refunded' => 'bg-blue-500/20 text-blue-200 border-blue-300/40',
                ];
                
                $matchName = $transaction->match 
                    ? ($transaction->match->home_team . ' vs ' . $transaction->match->away_team)
                    : ($transaction->match?->event?->name ?? 'N/A');
                
                return [
                    'id' => $transaction->transaction_code,
                    'user' => $transaction->user->name ?? 'N/A',
                    'match' => $matchName,
                    'method' => $methodMap[$transaction->payment_method] ?? $transaction->payment_method,
                    'total' => 'Rp ' . number_format($transaction->total_amount, 0, ',', '.'),
                    'status' => $statusMap[$transaction->status] ?? $transaction->status,
                    'status_class' => $statusClassMap[$transaction->status] ?? 'bg-gray-500/20 text-gray-200 border-gray-300/40',
                ];
            });

        // Ringkasan Aktivitas (activity summary) - simplified for now
        $activities = [];

        // Peringatan (alerts)
        $alerts = [];
        
        // Check for failed transactions in last 30 minutes
        $last30Minutes = $now->copy()->subMinutes(30);
        $failedTransactions = Transaction::where('status', 'failed')
            ->where('created_at', '>=', $last30Minutes)
            ->where('payment_method', 'like', '%wallet%')
            ->count();
        
        if ($failedTransactions > 0) {
            $alerts[] = [
                'type' => 'error',
                'icon' => 'warning',
                'title' => 'Transaksi gagal meningkat',
                'message' => $failedTransactions . ' transaksi e-wallet gagal dalam 30 menit terakhir.',
                'time' => '5 menit lalu',
            ];
        }
        
        // Check for low ticket stock
        $lowStockMatches = EventMatch::with(['event.ticketCategories'])
            ->whereHas('event', function ($q) {
                $q->where('status', 'aktif');
            })
            ->where('match_date', '>=', $now->startOfDay())
            ->get()
            ->filter(function ($match) use ($now) {
                $totalCapacity = $match->event->ticketCategories->sum('capacity');
                $soldTickets = Ticket::whereIn('status', ['sold', 'used'])
                    ->whereHas('transaction', function ($q) use ($match) {
                        $q->where('match_id', $match->id);
                    })
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->count();
                
                $remaining = $totalCapacity - $soldTickets;
                return $remaining > 0 && $remaining <= 120;
            })
            ->first();
        
        if ($lowStockMatches) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'info',
                'title' => 'Stok tiket menipis',
                'message' => 'Pertandingan ' . $lowStockMatches->home_team . ' vs ' . $lowStockMatches->away_team . ' tersisa kurang dari 120 tiket.',
                'time' => '48 menit lalu',
            ];
        }
        
        // Check for pending refunds
        $pendingRefunds = Transaction::where('status', 'refunded')
            ->where('updated_at', '<', $now->copy()->subHours(24))
            ->count();
        
        if ($pendingRefunds > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'arrow',
                'title' => 'Permintaan refund menumpuk',
                'message' => $pendingRefunds . ' refund menunggu peninjauan lebih dari 24 jam.',
                'time' => '1 jam lalu',
            ];
        }

        return view('admin.dashboard', compact(
            'totalSales',
            'salesChangePercent',
            'activeUsers',
            'activeUsersChangePercent',
            'scheduledMatches',
            'matchesChange',
            'revenue',
            'revenueChangePercent',
            'pendingTransactions',
            'pendingChange',
            'refunded',
            'refundChangePercent',
            'salesTrendPercentages',
            'topMatches',
            'categoryDistribution',
            'paymentMethodDistribution',
            'upcomingMatches',
            'recentTransactions',
            'activities',
            'alerts'
        ));
    }
}

