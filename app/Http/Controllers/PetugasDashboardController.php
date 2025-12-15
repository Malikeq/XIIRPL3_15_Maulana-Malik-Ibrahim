<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\EventMatch;
use App\Models\TicketCategory;
use Carbon\Carbon;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $timezone = 'Asia/Jakarta';
        $now = Carbon::now($timezone);
        $last30Days = $now->copy()->subDays(30);

        // Get assigned events for this petugas
        $assignedEventIds = $user->assignedEvents()->get()->pluck('id')->toArray();
        
        if (empty($assignedEventIds)) {
            // If no events assigned, show empty data
            return view('petugas.dashboard', [
                'totalTicketsSold' => 0,
                'totalValidated' => 0,
                'totalPending' => 0,
                'totalInvalid' => 0,
                'validationRate' => 0,
                'pendingRate' => 0,
                'invalidRate' => 0,
                'upcomingEvents' => collect(),
                'recentValidations' => collect(),
            ]);
        }

        // Get ticket category IDs from assigned events
        $ticketCategoryIds = TicketCategory::whereIn('event_id', $assignedEventIds)->pluck('id')->toArray();

        // Total Tiket Terjual (from assigned events, last 30 days)
        $totalTicketsSold = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->whereIn('status', ['sold', 'used'])
            ->whereHas('transaction', function ($q) use ($last30Days) {
                $q->where('created_at', '>=', $last30Days)
                  ->where('status', 'success');
            })
            ->count();

        // Tiket Tervalidasi (scanned/used)
        $totalValidated = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->where('status', 'used')
            ->whereNotNull('scanned_at')
            ->count();

        // Tiket Pending (sold but not scanned)
        $totalPending = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->where('status', 'sold')
            ->whereNull('scanned_at')
            ->count();

        // Tiket Invalid (cancelled or failed validation)
        $totalInvalid = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
            ->where('status', 'cancelled')
            ->count();

        // Calculate percentages
        $validationRate = $totalTicketsSold > 0 ? round(($totalValidated / $totalTicketsSold) * 100, 0) : 0;
        $pendingRate = $totalTicketsSold > 0 ? round(($totalPending / $totalTicketsSold) * 100, 0) : 0;
        $invalidRate = $totalTicketsSold > 0 ? round(($totalInvalid / $totalTicketsSold) * 100, 0) : 0;

        // Event Terdekat (upcoming matches from assigned events)
        $upcomingEvents = EventMatch::with(['event'])
            ->whereIn('event_id', $assignedEventIds)
            ->where('match_date', '>=', $now->startOfDay())
            ->orderBy('match_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->limit(2)
            ->get()
            ->map(function ($match) use ($ticketCategoryIds) {
                $totalTickets = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->whereHas('transaction', function ($q) {
                        $q->where('status', 'success');
                    })
                    ->whereIn('status', ['sold', 'used'])
                    ->count();
                
                $validatedTickets = Ticket::whereIn('ticket_category_id', $ticketCategoryIds)
                    ->whereHas('ticketCategory', function ($q) use ($match) {
                        $q->where('event_id', $match->event_id);
                    })
                    ->where('status', 'used')
                    ->whereNotNull('scanned_at')
                    ->count();
                
                $validationPercentage = $totalTickets > 0 ? round(($validatedTickets / $totalTickets) * 100, 0) : 0;
                
                return [
                    'match' => $match->home_team . ' vs ' . $match->away_team,
                    'venue' => $match->venue ?? $match->event->location,
                    'time' => $match->formatted_start_time ?? Carbon::parse($match->start_time, $timezone)->format('H:i') . ' WIB',
                    'date' => $match->match_date->format('d M Y'),
                    'total_tickets' => $totalTickets,
                    'validated_tickets' => $validatedTickets,
                    'validation_percentage' => $validationPercentage,
                ];
            });

        // Aktivitas Terbaru (Recent Validations)
        $recentValidations = Ticket::with(['transaction.user', 'ticketCategory.event', 'scanner'])
            ->whereIn('ticket_category_id', $ticketCategoryIds)
            ->whereNotNull('scanned_at')
            ->orderBy('scanned_at', 'desc')
            ->limit(4)
            ->get()
            ->map(function ($ticket) use ($timezone) {
                $match = $ticket->transaction->match;
                $matchName = $match 
                    ? ($match->home_team . ' vs ' . $match->away_team)
                    : ($ticket->ticketCategory->event->name ?? 'N/A');
                
                $scannedAt = Carbon::parse($ticket->scanned_at, $timezone);
                
                return [
                    'ticket_code' => $ticket->ticket_code,
                    'match' => $matchName,
                    'category' => $ticket->ticketCategory->name ?? 'N/A',
                    'scanned_at' => $scannedAt->format('H:i:s') . ' WIB',
                    'scanned_date' => $scannedAt->format('d M Y'),
                    'status' => $ticket->status === 'used' ? 'Valid' : 'Invalid',
                    'scanner' => $ticket->scanner->name ?? 'N/A',
                ];
            });

        return view('petugas.dashboard', compact(
            'totalTicketsSold',
            'totalValidated',
            'totalPending',
            'totalInvalid',
            'validationRate',
            'pendingRate',
            'invalidRate',
            'upcomingEvents',
            'recentValidations'
        ));
    }
}

