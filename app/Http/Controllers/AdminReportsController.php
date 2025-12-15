<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Ticket;
use App\Models\EventMatch;
use App\Models\TicketCategory;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class AdminReportsController extends Controller
{
    public function index()
    {
        // Data for report selections
        $events = Event::with('matches')
            ->orderBy('date', 'desc')
            ->get();

        $matches = EventMatch::with('event')
            ->orderBy('match_date', 'desc')
            ->get();

        return view('admin.reports', compact('events', 'matches'));
    }

    public function exportMatchPdf(EventMatch $match)
    {
        // Load relationships
        $match->load('event');

        // Get all successful transactions for this match
        $transactions = Transaction::with(['user', 'tickets.ticketCategory'])
            ->where('match_id', $match->id)
            ->where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $totalTicketsSold = $transactions->sum(function ($transaction) {
            return $transaction->tickets->count();
        });

        $totalRevenue = $transactions->sum('total_amount');
        $totalTransactions = $transactions->count();

        // Generate PDF
        $pdf = PDF::loadView('admin.match-report-pdf', compact(
            'match',
            'transactions',
            'totalTicketsSold',
            'totalRevenue',
            'totalTransactions'
        ));

        // Set PDF options
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        // Generate filename
        $filename = 'match-report-' . $match->id . '-' . now()->format('Ymd-His') . '.pdf';

        // Download PDF
        return $pdf->download($filename);
    }

    public function exportEventPdf(Event $event)
    {
        // Load relationships
        $event->load('matches');

        // Get all successful transactions for this event, grouped by match
        $matchIds = $event->matches->pluck('id');

        $transactions = Transaction::with(['user', 'tickets.ticketCategory', 'match'])
            ->whereIn('match_id', $matchIds)
            ->where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->get();

        // Group transactions by match
        $transactionsByMatch = $transactions->groupBy('match_id');

        // Calculate statistics
        $totalTicketsSold = $transactions->sum(function ($transaction) {
            return $transaction->tickets->count();
        });

        $totalRevenue = $transactions->sum('total_amount');
        $totalTransactions = $transactions->count();

        // Generate PDF
        $pdf = PDF::loadView('admin.event-report-pdf', compact(
            'event',
            'transactions',
            'transactionsByMatch',
            'totalTicketsSold',
            'totalRevenue',
            'totalTransactions'
        ));

        // Set PDF options
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', true);

        // Generate filename
        $filename = 'event-report-' . $event->id . '-' . now()->format('Ymd-His') . '.pdf';

        // Download PDF
        return $pdf->download($filename);
    }

    public function exportPdf()
    {
        $timezone = 'Asia/Jakarta';
        $now = Carbon::now($timezone);
        $last30Days = $now->copy()->subDays(30);
        $previous30Days = $now->copy()->subDays(60)->startOfDay();

        // Total Pendapatan
        $totalRevenue = Transaction::where('status', 'success')
            ->where('created_at', '>=', $last30Days)
            ->sum('total_amount');

        $previousRevenue = Transaction::where('status', 'success')
            ->whereBetween('created_at', [$previous30Days, $last30Days])
            ->sum('total_amount');

        $revenueChangePercent = $previousRevenue > 0
            ? round((($totalRevenue - $previousRevenue) / $previousRevenue) * 100, 0)
            : ($totalRevenue > 0 ? 100 : 0);

        // Tiket Terjual
        $totalTicketsSold = Ticket::whereIn('status', ['sold', 'used'])
            ->whereHas('transaction', function ($q) use ($last30Days) {
                $q->where('created_at', '>=', $last30Days);
            })
            ->count();

        $previousTicketsSold = Ticket::whereIn('status', ['sold', 'used'])
            ->whereHas('transaction', function ($q) use ($previous30Days, $last30Days) {
                $q->whereBetween('created_at', [$previous30Days, $last30Days]);
            })
            ->count();

        $ticketsChangePercent = $previousTicketsSold > 0
            ? round((($totalTicketsSold - $previousTicketsSold) / $previousTicketsSold) * 100, 0)
            : ($totalTicketsSold > 0 ? 100 : 0);

        // Rata-rata Harga Tiket
        $avgTicketPrice = $totalTicketsSold > 0
            ? $totalRevenue / $totalTicketsSold
            : 0;

        // Tingkat Konversi
        $totalTransactions = Transaction::where('created_at', '>=', $last30Days)->count();
        $successTransactions = Transaction::where('status', 'success')
            ->where('created_at', '>=', $last30Days)
            ->count();

        $conversionRate = $totalTransactions > 0
            ? round(($successTransactions / $totalTransactions) * 100, 1)
            : 0;

        // Top Events
        $topEvents = EventMatch::with(['event'])
            ->whereHas('event', function ($q) {
                $q->where('status', 'aktif');
            })
            ->get()
            ->map(function ($match) {
                $soldTickets = Ticket::whereIn('status', ['sold', 'used'])
                    ->whereHas('transaction', function ($q) use ($match) {
                        $q->where('match_id', $match->id)
                            ->where('status', 'success');
                    })
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->count();

                $revenue = Transaction::where('match_id', $match->id)
                    ->where('status', 'success')
                    ->sum('total_amount');

                return [
                    'match' => $match->home_team . ' vs ' . $match->away_team,
                    'venue' => $match->venue ?? $match->event->location,
                    'date' => $match->match_date->format('d M Y'),
                    'tickets_sold' => $soldTickets,
                    'revenue' => $revenue,
                ];
            })
            ->filter(function ($event) {
                return $event['tickets_sold'] > 0;
            })
            ->sortByDesc('tickets_sold')
            ->take(10)
            ->values();

        // Continue with rest of PDF export logic...
        $data = [
            'total_revenue' => $totalRevenue,
            'total_tickets_sold' => $totalTicketsSold,
            'conversion_rate' => $conversionRate,
            'top_events' => $topEvents,
        ];

        $pdf = PDF::loadView('admin.reports-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-penjualan-' . $now->format('Y-m-d') . '.pdf');
    }
}
